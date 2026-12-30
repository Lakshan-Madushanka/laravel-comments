@props(['header' => null, 'body' => null])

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
            class="fixed inset-0 z-50 flex items-center justify-center bg-gray-800/75 p-4 backdrop-blur-md lg:p-8"
            role="dialog"
            aria-modal="true"
            aria-labelledby="defaultModalTitle"
        >
            <!-- Modal Dialog -->
            <div
                x-show="modalIsOpen"
                x-transition:enter="transition ease-out duration-200 motion-reduce:transition-opacity"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150 motion-reduce:transition-opacity"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="flex max-w-lg flex-col gap-4 overflow-hidden rounded-lg border border-outline bg-gray-900 bg-surface text-white shadow-lg dark:border-outline-dark dark:bg-surface-dark-alt dark:text-on-surface-dark"
            >
                <!-- Dialog Header -->
                @if ($header)
                    <div
                        class="flex items-center justify-between border-b border-outline bg-slate-800 p-4 dark:border-outline-dark dark:bg-surface-dark/20"
                    >
                        <h3
                            id="defaultModalTitle"
                            class="font-semibold tracking-wide text-on-surface-strong dark:text-on-surface-dark-strong"
                        >
                            {{ $header }}
                        </h3>
                        <button
                            type="button"
                            x-on:click="typeof cancelAction === 'function' ? cancelAction() : (modalIsOpen = false)"
                            aria-label="close modal"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                                stroke="currentColor"
                                fill="none"
                                stroke-width="1.4"
                                class="h-5 w-5"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                @endif

                <!-- Dialog Body -->
                <div class="px-4 py-8 text-center">
                    <p>
                        {{ $body }}
                    </p>
                </div>

                <!-- Dialog Footer -->
                <div
                    class="flex flex-col-reverse justify-between gap-2 border-t border-outline bg-slate-800 p-4 dark:border-outline-dark dark:bg-surface-dark/20 sm:flex-row sm:items-center md:justify-end"
                >
                    <button
                        x-on:click="typeof cancelAction === 'function' ? cancelAction() : (modalIsOpen = false)"
                        type="button"
                        class="hover:cursor-pointer whitespace-nowrap rounded-radius px-4 py-2 text-center text-sm font-medium tracking-wide text-on-surface transition hover:opacity-75 focus-visible:outline focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 dark:text-on-surface-dark dark:focus-visible:outline-primary-dark"
                    >
                        Cancel
                    </button>
                    <button
                        x-on:click="typeof confirmAction === 'function' ? confirmAction() : (modalIsOpen = false)"
                        type="button"
                        class="hover:cursor-pointer whitespace-nowrap rounded-radius border border-primary bg-primary px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark"
                    >
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
@endteleport
