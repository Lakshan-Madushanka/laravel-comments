@php use LakM\Commenter\Helpers; @endphp

@props([
    'model',
])

<div class="lakm_commenter">
    @if(Helpers::isFancyTheme())
        <div class="relative isolate overflow-hidden rounded-[26px] bg-[#f3f5f9] dark:bg-[#07090e] p-2 sm:p-4 font-sans antialiased text-slate-900 dark:text-slate-50 transition-colors duration-300">
            <div aria-hidden="true" class="pointer-events-none absolute -top-36 left-[12%] -z-10 size-[440px] rounded-full bg-indigo-500/[0.12] dark:bg-indigo-500/[0.16] blur-[110px]"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-40 right-[10%] -z-10 size-[440px] rounded-full bg-pink-500/[0.08] dark:bg-pink-500/[0.10] blur-[110px]"></div>
            <div
                x-cloak
                x-data
                class="relative space-y-6 rounded-[22px] p-5 sm:p-7 backdrop-blur-2xl bg-white/85 border border-slate-900/[0.06] shadow-[0_24px_60px_-15px_rgba(15,23,42,0.1),inset_0_1px_0_rgba(255,255,255,0.9)] dark:bg-[#0f131e]/[0.78] dark:border-white/[0.08] dark:shadow-[0_24px_60px_-15px_rgba(0,0,0,0.7),inset_0_1px_0_rgba(255,255,255,0.06)] transition-colors duration-300"
            >
                @if(config('commenter.should_confirm_link_visit'))
                    <x-commenter::link-visit-confirm-modal/>
                @endif
                <livewire:comments.list-view :lazy="config('commenter.lazy_loading', true)" :model="$model"/>
                <hr class="border-0 h-px bg-slate-900/10 dark:bg-white/10"/>
                <div id="create-comment-form">
                    <livewire:comments.create-form :model="$model"/>
                </div>
            </div>
        </div>
    @else
        <div
            x-cloak
            x-data
            class="space-y-8 dark:text-white"
        >
            @if(config('commenter.should_confirm_link_visit'))
                <x-commenter::link-visit-confirm-modal/>
            @endif
            <livewire:comments.list-view :lazy="config('commenter.lazy_loading', true)" :model="$model"/>
            <hr class="text-gray-400"/>
            <div id="create-comment-form">
                <livewire:comments.create-form :model="$model"/>
            </div>
        </div>
    @endif
</div>
