<x-storefront-layout :title="$order->number">
    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('dashboard.orders.index') }}"
                   aria-label="{{ __('Back to orders') }}"
                   class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200">
                    <svg class="h-5 w-5 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ $order->number }}</h1>
                        <span class="inline-flex items-center whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $order->statusColor() }}">
                            {{ __($order->statusLabel()) }}
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('Order placed') }} {{ $order->created_at->format('M j, Y \a\t g:i A') }}</p>
                </div>
            </div>

            <x-account-nav active="orders" />

            @php
                $trackingSteps = ['pending', 'processing', 'shipped', 'delivered'];
                $currentStep = array_search($order->status, $trackingSteps, true);
                $isCancelled = $order->status === \App\Models\Order::STATUS_CANCELLED;
                $stepLabels = [
                    'pending' => __('Pending'),
                    'processing' => __('Processing'),
                    'shipped' => __('Shipped'),
                    'delivered' => __('Delivered'),
                ];
            @endphp

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Order tracking') }}</h3>

                @if ($isCancelled)
                    <p class="mt-4 inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800 ring-1 ring-inset ring-red-600/20 dark:bg-red-400/20 dark:text-red-300 dark:ring-red-400/30">
                        {{ __('This order was cancelled.') }}
                    </p>
                @else
                    <ol class="mt-6 grid gap-4 sm:grid-cols-4">
                        @foreach ($trackingSteps as $index => $step)
                            @php
                                $done = $currentStep !== false && $index <= $currentStep;
                                $current = $currentStep === $index;
                            @endphp
                            <li class="flex items-start gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-bold ring-1 ring-inset
                                    {{ $done ? 'bg-indigo-600 text-white ring-indigo-600' : 'bg-slate-100 text-slate-400 ring-slate-300 dark:bg-slate-800 dark:ring-slate-700' }}">
                                    @if ($done && ! $current)
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </span>
                                <span>
                                    <span class="block text-sm font-semibold {{ $done ? 'text-slate-900 dark:text-white' : 'text-slate-400 dark:text-slate-500' }}">{{ $stepLabels[$step] }}</span>
                                    @if ($current)
                                        <span class="mt-0.5 block text-xs text-indigo-600 dark:text-indigo-400">{{ __('Current status') }}</span>
                                    @endif
                                </span>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="space-y-6 lg:col-span-2">
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <div class="border-b border-slate-100 px-6 py-5 dark:border-slate-800">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Order items') }}</h3>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-800">
                                <thead class="bg-slate-50 dark:bg-slate-800/50">
                                    <tr>
                                        <th class="px-6 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('Product') }}</th>
                                        <th class="px-6 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('Price') }}</th>
                                        <th class="px-6 py-3.5 text-start text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('Qty') }}</th>
                                        <th class="px-6 py-3.5 text-end text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('Line total') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-3">
                                                    @if ($item->product?->image)
                                                        <img src="{{ asset($item->product->image) }}" alt="{{ $item->name }}"
                                                             class="h-12 w-12 rounded-xl bg-white object-contain p-1 ring-1 ring-slate-200 dark:bg-slate-950 dark:ring-slate-700">
                                                    @endif
                                                    <span>
                                                        <span class="block font-semibold text-slate-900 dark:text-white">{{ $item->name }}</span>
                                                        @if ($item->size)
                                                            <span class="block text-xs font-semibold text-slate-500 dark:text-slate-400">{{ __('Size') }}: {{ $item->size }}</span>
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-slate-700 dark:text-slate-300">${{ number_format((float) $item->price, 2) }}</td>
                                            <td class="px-6 py-4 text-slate-700 dark:text-slate-300">{{ $item->quantity }}</td>
                                            <td class="px-6 py-4 text-end font-semibold text-slate-900 dark:text-white">${{ number_format($item->lineTotal(), 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Shipping address') }}</h3>
                        <address class="mt-3 not-italic text-sm text-slate-600 dark:text-slate-300">
                            <p class="font-semibold text-slate-900 dark:text-white">{{ $order->customer_name }}</p>
                            <p>{{ $order->address }}</p>
                            <p>{{ $order->city }}, {{ $order->postal_code }}</p>
                            <p>{{ $order->country }}</p>
                            <p class="mt-2">{{ $order->email }}</p>
                            <p>{{ $order->phone }}</p>
                        </address>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Order summary') }}</h3>
                        <dl class="mt-4 space-y-2 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-slate-500 dark:text-slate-400">{{ __('Subtotal') }}</dt>
                                <dd class="font-medium text-slate-900 dark:text-white">${{ number_format((float) $order->subtotal, 2) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-slate-500 dark:text-slate-400">{{ __('Shipping') }}</dt>
                                <dd class="font-medium text-slate-900 dark:text-white">${{ number_format((float) $order->shipping, 2) }}</dd>
                            </div>
                            <div class="flex justify-between border-t border-slate-100 pt-2 text-base dark:border-slate-800">
                                <dt class="font-bold text-slate-900 dark:text-white">{{ __('Total') }}</dt>
                                <dd class="font-extrabold text-slate-900 dark:text-white">${{ number_format((float) $order->total, 2) }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Payment method') }}</h3>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $order->paymentMethodLabel() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-storefront-layout>
