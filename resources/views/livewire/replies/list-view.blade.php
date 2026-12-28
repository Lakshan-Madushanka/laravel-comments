@php use LakM\Commenter\Enums\Sort;use LakM\Commenter\Helpers; @endphp
<div x-data="{ total: $wire.entangle('total') }" @class([
    'space-y-6' => !Helpers::isFancyTheme(),
    'flex flex-col' => Helpers::isFancyTheme(),
])>
    @if ($total > 1 && config('commenter.show_filters') && $showFilters)
        <div @class([
            'flex flex-col gap-y-2 sm:flex-row sm:items-center sm:justify-between' => !Helpers::isFancyTheme(),
            'pt-3 pb-1 flex items-center' => Helpers::isFancyTheme(),
            'pl-9 sm:pl-[52px]' => Helpers::isFancyTheme() && !$nested,
            'pl-9 sm:pl-[46px]' => Helpers::isFancyTheme() && $nested,
        ])>
            <div @class([
                'commenter-scrollbar flex gap-x-2 overflow-auto overflow-x-auto sm:gap-x-3' => !Helpers::isFancyTheme(),
                'commenter-scrollbar inline-flex items-center gap-0.5 p-[3px] rounded-xl bg-slate-900/[0.04] border border-slate-900/[0.08] dark:bg-white/[0.04] dark:border-white/[0.08] overflow-x-auto max-w-full' => Helpers::isFancyTheme(),
            ])>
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
                    wire:click="setFilter('own')"
                    wire:loading.class="pointer-events-none!"
                    :active="$filter === 'own'"
                >
                    {{ __('My Replies') }}
                </x-commenter::chip>
            </div>
        </div>
    @endif

    <div wire:loading.flex wire.target="setSortBy" @class([
        'items-center gap-x-2 sm:gap-x-4',
        'pl-9 sm:pl-[52px] pt-2' => Helpers::isFancyTheme() && !$nested,
        'pl-9 sm:pl-[46px] pt-2' => Helpers::isFancyTheme() && $nested,
    ])>
        <x-commenter::spin class="size-5!" />
    </div>

    @if ($replies->isNotEmpty())
        @foreach ($replies as $reply)
            @if(Helpers::isFancyTheme())
                <div @class([
                    'relative pt-3',
                    "before:content-[''] before:pointer-events-none before:absolute before:top-0 before:h-[36px] before:border-l-2 before:border-b-2 before:border-slate-900/[0.12] dark:before:border-slate-400/[0.18] before:rounded-bl-[14px] hover:before:border-indigo-500 dark:hover:before:border-indigo-400 before:transition-colors not-last:after:content-[''] not-last:after:pointer-events-none not-last:after:absolute not-last:after:top-0 not-last:after:bottom-0 not-last:after:w-0.5 not-last:after:bg-slate-900/[0.12] dark:not-last:after:bg-slate-400/[0.18]",
                    'pl-9 sm:pl-[52px] before:left-[24px] sm:before:left-[30px] before:w-3.5 sm:before:w-[22px] not-last:after:left-[24px] sm:not-last:after:left-[30px]' => !$nested,
                    'pl-9 sm:pl-[46px] before:left-[24px] before:w-3.5 sm:before:w-[22px] not-last:after:left-[24px]' => $nested,
                ])>
                    <livewire:replies.item-view
                        :key="'reply-item' . $reply->id . '-' . microtime()"
                        :$message
                        :$relatedModel
                        :$reply
                        :$guestMode
                    />
                </div>
            @else
                <livewire:replies.item-view
                    :key="'reply-item' . $reply->id . '-' . microtime()"
                    :$message
                    :$relatedModel
                    :$reply
                    :$guestMode
                />
            @endif
        @endforeach
    @endif

    @if ($replies->isEmpty() && $filter === 'own')
        <div @class([
            'pl-9 sm:pl-[52px] text-sm text-slate-500 dark:text-slate-400' => Helpers::isFancyTheme() && !$nested,
            'pl-9 sm:pl-[46px] text-sm text-slate-500 dark:text-slate-400' => Helpers::isFancyTheme() && $nested,
        ])>{{ __('You haven\'t made/approved any replies yet !') }}</div>
    @endif

    @if ($replies->isNotEmpty() && config('commenter.reply.pagination.enabled') && $paginationRequired)
        <div class="flex items-center justify-center">
            @if ($limit < $currentTotal)
                <x-commenter::button wire:click="paginate" size="sm" type="button" loadingTarget="paginate">
                    {{ __('Load More') }}
                </x-commenter::button>
            @else
                <div @class([
                    'font-bold' => !Helpers::isFancyTheme(),
                    'text-xs font-medium tracking-wide text-slate-500 dark:text-slate-400' => Helpers::isFancyTheme(),
                ])>{{ __('End of replies') }}</div>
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

        $wire.on('show-reply', () => {
            highlight();
        });

        $wire.on('filter-applied', () => {
            highlight();
        });

        $wire.on('reply-updated', () => {
            highlight();
        });

        $wire.on('unauthorized-reply-updated', (event) => {
            if (event.messageId === @js($message->getKey())) {
                $wire.$set('total', --$wire.total);
            }
        });

        Livewire.on("reply-created-@js($message->getKey())", () => {
            highlight();
        });

        $wire.on('more-replies-loaded', () => {
            highlight();
        });
    </script>
    @endscript
</div>