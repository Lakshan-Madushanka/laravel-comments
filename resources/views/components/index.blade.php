@php use LakM\Commenter\Helpers; @endphp

@props([
    'model',
])

<div class="lakm_commenter">
    <div
        x-cloak
        x-data
        @class([
            'space-y-8 dark:text-white' => !Helpers::isFancyTheme(),
            'relative overflow-hidden space-y-6 rounded-[22px] p-5 sm:p-7 backdrop-blur-2xl font-sans antialiased bg-white/85 text-slate-900 border border-slate-900/[0.06] shadow-[0_24px_60px_-15px_rgba(15,23,42,0.1),inset_0_1px_0_rgba(255,255,255,0.9)] dark:bg-[#0f131e]/80 dark:text-slate-50 dark:border-white/[0.06] dark:shadow-[0_24px_60px_-15px_rgba(0,0,0,0.7),inset_0_1px_0_rgba(255,255,255,0.06)] transition-colors duration-300 before:content-[\'\'] before:pointer-events-none before:absolute before:-top-40 before:-left-20 before:size-[420px] before:rounded-full before:bg-indigo-500/[0.12] dark:before:bg-indigo-500/[0.16] before:blur-[95px] after:content-[\'\'] after:pointer-events-none after:absolute after:-bottom-44 after:-right-20 after:size-[420px] after:rounded-full after:bg-pink-500/[0.08] dark:after:bg-pink-500/[0.10] after:blur-[95px] [&>*]:relative [&>*]:z-10' => Helpers::isFancyTheme(),
        ])
    >
        @if(config('commenter.should_confirm_link_visit'))
            <x-commenter::link-visit-confirm-modal/>
        @endif
        <livewire:comments.list-view :lazy="config('commenter.lazy_loading', true)" :model="$model"/>
        <hr @class([
            'text-gray-400' => !Helpers::isFancyTheme(),
            'border-0 h-px bg-slate-900/10 dark:bg-white/10' => Helpers::isFancyTheme(),
        ])/>
        <div id="create-comment-form">
            <livewire:comments.create-form :model="$model"/>
        </div>
    </div>
</div>

