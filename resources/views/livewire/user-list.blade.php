@php
    use LakM\Commenter\Helpers;

    $isFancy = Helpers::isFancyTheme();

    $kbdClass = [
        'inline-flex h-4 min-w-4 items-center justify-center rounded border px-1 font-sans text-[0.62rem] font-semibold leading-none',
        'border-gray-300 bg-gray-50 text-gray-600 dark:border-slate-700 dark:bg-slate-800 dark:text-gray-300' => !$isFancy,
        'border-slate-900/[0.08] bg-slate-900/[0.03] text-slate-500 dark:border-white/[0.08] dark:bg-white/[0.04] dark:text-slate-400' => $isFancy,
    ];
@endphp

<div>
    @if ($show)
        <div
            @class([
                'w-full overflow-hidden',
                'rounded-sm bg-(--commenter-bg-primary) shadow-lg dark:bg-slate-900! dark:text-white!' => !$isFancy,
                'rounded-xl border border-slate-900/[0.08] bg-white shadow-[0_14px_32px_-6px_rgba(15,23,42,0.18)] dark:border-white/[0.1] dark:bg-[#181f30] dark:text-slate-50 dark:shadow-[0_14px_32px_-6px_rgba(0,0,0,0.75)]' => $isFancy,
            ])
        >
            <div
                x-data
                @keydown.up.prevent="$focus.wrap().previous()"
                @keydown.down.prevent="$focus.wrap().next()"
                @keydown.up.window.prevent="if (! $el.contains(document.activeElement)) $focus.wrap().last()"
                @keydown.down.window.prevent="if (! $el.contains(document.activeElement)) $focus.wrap().first()"
                class="flex max-h-96 flex-col"
            >
                <div
                    @class([
                        'flex items-center justify-between gap-3 border-b px-3 py-2',
                        'border-gray-200 dark:border-slate-800' => !$isFancy,
                        'border-slate-900/[0.06] dark:border-white/[0.06]' => $isFancy,
                    ])
                >
                    <span
                        @class([
                            'inline-flex items-center gap-1.5 text-[0.68rem] font-semibold uppercase tracking-wide',
                            'text-gray-600 dark:text-gray-300' => !$isFancy,
                            'text-slate-500 dark:text-slate-400' => $isFancy,
                        ])
                    >
                        <span
                            aria-hidden="true"
                            @class([
                                'inline-flex size-4 items-center justify-center rounded-md text-[0.68rem] font-bold leading-none',
                                'bg-gray-200 text-gray-700 dark:bg-slate-700 dark:text-gray-200' => !$isFancy,
                                'bg-indigo-600/10 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400' => $isFancy,
                            ])
                        >@</span>
                        {{ __('Mention someone') }}
                    </span>

                    @if (filled($this->search))
                        <span
                            @class([
                                'max-w-40 truncate rounded-md px-1.5 py-0.5 font-mono text-[0.68rem]',
                                'bg-gray-100 text-gray-600 dark:bg-slate-800 dark:text-gray-300' => !$isFancy,
                                'bg-slate-900/[0.05] text-slate-500 dark:bg-white/[0.06] dark:text-slate-400' => $isFancy,
                            ])
                        >&#64;{{ $this->search }}</span>
                    @endif
                </div>

                <div class="commenter-scrollbar min-h-0 flex-1 overflow-y-auto p-1.5">
                    @forelse ($users as $user)
                        @php
                            $name = (string) $user->name;
                            $initial = mb_strtoupper(mb_substr($name !== '' ? $name : '?', 0, 1));
                            $profileUrl = $user->profileUrl ?? null;
                            $itemClass = [
                                'group flex w-full cursor-pointer items-center gap-3 rounded-lg px-2.5 py-2 text-start transition-colors duration-150 focus:outline-hidden',
                                'hover:bg-(--commenter-hover) focus:bg-(--commenter-hover)' => !$isFancy,
                                'text-slate-700 hover:bg-slate-900/[0.05] hover:text-slate-900 focus:bg-slate-900/[0.05] focus:text-slate-900 focus-visible:ring-2 focus-visible:ring-indigo-500/40 focus-visible:ring-inset dark:text-slate-200 dark:hover:bg-white/[0.06] dark:hover:text-slate-50 dark:focus:bg-white/[0.06] dark:focus:text-slate-50' => $isFancy,
                            ];
                        @endphp
                        @if ($profileUrl)
                            <a
                                wire:key="mention-user-{{ $loop->index }}-{{ md5($name . '|' . ($user->email ?? '')) }}"
                                href="{{ $profileUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                title="{{ __('Mention :name', ['name' => $name]) }}"
                                aria-label="{{ __('Mention :name', ['name' => $name]) }}"
                                @click="if ($event.metaKey || $event.ctrlKey || $event.shiftKey || $event.altKey) return; $event.preventDefault(); $wire.userSelected(@js($user->name))"
                                @class($itemClass)
                            >
                        @else
                            <button
                                wire:key="mention-user-{{ $loop->index }}-{{ md5($name . '|' . ($user->email ?? '')) }}"
                                wire:click="userSelected(@js($user->name))"
                                type="button"
                                title="{{ __('Mention :name', ['name' => $name]) }}"
                                aria-label="{{ __('Mention :name', ['name' => $name]) }}"
                                @class($itemClass)
                            >
                        @endif
                            @if ($user->photo)
                                <img
                                    src="{{ $user->photo }}"
                                    alt=""
                                    loading="lazy"
                                    @class([
                                        'h-8 w-8 shrink-0 rounded-full object-cover',
                                        'border border-gray-200' => !$isFancy,
                                        'shadow-[0_2px_6px_rgba(15,23,42,0.16)] ring-2 ring-white dark:ring-[#181f30]' => $isFancy,
                                    ])
                                />
                            @else
                                <span
                                    aria-hidden="true"
                                    @class([
                                        'inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-bold',
                                        'bg-gray-400 text-white dark:bg-slate-700' => !$isFancy,
                                        'bg-slate-200 font-semibold text-slate-600 shadow-[0_2px_6px_rgba(15,23,42,0.16)] ring-2 ring-white dark:bg-white/10 dark:text-slate-200 dark:ring-[#181f30]' => $isFancy,
                                    ])
                                >
                                    {{ $initial }}
                                </span>
                            @endif

                            <span class="min-w-0 flex-1 truncate text-sm font-semibold">
                                <span
                                    @class([
                                        'font-bold' => !$isFancy,
                                        'text-indigo-600 dark:text-indigo-400' => $isFancy,
                                    ])
                                >@</span><span>{{ $name }}</span>
                            </span>
                        @if ($profileUrl)
                            </a>
                        @else
                            </button>
                        @endif
                    @empty
                        <div
                            @class([
                                'flex flex-col items-center justify-center gap-1 px-4 py-8 text-center',
                                'text-gray-600 dark:text-gray-300' => !$isFancy,
                                'text-slate-600 dark:text-slate-300' => $isFancy,
                            ])
                        >
                            <span
                                aria-hidden="true"
                                @class([
                                    'mb-1 inline-flex size-9 items-center justify-center rounded-full',
                                    'bg-gray-200 text-gray-500 dark:bg-slate-800 dark:text-gray-400' => !$isFancy,
                                    'bg-slate-900/[0.04] text-slate-400 dark:bg-white/[0.05] dark:text-slate-500' => $isFancy,
                                ])
                            >
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                            </span>
                            <p class="text-sm font-medium">
                                {{ filled($this->search) ? __('No users match your search.') : __('No users available to mention.') }}
                            </p>
                            @if (filled($this->search))
                                <p class="text-xs opacity-70">
                                    {{ __('Try a different name.') }}
                                </p>
                            @endif
                        </div>
                    @endforelse

                    @if ($this->limit < $this->total)
                        <div x-intersect="$wire.loadMore" class="invisible h-px w-full" aria-hidden="true"></div>
                    @endif

                    <div
                        wire:loading.flex
                        @class([
                            'items-center justify-center gap-2 px-3 py-2 text-xs',
                            'text-gray-600 dark:text-gray-300' => !$isFancy,
                            'text-slate-500 dark:text-slate-400' => $isFancy,
                        ])
                    >
                        <x-commenter::spin class="size-4 text-center" />
                        <span>{{ __('Loading') }}...</span>
                    </div>
                </div>

                <div
                    @class([
                        'hidden items-center justify-between gap-3 border-t px-3 py-1.5 text-[0.68rem] sm:flex',
                        'border-gray-200 text-gray-500 dark:border-slate-800 dark:text-gray-400' => !$isFancy,
                        'border-slate-900/[0.06] text-slate-500 dark:border-white/[0.06] dark:text-slate-400' => $isFancy,
                    ])
                >
                    <span class="inline-flex items-center gap-1.5">
                        <kbd @class($kbdClass)>↑</kbd>
                        <kbd @class($kbdClass)>↓</kbd>
                        {{ __('Navigate') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <kbd @class($kbdClass)>↵</kbd>
                        {{ __('Select') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <kbd @class($kbdClass)>Esc</kbd>
                        {{ __('Close') }}
                    </span>
                </div>
            </div>
        </div>
    @endif
</div>
