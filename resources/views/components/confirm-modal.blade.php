@props([
    'header' => null,
    'body' => null,
    'icon' => null,
    'confirmText' => null,
    'cancelText' => null,
])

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
            x-cloak
            x-show="modalIsOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            x-on:keydown.esc.window="if (modalIsOpen) { typeof cancelAction === 'function' ? cancelAction() : (modalIsOpen = false); }"
            x-on:click.self="typeof cancelAction === 'function' ? cancelAction() : (modalIsOpen = false)"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4 backdrop-blur-xs lg:p-8"
            role="dialog"
            aria-modal="true"
            aria-labelledby="defaultModalTitle"
        >
            <!-- Modal Dialog -->
            <div
                x-show="modalIsOpen"
                x-transition:enter="transition ease-out duration-200 motion-reduce:transition-opacity"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150 motion-reduce:transition-opacity"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                class="relative w-full max-w-sm overflow-hidden rounded-2xl border border-slate-200/80 bg-white text-slate-900 shadow-2xl ring-1 ring-slate-950/5 dark:border-white/10 dark:bg-slate-900 dark:text-slate-100 dark:ring-white/10"
            >
                <!-- Close Button -->
                <button
                    type="button"
                    x-on:click="typeof cancelAction === 'function' ? cancelAction() : (modalIsOpen = false)"
                    aria-label="{{ __('Close') }}"
                    class="absolute right-3 top-3 inline-flex size-8 cursor-pointer items-center justify-center rounded-full text-slate-400 transition-colors duration-150 hover:bg-slate-900/[0.06] hover:text-slate-700 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-(--commenter-primary)/40 dark:text-slate-400 dark:hover:bg-white/[0.08] dark:hover:text-slate-100"
                >
                    <x-commenter::icons.close class="size-4" />
                </button>

                <!-- Dialog Content -->
                <div class="px-6 pb-6 pt-7 text-center">
                    @if ($icon)
                        <div
                            class="mx-auto mb-4 flex size-12 items-center justify-center rounded-full bg-slate-100 text-(--commenter-primary) ring-1 ring-slate-200/70 dark:bg-white/[0.06] dark:ring-white/10"
                        >
                            {{ $icon }}
                        </div>
                    @endif

                    @if ($header)
                        <h3
                            id="defaultModalTitle"
                            class="text-base font-semibold tracking-tight text-slate-900 dark:text-white"
                        >
                            {{ $header }}
                        </h3>
                    @endif

                    @if ($body)
                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                            {{ $body }}
                        </p>
                    @endif
                </div>

                <!-- Dialog Footer -->
                <div
                    class="grid grid-cols-2 gap-2.5 border-t border-slate-100 bg-slate-50/80 px-6 py-4 dark:border-white/[0.08] dark:bg-white/[0.02]"
                >
                    <button
                        x-on:click="typeof cancelAction === 'function' ? cancelAction() : (modalIsOpen = false)"
                        type="button"
                        class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-medium text-slate-700 shadow-xs transition-colors duration-150 hover:bg-slate-50 hover:text-slate-900 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-slate-400/40 dark:border-white/10 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        {{ $cancelText ?? __('Cancel') }}
                    </button>
                    <button
                        x-on:click="typeof confirmAction === 'function' ? confirmAction() : (modalIsOpen = false)"
                        type="button"
                        class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-(--commenter-primary) px-4 text-sm font-semibold text-white shadow-xs transition duration-150 hover:opacity-90 focus:outline-hidden focus-visible:ring-2 focus-visible:ring-(--commenter-primary)/50 focus-visible:ring-offset-2 active:scale-[0.98] dark:focus-visible:ring-offset-slate-900"
                    >
                        {{ $confirmText ?? __('Confirm') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
@endteleport
