@props([
    'users' => [],
    'max' => 5,
])

@php
    use LakM\Commenter\Helpers;

    $participants = collect($users)->filter()->values();
    $max = max(1, (int) $max);
    $visible = $participants->take($max);
    $remaining = $participants->count() - $visible->count();

    $nameOf = static fn ($participant): string => (string) (is_array($participant)
        ? ($participant['name'] ?? '')
        : ($participant->name ?? ''));

    $photoOf = static fn ($participant): ?string => is_array($participant)
        ? ($participant['photo'] ?? null)
        : ($participant->photo ?? null);

    $profileUrlOf = static fn ($participant): ?string => is_array($participant)
        ? ($participant['profileUrl'] ?? null)
        : ($participant->profileUrl ?? null);
@endphp

@if (Helpers::isFancyTheme() && $participants->isNotEmpty())
    <div
        x-data="{ open: false }"
        @keydown.escape.window="if (open) { open = false; $refs.trigger?.focus(); }"
        {{ $attributes->class('relative inline-flex shrink-0') }}
    >
        <button
            type="button"
            x-ref="trigger"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-haspopup="dialog"
            aria-label="{{ __('View participants') }}"
            class="group/stack inline-flex shrink-0 cursor-pointer items-center rounded-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500/50 focus-visible:ring-offset-2 focus-visible:ring-offset-white dark:focus-visible:ring-offset-[#0f131e]"
        >
            <span class="flex items-center">
                @foreach ($visible as $participant)
                    @php
                        $name = $nameOf($participant);
                        $photo = $photoOf($participant);
                        $initial = mb_strtoupper(mb_substr($name !== '' ? $name : '?', 0, 1));
                    @endphp
                    <span
                        @class([
                            'relative inline-flex shrink-0 transition-all duration-200 ease-out hover:z-20 hover:-translate-y-1 hover:scale-105 motion-reduce:transition-none motion-reduce:hover:translate-y-0 motion-reduce:hover:scale-100',
                            '-ms-2.5' => !$loop->first,
                        ])
                    >
                        @if ($photo)
                            <img
                                src="{{ $photo }}"
                                alt="{{ $name }}"
                                title="{{ $name }}"
                                class="size-9 shrink-0 rounded-full object-cover ring-2 ring-white dark:ring-[#181f30] shadow-[0_2px_6px_rgba(15,23,42,0.16)]"
                            />
                        @else
                            <span
                                title="{{ $name }}"
                                aria-label="{{ $name }}"
                                class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-slate-200 text-xs font-semibold text-slate-600 ring-2 ring-white dark:bg-white/10 dark:text-slate-200 dark:ring-[#181f30]"
                            >{{ $initial }}</span>
                        @endif
                    </span>
                @endforeach

                @if ($remaining > 0)
                    <span class="relative inline-flex shrink-0 -ms-2.5 transition-all duration-200 ease-out hover:z-20 hover:-translate-y-1 hover:scale-105 motion-reduce:transition-none motion-reduce:hover:translate-y-0 motion-reduce:hover:scale-100">
                        <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-slate-200/90 text-[0.8rem] font-medium tabular-nums text-slate-700 ring-2 ring-white dark:bg-white/10 dark:text-slate-200 dark:ring-[#181f30]">
                            +{{ $remaining }}
                        </span>
                    </span>
                @endif
            </span>
        </button>

        <div
            x-cloak
            x-show="open"
            x-transition.origin.top.left
            @click.outside="open = false"
            role="dialog"
            aria-label="{{ __('Participants') }}"
            class="absolute left-0 top-full z-30 mt-2 w-60 max-w-[calc(100vw-3rem)] rounded-xl border border-slate-900/[0.08] bg-white p-1.5 shadow-[0_14px_32px_-6px_rgba(15,23,42,0.18)] dark:border-white/[0.1] dark:bg-[#181f30] dark:shadow-[0_14px_32px_-6px_rgba(0,0,0,0.75)]"
        >
            <div class="flex items-center justify-between px-2 pb-1.5 pt-1">
                <span class="text-[0.68rem] font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    {{ __('Participants') }}
                </span>
                <span class="font-mono text-[0.68rem] text-slate-400 dark:text-slate-500">
                    {{ $participants->count() }}
                </span>
            </div>

            <ul class="commenter-scrollbar max-h-64 space-y-0.5 overflow-y-auto">
                @foreach ($participants as $participant)
                    @php
                        $name = $nameOf($participant);
                        $photo = $photoOf($participant);
                        $profileUrl = $profileUrlOf($participant);
                        $initial = mb_strtoupper(mb_substr($name !== '' ? $name : '?', 0, 1));
                    @endphp
                    <li>
                        @if ($profileUrl)
                            <a
                                href="{{ $profileUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex items-center gap-2.5 rounded-lg px-2 py-1.5 text-sm text-slate-700 transition-colors hover:bg-slate-900/[0.05] hover:text-slate-900 dark:text-slate-200 dark:hover:bg-white/[0.06] dark:hover:text-slate-50"
                            >
                                @if ($photo)
                                    <img
                                        src="{{ $photo }}"
                                        alt=""
                                        class="size-7 shrink-0 rounded-full object-cover ring-2 ring-white dark:ring-[#181f30]"
                                    />
                                @else
                                    <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-slate-200 text-[0.68rem] font-semibold text-slate-600 ring-2 ring-white dark:bg-white/10 dark:text-slate-200 dark:ring-[#181f30]">
                                        {{ $initial }}
                                    </span>
                                @endif
                                <span class="truncate">{{ $name }}</span>
                            </a>
                        @else
                            <div class="flex items-center gap-2.5 px-2 py-1.5 text-sm text-slate-700 dark:text-slate-200">
                                @if ($photo)
                                    <img
                                        src="{{ $photo }}"
                                        alt=""
                                        class="size-7 shrink-0 rounded-full object-cover ring-2 ring-white dark:ring-[#181f30]"
                                    />
                                @else
                                    <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-slate-200 text-[0.68rem] font-semibold text-slate-600 ring-2 ring-white dark:bg-white/10 dark:text-slate-200 dark:ring-[#181f30]">
                                        {{ $initial }}
                                    </span>
                                @endif
                                <span class="truncate">{{ $name }}</span>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
