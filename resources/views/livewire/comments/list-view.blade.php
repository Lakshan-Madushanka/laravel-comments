@php
 use LakM\Commenter\Enums\Sort;
 use LakM\Commenter\Facades\SecureGuestMode;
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
    <div @class($theme->get('comments.header'))>
        <div @class($theme->get('comments.title'))>
            @if($theme->has('comments.header'))
                <h2 @class($theme->get('comments.heading'))>
                    {{ __('Comments') }}
                </h2>
                <span @class($theme->get('comments.count.pill'))>
                    <span @class($theme->get('comments.count.dot'))></span>
                    <span x-text="total"></span>
                </span>
                <livewire:comments.participants :model="$model" :max="5" />
            @else
                <h2>{{ __('Comments') }}</h2>
                <span x-text="getTotal()"></span>
            @endif
        </div>

        <div @class($theme->get('comments.actions'))>
            @if (($total > 1 || $filter === 'own') && config('commenter.show_filters'))
                <div @class($theme->get('comments.filters'))>
                    <div @class($theme->get('comments.filters.spacer'))></div>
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
                    "ms-auto flex gap-x-2 justify-end items-center",
                    "justify-between! w-full" => $this->shouldShowSingleThread()
                ])
            >
                @if($this->shouldShowSingleThread())
                    <div @class($theme->get('comments.single.thread'))>
                        <span>Single Comment Thread</span>
                        <hr @class(['inline-block grow', $theme->get('comments.single.thread.hr')]) />
                        <span
                            wire:click="showAll"
                            class="cursor-pointer"
                            @class($theme->get('comments.single.thread.action'))
                        >
                            Show Full Thread
                        </span>
                    </div>
                @endif
                <div @class($theme->get('comments.new.wrapper'))>
                    <x-commenter::link
                        type="a"
                        route="#create-comment-form"
                        @class($theme->get('comments.new.link'))
                        title="{{ __('New comment') }}"
                    >
                        <x-commenter::icons.create />
                        @if($theme->has('comments.new.label'))
                            <span @class($theme->get('comments.new.label'))>{{ __('New') }}</span>
                        @endif
                    </x-commenter::link>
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
        <div @class($theme->get('comments.pinned.wrapper'))>
            <livewire:comments.item-view
                :key="'pinned-comment'. $this->pinnedMsg->id"
                :comment="$this->pinnedMsg"
                :$guestMode
                :$model
                :$showReplyList />
        </div>
    @endif

    @if($this->pinnedMsg instanceof Reply)
        <div @class($theme->get('comments.pinned.wrapper'))>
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
        <div @class($theme->get('comments.empty'))>{{ __('You haven\'t made/approved any comments yet !') }}</div>
    @else
        <div @class($theme->get('comments.empty'))>{{ __('Be the first one to make a comment !') }}</div>
    @endif

    @if ($comments->isNotEmpty() && $model->paginationEnabled() && $paginationRequired)
        <div class="flex items-center justify-center">
            @if ($limit < $total)
                <x-commenter::button wire:click="paginate" type="button" loadingTarget="paginate">
                    {{ __('Load More') }}
                </x-commenter::button>
            @else
                <div @class($theme->get('comments.end'))>{{ __('End of comments') }}</div>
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
