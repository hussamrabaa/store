@props(['active' => null])

@php
    $links = [
        'dashboard' => ['label' => __('My account'), 'route' => 'dashboard'],
        'orders' => ['label' => __('My orders'), 'route' => 'dashboard.orders.index'],
        'profile' => ['label' => __('Profile'), 'route' => 'profile.edit'],
    ];
@endphp

<nav aria-label="{{ __('Account') }}" class="rounded-2xl border border-slate-200 bg-white p-2 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <ul class="flex flex-wrap gap-1">
        @foreach ($links as $key => $link)
            <li>
                <a href="{{ route($link['route']) }}"
                   @if ($active === $key) aria-current="page" @endif
                   class="inline-flex items-center rounded-xl px-4 py-2 text-sm font-semibold transition
                       @if ($active === $key)
                           bg-indigo-600 text-white shadow-sm shadow-indigo-600/20
                       @else
                           text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white
                       @endif">
                    {{ $link['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
