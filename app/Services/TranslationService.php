<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class TranslationService
{
    /**
     * Whether every configured translation provider failed.
     */
    public bool $failed = false;

    /**
     * Translate a piece of text into the target language.
     */
    public function translate(?string $text, string $target, ?string $source = null): ?string
    {
        $text = trim((string) $text);

        if ($text === '') {
            return null;
        }

        $source ??= $this->detectLanguage($text);

        if ($source === $target) {
            return $text;
        }

        foreach ($this->providers() as $provider) {
            $translated = $this->translateWithProvider($provider, $text, $target, $source);

            if ($translated !== null) {
                return $translated;
            }
        }

        $this->failed = true;

        Log::warning('Product translation failed for all providers.', [
            'source' => $source,
            'target' => $target,
        ]);

        return null;
    }

    /**
     * Translate a product payload, filling any language that is missing.
     *
     * @param  array<string, string|null>  $data
     * @return array<string, string|null>
     */
    public function translateProduct(array $data, bool $overwriteArabic = false, bool $overwriteEnglish = false): array
    {
        foreach (['name', 'description'] as $field) {
            $english = $data["{$field}_en"] ?? null;
            $arabic = $data["{$field}_ar"] ?? null;

            if (filled($english) && ($overwriteArabic || blank($arabic))) {
                $translated = $this->translate($english, 'ar', 'en');

                if ($translated !== null) {
                    $data["{$field}_ar"] = $translated;
                }
            }

            if (filled($arabic) && ($overwriteEnglish || blank($english))) {
                $translated = $this->translate($arabic, 'en', 'ar');

                if ($translated !== null) {
                    $data["{$field}_en"] = $translated;
                }
            }
        }

        return $data;
    }

    /**
     * Detect whether the given text is primarily Arabic or English.
     */
    public function detectLanguage(string $text): string
    {
        $letters = preg_match_all('/\p{L}/u', $text);
        $arabic = preg_match_all('/\p{Arabic}/u', $text);

        if ($letters === false || $arabic === false || $letters === 0) {
            return 'en';
        }

        return $arabic / $letters > 0.5 ? 'ar' : 'en';
    }

    /**
     * The configured translation providers, in order of preference.
     *
     * @return array<int, string>
     */
    private function providers(): array
    {
        $providers = config('services.translator.providers', ['google', 'mymemory']);

        return is_array($providers) && $providers !== [] ? $providers : ['google', 'mymemory'];
    }

    /**
     * Translate the whole text using a single provider.
     */
    private function translateWithProvider(string $provider, string $text, string $target, string $source): ?string
    {
        $translated = [];

        foreach ($this->chunk($text, $this->maxBytesFor($provider)) as $chunk) {
            $result = $provider === 'google'
                ? $this->requestGoogle($chunk, $target, $source)
                : $this->requestMyMemory($chunk, $target, $source);

            if ($result === null) {
                return null;
            }

            $translated[] = $result;
        }

        return trim(implode(' ', $translated));
    }

    private function maxBytesFor(string $provider): int
    {
        return $provider === 'google' ? 4500 : 400;
    }

    /**
     * Split long text into chunks that fit the translation endpoint.
     *
     * @return array<int, string>
     */
    private function chunk(string $text, int $maxBytes): array
    {
        if (strlen($text) <= $maxBytes) {
            return [$text];
        }

        $sentences = preg_split('/(?<=[.!?])\s+/u', $text) ?: [$text];
        $chunks = [];
        $current = '';

        foreach ($sentences as $sentence) {
            if (strlen($current) + strlen($sentence) + 1 > $maxBytes && $current !== '') {
                $chunks[] = trim($current);
                $current = '';
            }

            while (strlen($sentence) > $maxBytes) {
                $piece = mb_strcut($sentence, 0, $maxBytes);
                $chunks[] = $piece;
                $sentence = substr($sentence, strlen($piece));
            }

            $current .= ($current === '' ? '' : ' ').$sentence;
        }

        if (trim($current) !== '') {
            $chunks[] = trim($current);
        }

        return $chunks;
    }

    /**
     * Send a single chunk to Google's public translate endpoint.
     */
    private function requestGoogle(string $text, string $target, string $source): ?string
    {
        try {
            $response = Http::timeout((int) config('services.translator.timeout', 10))
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36',
                ])
                ->retry(2, 200)
                ->get(config('services.translator.google_endpoint'), [
                    'client' => 'gtx',
                    'sl' => $source,
                    'tl' => $target,
                    'dt' => 't',
                    'q' => $text,
                ]);

            if (! $response->successful()) {
                return null;
            }

            $segments = $response->json(0);

            if (! is_array($segments)) {
                return null;
            }

            $translated = '';

            foreach ($segments as $segment) {
                if (is_array($segment) && isset($segment[0]) && is_string($segment[0])) {
                    $translated .= $segment[0];
                }
            }

            return trim($translated) !== '' ? trim($translated) : null;
        } catch (Throwable $exception) {
            Log::debug('Google translation request failed.', [
                'message' => $exception->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Send a single chunk to the free MyMemory translation API.
     */
    private function requestMyMemory(string $text, string $target, string $source): ?string
    {
        try {
            $response = Http::timeout((int) config('services.translator.timeout', 10))
                ->get(config('services.translator.mymemory_endpoint'), [
                    'q' => $text,
                    'langpair' => "{$source}|{$target}",
                ]);

            if (! $response->successful()) {
                return null;
            }

            $status = (int) $response->json('responseStatus');
            $translated = $response->json('responseData.translatedText');

            if ($status !== 200 || ! is_string($translated)) {
                return null;
            }

            $translated = trim($translated);

            if ($translated === '' || str_starts_with($translated, 'MYMEMORY WARNING')) {
                return null;
            }

            return $translated;
        } catch (Throwable $exception) {
            Log::debug('MyMemory translation request failed.', [
                'message' => $exception->getMessage(),
            ]);

            return null;
        }
    }
}
