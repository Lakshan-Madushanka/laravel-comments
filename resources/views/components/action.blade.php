@php use LakM\Commenter\Helpers; @endphp

<span
    {{ $attributes->merge(['class' => 'font-medium hover:underline cursor-pointer ' . (Helpers::isFancyTheme() ? 'text-slate-600 dark:text-slate-200' : 'dark:text-white!')]) }}
    @if(!Helpers::isFancyTheme())
        @style([
            'color: ' . config('commenter.primary_color'),
        ])
    @endif
>
    {{ $slot }}
</span>
