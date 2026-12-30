@props(['loadingTarget' => ''])

@teleport('body')
<div
    class="lakm_commenter"
    style="
        --commenter-primary: {{ config('commenter.primary_color') }};
        --commenter-secondary: {{ config('commenter.secondary_color') }};
        --commenter-bg-primary: {{ config('commenter.bg_primary_color') }};
        --commenter-bg-secondary: {{ config('commenter.bg_secondary_color') }};
        --commenter-active: {{ config('commenter.active_color') }};
        --commenter-hover: {{ config('commenter.hover_color') }};
        --commenter-button: {{ config('commenter.button_color') }};
        --commenter-button-hover: {{ config('commenter.button_hover_color') }};
    "
>
    <div
        x-show="show"
        x-transition
        class='commenter-scrollbar z-10 bg-gray-900/25 w-full h-screen h-svh overflow-auto flex justify-center items-center fixed top-0 start-0 dark:bg-gray-600/85'
    >
        <div
            @keydown.escape.window="show=false"
            @click.outside="show=false"
            {{$attributes->class(['commenter-scrollbar z-20 rounded-sm border border-gray-200 bg-white dark:bg-slate-800 dark:border-black shadow-lg mx-2 w-full max-h-[50svh] lg:max-h-[65svh] overflow-auto sm:w-auto sm:min-w-lg'])}}
        >
            <div class="flex w-full items-center justify-end px-3 pt-3">
                <button
                    type="button"
                    @click="show=false"
                    aria-label="{{ __('Close') }}"
                    class="inline-flex size-8 cursor-pointer items-center justify-center rounded-full text-slate-500 transition-colors duration-150 hover:bg-slate-900/[0.06] hover:text-slate-900 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-indigo-500/40 dark:text-slate-400 dark:hover:bg-white/[0.08] dark:hover:text-slate-100"
                >
                    <x-commenter::icons.close class="size-4" />
                </button>
            </div>

            <div>
                {{ $slot }}
            </div>

            <div wire:loading.flex class="mb-4 flex w-full items-center justify-center">
                <x-commenter::spin wire:loading.inline-block wire:target="{{$loadingTarget}}" class="text-black!" />
            </div>
        </div>
    </div>
</div>
@endteleport
