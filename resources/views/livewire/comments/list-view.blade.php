@php
 use LakM\Commenter\Enums\Sort;
 use LakM\Commenter\Facades\SecureGuestMode;
 use LakM\Commenter\Helpers;
 use LakM\Commenter\Models\Comment;
 use LakM\Commenter\Models\Reply;
@endphp

<div
    x-data="{
        total: $wire.entangle('total'),
        getTotal: function () {
            return '(' + this.total + ')'
        },
    }"
    @unauthorized-comment-updated.window="$wire.$refresh()"
    @message-pinned.window="$wire.$refresh()"
    class="lakm_commenter space-y-6"
>
    <div @class([
        'flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between' => Helpers::isFancyTheme(),
    ])>
        <div
            @class([
                'text-lg font-bold dark:text-white!' => !Helpers::isFancyTheme(),
                'flex items-center gap-3' => Helpers::isFancyTheme(),
            ])
            @if(!Helpers::isFancyTheme())
                @style([
                    'color: ' . config('commenter.primary_color'),
                ])
            @endif
        >
            @if(Helpers::isFancyTheme())
                <h2 class="text-xl font-bold tracking-tight text-slate-900 dark:text-slate-50">
                    {{ __('Comments') }}
                </h2>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-[3px] rounded-full bg-slate-900/[0.04] border border-slate-900/[0.08] text-xs font-semibold font-mono text-slate-700 dark:bg-white/[0.05] dark:border-white/[0.08] dark:text-slate-300">
                    <span class="size-1.5 rounded-full bg-emerald-500 shadow-[0_0_8px_#10b981] animate-pulse"></span>
                    <span x-text="total"></span>
                </span>
                <x-commenter::participants :users="$this->participants" :max="5" />
            @else
                {{ __('Comments') }}
                <span x-text="getTotal()"></span>
            @endif
        </div>

        <div @class([
            'flex flex-col gap-y-2 sm:flex-row sm:items-center sm:justify-between' => !Helpers::isFancyTheme(),
            'flex flex-wrap items-center gap-2.5' => Helpers::isFancyTheme(),
        ])>
            @if (($total > 1 || $filter === 'own') && config('commenter.show_filters'))
                <div @class([
                        "flex gap-x-4 overflow-auto" => !Helpers::isFancyTheme(),
                        "px-2 md:px-0" => Helpers::isModernTheme(),
                        "inline-flex items-center gap-0.5 p-[3px] rounded-xl bg-slate-900/[0.04] border border-slate-900/[0.08] dark:bg-white/[0.04] dark:border-white/[0.08] overflow-x-auto max-w-full" => Helpers::isFancyTheme(),
                    ])
                >
                    <div @class([
                        "hidden",
                        "block! w-14" => !Helpers::isModernTheme() && !Helpers::isFancyTheme()
                    ])></div>
                    <x-commenter::chip
                        wire:click="setSortBy('{{Sort::TOP->value}}')"
                        wire:loading.class="pointer-events-none!"
                        :active="$sortBy === Sort::TOP"
                    >
                        {{ __('Top') }}
                    </x-commenter::chip>
                    <x-commenter::chip
                        wire:click="setSortBy('{{Sort::LATEST->value}}')"
                        wire:loading.class="pointer-events-none!"
                        :active="$sortBy === Sort::LATEST"
                    >
                        {{ __('Newest') }}
                    </x-commenter::chip>
                    <x-commenter::chip
                        wire:click="setSortBy('{{Sort::OLDEST->value}}')"
                        wire:loading.class="pointer-events-none!"
                        :active="$sortBy === Sort::OLDEST"
                    >
                        {{ __('Oldest') }}
                    </x-commenter::chip>
                    <x-commenter::chip
                        wire:click="setSortBy('{{Sort::REPLIES->value}}')"
                        wire:loading.class="pointer-events-none!"
                        :active="$sortBy === Sort::REPLIES"
                    >
                        {{ __('Replies') }}
                    </x-commenter::chip>

                    <x-commenter::chip
                        wire:click="setFilter('own')"
                        wire:loading.class="pointer-events-none!"
                        :active="$filter === 'own'"
                    >
                        {{ __('My Comments') }}
                    </x-commenter::chip>
                </div>
            @endif

            <div
                @class([
                    "flex gap-x-2 justify-end items-center",
                    "justify-between! w-full" => $this->shouldShowSingleThread()
                ])
            >
                @if($this->shouldShowSingleThread())
                    <div @class([
                        'grow flex items-center space-x-4 me-8!',
                        'text-xs font-medium text-slate-500 dark:text-slate-400' => Helpers::isFancyTheme(),
                    ])>
                        <span>Single Comment Thread</span>
                        <hr @class([
                            'inline-block grow',
                            'border-slate-900/10 dark:border-white/10' => Helpers::isFancyTheme(),
                        ]) />
                        <span
                            wire:click="showAll"
                            class="cursor-pointer"
                            @style([
                              'color: ' . config('commenter.primary_color') => !Helpers::isFancyTheme(),
                            ])
                            @class([
                                'text-indigo-600 dark:text-indigo-400 font-semibold hover:underline' => Helpers::isFancyTheme(),
                            ])
                        >
                            Show Full Thread
                        </span>
                    </div>
                @endif
                <div
                    @class([
                        'inline-flex items-center justify-center rounded-[10px] bg-linear-to-br from-indigo-600 to-purple-600 text-white shadow-[0_4px_14px_rgba(99,102,241,0.35),inset_0_1px_0_rgba(255,255,255,0.25)] hover:brightness-110 hover:-translate-y-px hover:shadow-[0_6px_20px_rgba(99,102,241,0.45),inset_0_1px_0_rgba(255,255,255,0.3)] active:scale-[0.97] transition-all duration-200 dark:from-indigo-500 dark:to-purple-500' => Helpers::isFancyTheme(),
                    ])
                    @if(!Helpers::isFancyTheme())
                        @style([
                            'color: ' . config('commenter.primary_color'),
                        ])
                    @endif
                >
                    @if(Helpers::isFancyTheme())
                        <x-commenter::link type="a" route="#create-comment-form" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-semibold text-white" title="{{ __('New comment') }}">
                            <x-commenter::icons.create />
                            <span class="hidden sm:inline">{{ __('New') }}</span>
                        </x-commenter::link>
                    @else
                        <x-commenter::link type="a" route="#create-comment-form">
                            <x-commenter::icons.create />
                        </x-commenter::link>
                    @endif
                </div>
                @if($guestMode && SecureGuestMode::enabled() && SecureGuestMode::allowed())
                    <div class="w-px h-5 bg-slate-400/50"></div>
                    <x-commenter::link type="button" wire:click="logOut">{{ __('Log out') }}</x-commenter::link>
                @endif
            </div>
        </div>
    </div>

    <div wire:loading.flex class="items-center gap-x-2 sm:gap-x-4">
        <div class="basis-14"></div>
        <x-commenter::spin class="size-5!" />
    </div>

    @if($this->pinnedMsg instanceof Comment)
        <div @class(['shadow-xl' => !Helpers::isFancyTheme()])>
            <livewire:comments.item-view
                :key="'pinned-comment'. $this->pinnedMsg->id"
                :comment="$this->pinnedMsg"
                :$guestMode
                :$model
                :$showReplyList />
        </div>
    @endif

    @if($this->pinnedMsg instanceof Reply)
        <div @class(['shadow-xl' => !Helpers::isFancyTheme()])>
            <livewire:replies.item-view
                :key="'pinned-reply-item' . $this->pinnedMsg->id"
                :message="$this->pinnedMsg['comment']"
                :relatedModel="$model"
                :reply="$this->pinnedMsg"
                :$guestMode
            />
        </div>
    @endif

    @if ($comments->isNotEmpty())
        @foreach ($comments as $comment)
            <livewire:comments.item-view
                :key="'comment'. $comment->id . '-' . microtime()"
                :$comment
                :$guestMode
                :$model
                :$showReplyList
            />
        @endforeach
    @elseif ($filter === 'own')
        <div @class([
            'text-lg' => !Helpers::isFancyTheme(),
            'rounded-2xl border border-dashed border-slate-900/[0.12] bg-slate-900/[0.02] px-6 py-10 text-center text-sm font-medium text-slate-500 dark:border-white/[0.12] dark:bg-white/[0.02] dark:text-slate-400' => Helpers::isFancyTheme(),
        ])>{{ __('You haven\'t made/approved any comments yet !') }}</div>
    @else
        <div @class([
            'text-lg' => !Helpers::isFancyTheme(),
            'rounded-2xl border border-dashed border-slate-900/[0.12] bg-slate-900/[0.02] px-6 py-10 text-center text-sm font-medium text-slate-500 dark:border-white/[0.12] dark:bg-white/[0.02] dark:text-slate-400' => Helpers::isFancyTheme(),
        ])>{{ __('Be the first one to make a comment !') }}</div>
    @endif

    @if ($comments->isNotEmpty() && $model->paginationEnabled() && $paginationRequired)
        <div class="flex items-center justify-center">
            @if ($limit < $total)
                <x-commenter::button wire:click="paginate" type="button" loadingTarget="paginate">
                    {{ __('Load More') }}
                </x-commenter::button>
            @else
                <div @class([
                    'font-bold' => !Helpers::isFancyTheme(),
                    'text-xs font-medium tracking-wide text-slate-500 dark:text-slate-400' => Helpers::isFancyTheme(),
                ])>{{ __('End of comments') }}</div>
            @endif
        </div>
    @endif

    @script
    <script>
        const highlight = () => {
            setTimeout(() => {
                highlightSyntax();
            }, 1500);
        };

        highlight();

        $wire.on('filter-applied', () => {
            highlight();
        });

        $wire.on('comment-updated', () => {
            highlight();
        });

        Livewire.on('comment-created', () => {
            highlight();
        });

        $wire.on('more-comments-loaded', () => {
            highlight();
        });
    </script>
    @endscript
</div>
