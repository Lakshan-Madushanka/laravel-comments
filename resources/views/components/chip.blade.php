
@php use LakM\Commenter\Helpers; @endphp

@props([
    'active' => false
])

@php
    $bgColor = "";

    if (Helpers::isDefaultTheme()) {
        $bgColor = "bg-[" . config('commenter.bg_primary_color') . "]" . " dark:bg-slate-700!";
    }

    if (Helpers::isDefaultTheme() && $active) {
        $bgColor = "bg-[" . config('commenter.active_color') . "]" . " dark:bg-slate-500!";
    }

    if (Helpers::isGithubTheme()) {
        $bgColor = "bg-[" . config('commenter.bg_primary_color') . "]" . " dark:bg-slate-800!";
    }

    if (Helpers::isGithubTheme() && $active) {
        $bgColor = "bg-[" . config('commenter.active_color') . "]" . " dark:bg-slate-700!";
    }

    if (Helpers::isModernTheme()) {
        $bgColor = "bg-[" . config('commenter.bg_primary_color') . "]" . " dark:bg-slate-800!";
    }

    if (Helpers::isModernTheme() && $active) {
        $bgColor = "bg-[" . config('commenter.active_color') . "]" . " dark:bg-slate-700!";
    }
@endphp

@if (Helpers::isFancyTheme())
    <div {{ $attributes
        ->class([
            'inline-flex items-center px-3 py-[5px] text-[0.78rem] font-semibold rounded-[9px] border cursor-pointer whitespace-nowrap transition-all duration-200',
            'text-slate-900 bg-white border-slate-900/[0.08] shadow-[0_2px_6px_rgba(0,0,0,0.12)] dark:text-slate-50 dark:bg-[#181f30] dark:border-white/[0.08]' => $active,
            'text-slate-500 border-transparent hover:text-slate-900 hover:bg-slate-900/[0.04] dark:text-slate-400 dark:hover:text-slate-50 dark:hover:bg-white/[0.04]' => !$active,
        ])
        ->merge() }}
    >
        {{ $slot }}
    </div>
@else
    <div {{ $attributes
        ->class([
            $bgColor,
            'px-2 border shadow-sm py-1 dark:text-black! rounded-sm cursor-pointer transition ms-[-6px] sm:ms-[2px] text-nowrap dark:text-white! text-sm',
            "hover:bg-["  . config('commenter.hover_color') . "]!",
            "border dark:hover:bg-slate-800! dark:border-0" => Helpers::isDefaultTheme(),
            "dark:hover:bg-slate-900!" => Helpers::isGithubTheme(),
            "rounded-lg dark:hover:bg-slate-600!" => Helpers::isModernTheme(),
        ])
        ->merge() }}
        @style([
            'color: ' . config('commenter.primary_color'),
            'background: ' . config('commenter.bg_primary_color') => !$active && (Helpers::isGithubTheme() || Helpers::isModernTheme()),
            'background: ' . config('commenter.active_color') => $active && (Helpers::isGithubTheme() || Helpers::isModernTheme()),
        ])
    >
        {{ $slot }}
    </div>
@endif
