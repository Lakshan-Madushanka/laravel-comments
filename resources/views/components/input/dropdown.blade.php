@php use LakM\Commenter\Helpers; @endphp

<div {{$attributes->merge(['class' => 'inline-flex'])}}>
    <div
        @class([
            'transition-[opacity,margin] hover:bg-[' . config('commenter.hover_color') . ']! duration min-w-60 shadow-xl rounded-xl divide-gray-200 dark:bg-neutral-800 dark:border dark:border-neutral-700 dark:divide-neutral-700' => !Helpers::isFancyTheme(),
            'min-w-48 rounded-xl border border-slate-900/[0.08] bg-white p-1 shadow-[0_14px_32px_-6px_rgba(15,23,42,0.15)] dark:border-white/[0.1] dark:bg-[#181f30] dark:shadow-[0_14px_32px_-6px_rgba(0,0,0,0.75)] transition-all duration-150' => Helpers::isFancyTheme(),
        ])
        role="menu" aria-orientation="vertical" aria-labelledby="hs-dropdown-with-dividers"
        @if(!Helpers::isFancyTheme())
            @style([
                'background: ' . config('commenter.bg_primary_color')
            ])
        @endif
    >
        {{$slot}}
    </div>
</div>
