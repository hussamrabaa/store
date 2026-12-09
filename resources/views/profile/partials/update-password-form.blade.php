<section>
    <header>
        <h2 class="text-lg font-bold text-slate-900 dark:text-coal-50">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-slate-600 dark:text-coal-400">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" variant="storefront" />
            <x-password-input id="update_password_current_password" name="current_password" class="mt-1 block w-full" variant="storefront" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" variant="storefront" />
            <x-password-input id="update_password_password" name="password" class="mt-1 block w-full" variant="storefront" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" variant="storefront" />
            <x-password-input id="update_password_password_confirmation" name="password_confirmation" class="mt-1 block w-full" variant="storefront" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button variant="storefront">{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-slate-600 dark:text-coal-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
