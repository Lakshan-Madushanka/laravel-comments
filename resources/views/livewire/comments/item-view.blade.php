@php use LakM\Commenter\Helpers; @endphp

<div
    x-ref="comment{{ $comment->getKey() }}"
    x-data="{ showReplyList: @js($showReplyList), replyCount: @js($comment->replies_count), isCollapsed: false }"
    x-effect="if (replyCount <= 0) isCollapsed = false"
    @class([
        "flex gap-x-2 sm:gap-x-4 pb-2 dark:bg-black! dark:text-white!" => !Helpers::isFancyTheme(),
        "border rounded-lg p-4" => Helpers::isModernTheme(),
        "flex flex-col transition-all duration-200" => Helpers::isFancyTheme(),
        "rounded-2xl p-1 bg-linear-to-br from-indigo-500/[0.08] to-purple-500/[0.04] border border-indigo-500/25 dark:from-indigo-500/[0.12] dark:to-purple-500/[0.05] dark:border-indigo-400/30" => Helpers::isFancyTheme() && $comment->is_pinned,
    ])
    @if(!Helpers::isFancyTheme())
        @style([
            'color: ' . config('commenter.secondary_color') . ';' . 'background: ' . config('commenter.bg_secondary_color')
        ])
    @endif
>
    @if(Helpers::isFancyTheme())
        <div class="group/comment flex items-stretch gap-3 rounded-[14px] p-2.5 sm:p-3 hover:bg-slate-900/[0.025] dark:hover:bg-white/[0.03] transition-colors duration-200">
            <div class="relative flex flex-col items-center shrink-0 w-[38px]">
                <a href="{{ $profileUrl ?? $comment->ownerPhotoUrl($authMode) }}" target="_blank" class="block">
                    <img
                        class="rounded-full h-[38px] w-[38px] object-cover border-2 border-white dark:border-[#181f30] shadow-[0_3px_10px_rgba(0,0,0,0.18)]"
                        src="{{ $comment->ownerPhotoUrl() }}"
                        alt="{{ $comment->ownerName($authMode) }}"
                    />
                </a>
                <div
                    x-cloak
                    x-show="showReplyList && !isCollapsed && replyCount > 0"
                    class="w-0.5 flex-1 mt-1.5 -mb-3 rounded-full bg-slate-900/[0.12] dark:bg-slate-400/[0.18]"
                ></div>
            </div>
    @else
        <div
            @class([
                "basis-14",
                'hidden' => Helpers::isModernTheme()
            ])
        >
            <a href="{{ $profileUrl ?? $comment->ownerPhotoUrl($authMode) }}" target="_blank">
                <img
                    class="h-10 w-10 sm:h-12 sm:w-12 rounded-full border border-gray-200"
                    src="{{ $comment->ownerPhotoUrl() }}"
                    alt="{{ $comment->ownerName($authMode) }}"
                />
            </a>
        </div>
    @endif

    <div
        x-data="{ showUpdateForm: false }"
        @comment-update-discarded.window="(e) => {
             if(e.detail.commentId === @js($comment->getKey())) {
                   showUpdateForm = false;
             }
        }"
        class="w-full min-w-0"
    >
        <div
            x-show="!showUpdateForm"
            x-transition
            @class([
                "rounded border border-gray-200 dark:border-slate-700" => Helpers::isGithubTheme(),
                "flex w-full gap-x-4" => Helpers::isModernTheme(),
            ])
        >
            <div
                @class([
                    "hidden md:block md:w-[5%] lg:w-[4%] rounded-xl -ms-2",
                    'hidden!' => !Helpers::isModernTheme(),
                ])

            >
                <div
                    class="h-full flex flex-col items-center justify-center dark:text-black"
                >
                    <div
                        class="w-[2px] h-[30%] bg-black"
                        @style([
                            'background: ' . config('commenter.bg_primary_color')
                        ])
                    >
                    </div>
                    @if(isset($comment->score))
                        <div class="p-[6px_12px] rounded-full bg-gray-200 text-sm">
                            {{$comment->score}}
                        </div>
                    @endif
                    <div
                        class="w-[2px] h-[30%] bg-black"
                        @style([
                            'background: ' . config('commenter.bg_primary_color')
                        ])
                    >
                    </div>
                </div>
            </div>

            <div @class(["w-full md:w-[96%]" => Helpers::isModernTheme()])>
                <div
                    @class([
                        "flex items-center justify-between p-1",
                        "mb-2 border-b border-gray-100 bg-gray-100 dark:bg-slate-800 dark:border-slate-900" => Helpers::isGithubTheme()
                    ])
                >
                    <div
                        @class([
                            "flex items-center gap-4" => Helpers::isModernTheme()
                        ])
                    >
                        <div
                            @class([
                                "hidden" => !Helpers::isModernTheme()
                            ])
                        >
                            <a href="{{ $profileUrl ?? $comment->ownerPhotoUrl($authMode) }}" target="_blank">
                                <img
                                    class="h-8 w-8 sm:h-10 sm:w-10 rounded-full border border-gray-200"
                                    src="{{ $comment->ownerPhotoUrl() }}"
                                    alt="{{ $comment->ownerName($authMode) }}"
                                />
                            </a>
                        </div>

                        <div>
                            <span class="font-semibold text-sm sm:hidden me-px">
                                {{ Str::limit($comment->ownerName($authMode), 10) }}
                            </span>

                            <span class="hidden font-semibold text-sm sm:inline me-px">
                                {{ Str::limit($comment->ownerName($authMode), 25) }}
                            </span>

                            <span @class([
                                "inline-block h-2 w-px bg-black me-px" => !Helpers::isFancyTheme(),
                                "hidden" => Helpers::isFancyTheme(),
                            ])></span>

                            @if (config('commenter.date_format') === 'diff')
                                <span
                                    @class([
                                        "text-xs" => !Helpers::isFancyTheme(),
                                        "font-mono text-[0.72rem] text-slate-500 dark:text-slate-400 ms-1" => Helpers::isFancyTheme(),
                                    ])
                                    :title="moment(@js($comment->created_at)).format('YYYY/M/D H:mm')"
                                >
                                    {{ $comment->created_at->diffForHumans() }}
                                </span>
                            @else
                                <span
                                    x-text="moment(@js($comment->created_at)).format('YYYY/M/D H:mm')"
                                    @class([
                                        "text-xs" => !Helpers::isFancyTheme(),
                                        "font-mono text-[0.72rem] text-slate-500 dark:text-slate-400 ms-1" => Helpers::isFancyTheme(),
                                    ])
                                ></span>
                            @endif

                            @if(Helpers::isFancyTheme() && $comment->is_pinned)
                                <span class="inline-flex items-center gap-1 text-[0.68rem] font-semibold text-indigo-600 bg-indigo-600/10 dark:text-indigo-400 dark:bg-indigo-500/15 px-2 py-0.5 rounded-full ms-1.5" title="{{__('Pinned')}}">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M16 3H8a1 1 0 0 0-1 1v3.586l-2.707 2.707A1 1 0 0 0 5 12h6v8l1 2 1-2v-8h6a1 1 0 0 0 .707-1.707L17 7.586V4a1 1 0 0 0-1-1z"/></svg>
                                    {{ __('Pinned') }}
                                </span>
                            @endif

                            @if ($comment->isEdited())
                                <span @class([
                                    "inline-block h-2 w-px bg-black mx-px" => !Helpers::isFancyTheme(),
                                    "hidden" => Helpers::isFancyTheme(),
                                ])></span>
                                <span @class([
                                    "text-xs" => !Helpers::isFancyTheme(),
                                    "font-mono text-[0.72rem] text-slate-500 dark:text-slate-400 ms-1 italic" => Helpers::isFancyTheme(),
                                ])>{{ __('Edited') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="relative flex items-center justify-center gap-x-2">
                        @if(Helpers::isFancyTheme())
                            <button
                                type="button"
                                x-cloak
                                x-show="replyCount > 0"
                                @click="isCollapsed = !isCollapsed"
                                class="inline-flex cursor-pointer items-center gap-1 rounded-lg px-2 py-1 text-[0.72rem] font-semibold text-slate-500 transition-all duration-150 hover:bg-slate-900/[0.05] hover:text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500/40 dark:text-slate-400 dark:hover:bg-white/[0.06] dark:hover:text-slate-50 md:opacity-0 md:group-hover/comment:opacity-100 md:focus-visible:opacity-100"
                                :class="isCollapsed && 'md:opacity-100'"
                                :aria-expanded="(!isCollapsed).toString()"
                                :aria-label="isCollapsed ? @js(__('Expand thread')) : @js(__('Collapse thread'))"
                            >
                                <span x-text="isCollapsed ? @js(__('Expand')) : @js(__('Collapse'))"></span>
                                <span class="inline-flex transition-transform duration-200" :class="{ 'rotate-180': isCollapsed }">
                                    <x-commenter::icons.chevron-up class="size-3" />
                                </span>
                            </button>
                        @endif

                        @if(Helpers::isFancyTheme() && isset($comment->score))
                            <span
                                title="{{ __('Score') }}"
                                @class([
                                    'inline-flex items-center gap-1 px-2 py-0.5 rounded-full font-mono text-[0.72rem] font-semibold tabular-nums border',
                                    'bg-emerald-500/10 border-emerald-500/25 text-emerald-700 dark:bg-emerald-500/15 dark:border-emerald-400/30 dark:text-emerald-300' => $comment->score > 0,
                                    'bg-rose-500/10 border-rose-500/25 text-rose-700 dark:bg-rose-500/15 dark:border-rose-400/30 dark:text-rose-300' => $comment->score < 0,
                                    'bg-slate-900/[0.04] border-slate-900/[0.08] text-slate-600 dark:bg-white/[0.04] dark:border-white/[0.08] dark:text-slate-400' => $comment->score == 0,
                                ])
                            >
                                @if($comment->score > 0)
                                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                                    +{{ $comment->score }}
                                @elseif($comment->score < 0)
                                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                    {{ $comment->score }}
                                @else
                                    {{ $comment->score }}
                                @endif
                            </span>
                        @endif

                    @if ($canManipulate)
                        <div class="relative flex items-center justify-center gap-x-2">
                            @if($comment->is_pinned && !Helpers::isFancyTheme())
                                <span class="absolute top-[-45px] right-[-35px] font-bold text-sm"
                                      title="{{__('Pinned')}}">
                                    <x-commenter::icons.pinned
                                        height="40"
                                        width="40"
                                        fill="{{config('commenter.primary_color')}}"
                                    />
                                </span>
                            @endif

                            <div title="{{ __('My Comment') }}">
                                <x-commenter::user-check height="14" width="14" />
                            </div>

                            <x-commenter::spin wire:loading wire:target="delete({{$comment}})" class="text-blue-500!" />

                            <div
                                x-data="{ showEditMenu: false }"
                                wire:loading.remove
                                wire:target="delete({{ $comment }})"
                                class="relative cursor-pointer"
                            >
                                <div @click="showEditMenu ? showEditMenu = false : showEditMenu = true">
                                    <x-commenter::verticle-ellipsis :height="20" :width="20" />
                                </div>
                                <ul
                                    x-show="showEditMenu"
                                    @click.outside="showEditMenu=false"
                                    x-transition
                                    @class([
                                        "absolute bottom-4 end-[0.8rem] z-10 min-w-32 space-y-1 p-1",
                                        "rounded border bg-white dark:border-slate-900 dark:bg-slate-800 shadow-lg" => !Helpers::isFancyTheme(),
                                        "rounded-xl bg-white border border-slate-900/[0.08] shadow-[0_14px_32px_-6px_rgba(15,23,42,0.15)] dark:bg-[#181f30] dark:border-white/[0.1] dark:shadow-[0_14px_32px_-6px_rgba(0,0,0,0.75)]" => Helpers::isFancyTheme(),
                                    ])
                                >
                                    @if(Helpers::canPinMsg($model, $comment))
                                        <li
                                            click="showEditMenu=false"
                                            @action-cancelled="showEditMenu = false"
                                            @class([
                                                "hover:bg-[" . config('commenter.hover_color') . "]!" => !Helpers::isFancyTheme(),
                                                "dark:hover:bg-slate-900!" => !Helpers::isFancyTheme(),
                                                "hover:bg-slate-900/[0.05] dark:hover:bg-white/[0.06]" => Helpers::isFancyTheme(),
                                                "flex items-center gap-x-2 rounded"
                                            ])
                                        >
                                            <livewire:pin-message :commentable="$model" :msg="$comment" />
                                        </li>
                                    @endif

                                    @if ($model->canEditComment($comment))
                                        <li
                                            @click="showUpdateForm = !showUpdateForm; showEditMenu=false"
                                            @class([
                                                "hover:bg-[" . config('commenter.hover_color') . "]!" => !Helpers::isFancyTheme(),
                                                "dark:hover:bg-slate-900!" => !Helpers::isFancyTheme(),
                                                "hover:bg-slate-900/[0.05] dark:hover:bg-white/[0.06]" => Helpers::isFancyTheme(),
                                                "flex items-center gap-x-2 rounded p-2"
                                            ])
                                        >
                                            <x-commenter::pencil height="13" width="13"
                                                                 strokeColor="{{ Helpers::isFancyTheme() ? 'currentColor' : config('commenter.primary_color') }}" />

                                            <x-commenter::action class="text-xs hover:no-underline! sm:text-sm">
                                                {{ __('Edit') }}
                                            </x-commenter::action>
                                        </li>
                                    @endif

                                    @if ($model->canDeleteComment($comment))
                                        <li
                                            wire:click="delete({{ $comment }})"
                                            wire:confirm="{{ __('Are you sure you want to delete this comment?') }}"
                                            @click="showEditMenu=false"
                                            @class([
                                                "hover:bg-[" . config('commenter.hover_color') . "]!" => !Helpers::isFancyTheme(),
                                                "dark:hover:bg-slate-900!" => !Helpers::isFancyTheme(),
                                                "hover:bg-rose-500/[0.08] dark:hover:bg-rose-500/[0.12]" => Helpers::isFancyTheme(),
                                                "flex items-center gap-x-2 rounded p-2"
                                            ])
                                        >
                                            <x-commenter::trash height="13" width="13" strokeColor="red" />
                                            <x-commenter::action
                                                wire:loading.remove
                                                wire:target="delete({{$comment}})"
                                                class="!text-red-500 align-text-bottom text-xs hover:no-underline! sm:text-sm dark:!text-red-400"
                                            >
                                                {{ __('Delete') }}
                                            </x-commenter::action>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    @endif
                    </div>
                </div>

                @if(Helpers::isFancyTheme())
                    <button
                        type="button"
                        x-cloak
                        x-show="isCollapsed"
                        @click="isCollapsed = false; if (!showReplyList) { showReplyList = true; $dispatch('show-replies.' + @js($comment->getKey())); }"
                        class="mb-2 inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-indigo-600/10 px-2.5 py-1.5 text-[0.76rem] font-semibold text-indigo-600 transition-colors hover:bg-indigo-600/15 dark:bg-indigo-500/15 dark:text-indigo-400 dark:hover:bg-indigo-500/25"
                    >
                        <x-commenter::icons.chevron-down class="size-3.5 -rotate-90" />
                        <span x-text="@js(__('Expand thread')) + ' (' + replyCount + ' ' + (replyCount === 1 ? @js(__('reply')) : @js(__('replies'))) + ')'"></span>
                    </button>
                @endif

                <div
                    x-ref="text"
                    x-show="!isCollapsed"
                    @comment-updated.window="(e) => {
                    let key = @js($comment->getKey());
                    if(e.detail.commentId === key) {
                        $refs.text.innerHTML = e.detail.text;
                        let elm = 'comment' + key;
                         setTimeout(() => {
                             showUpdateForm = false;
                             if (@js($model->approvalRequired())) {
                                  $wire.$parent.total -= 1;
                                  $dispatch('unauthorized-comment-updated');
                             }
                         }, 2000);
                    }
                }"
                    @class([
                        "p-1" => !Helpers::isFancyTheme(),
                        "text-[0.925rem] leading-relaxed text-slate-700 dark:text-slate-300 break-words py-1.5 mb-1.5 [&_code]:font-mono [&_code]:text-[0.82em] [&_code]:bg-slate-900/[0.04] [&_code]:border [&_code]:border-slate-900/[0.08] [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:rounded-md dark:[&_code]:bg-white/[0.05] dark:[&_code]:border-white/[0.08] [&_code]:text-slate-900 dark:[&_code]:text-slate-100 [&_pre]:rounded-lg [&_pre]:overflow-x-auto [&_pre]:my-2 [&_pre]:p-3 [&_pre]:bg-slate-900/[0.04] dark:[&_pre]:bg-white/[0.05] [&_pre]:border [&_pre]:border-slate-900/[0.08] dark:[&_pre]:border-white/[0.08]" => Helpers::isFancyTheme(),
                    ])
                >
                    {!! $comment->text !!}
                </div>

                @if(!Helpers::isFancyTheme())
                    <div
                        class="flex bg-gray-200 my-4 justify-center items-center h-px max-w-[10%] mx-auto bg-linear-to-r from-transparent via-gray-100 to-transparent">
                    </div>
                @endif

                <!--Reaction manager -->
                <div x-show="!showUpdateForm && !isCollapsed" @class(['px-2' => Helpers::isGithubTheme()])>
                    <livewire:reaction-manager
                        :key="'reaction-manager-' . $comment->id"
                        :message="$comment"
                        :relatedModel="$model"
                        :$shouldEnableShareButton
                    />
                </div>

                {{-- Replies count--}}
                @if (config('commenter.reply.enabled'))
                    <div
                        @reply-created-{{ $comment->getKey() }}.window="
                            if($event.detail.messageId === {{ $comment->getKey() }}) {
                                if(!event.detail.approvalRequired) {
                                    replyCount += 1;
                                }
                            }
                        "
                        @reply-deleted-{{ $comment->getKey() }}.window="
                            if($event.detail.messageId === {{ $comment->getKey() }}) {
                                replyCount -= 1;
                            }
                        "
                        @unauthorized-reply-updated.window="(e) => {
                            let key = @js($comment->getKey());
                            if(e.detail.commentId === key) {
                                    replyCount -= 1;
                            }
                        }"
                        x-show="!isCollapsed"
                        class="mt-2 text-xs"
                    >
                        <div
                            x-show="replyCount > 0"
                            x-transition
                            @click="$dispatch('show-replies.' + @js($comment->getKey())); showReplyList = !showReplyList"
                            class="inline-block"
                        >
                            <x-commenter::link
                                type="popup"
                                @class([
                                    "mx-2 dark:text-white! inline-flex text-xs items-center transition dark:bg-slate-900! dark:hover:bg-slate-800! *:pe-1" => !Helpers::isFancyTheme(),
                                    "mx-0! px-2 py-1" => Helpers::isDefaultTheme() || Helpers::isModernTheme(),
                                    "hover:bg-["  . config('commenter.hover_color') . "]!" =>  Helpers::isModernTheme(),
                                    "rounded-[1000px]! hover:rounded-[1000px] gap-x-2" => Helpers::isModernTheme(),
                                    "inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-900/[0.04] border border-slate-900/[0.08] text-slate-600 hover:bg-slate-900/[0.07] hover:text-slate-900 dark:bg-white/[0.04] dark:border-white/[0.08] dark:text-slate-300 dark:hover:bg-white/[0.07] dark:hover:text-slate-50 text-xs font-semibold transition-colors" => Helpers::isFancyTheme(),
                                ])
                                @style([
                                    'background: ' . config('commenter.bg_primary_color') => Helpers::isModernTheme(),
                                ])
                            >
                                @if(!Helpers::isModernTheme())
                                    <span x-show="!showReplyList">
                                        <x-commenter::icons.chevron-down class="{{ Helpers::isFancyTheme() ? 'size-3.5' : '' }}" />
                                    </span>
                                    <span x-show="showReplyList">
                                        <x-commenter::icons.chevron-up class="{{ Helpers::isFancyTheme() ? 'size-3.5' : '' }}" />
                                    </span>
                                @endif

                                <span
                                    x-text="replyCount"
                                    @class([
                                        "inline-block text-center",
                                        "border text-xs py-1! px-2! rounded-full bg-white dark:bg-slate-800" => Helpers::isModernTheme(),
                                    ])
                                >

                                </span>
                                <span>{{ __('Replies') }}</span>

                                @if(Helpers::isModernTheme())
                                    <span x-show="!showReplyList">
                                        <x-commenter::icons.list-down />
                                    </span>
                                    <span x-show="showReplyList">
                                        <x-commenter::icons.list-up />
                                    </span>
                                @endif
                            </x-commenter::link>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Update Form -->
        @if ($model->canEditComment($comment))
            <div x-show="showUpdateForm && !isCollapsed" x-transition class="basis-full">
                <livewire:comments.update-form :key="'update-form-'. $comment->id" :$comment :$model />
            </div>
        @endif

        @if(!Helpers::isFancyTheme())
            <!-- Reply List -->
            <div
                x-show="showReplyList"
                x-transtion
                @class([
                    "mt-4",
                    "-ms-10" => !Helpers::isModernTheme(),
                    "ms-2 md:ms-8" => Helpers::isModernTheme()
                ])
            >
                <div
                    class="flex bg-gray-200 mb-6 justify-center items-center h-px max-w-full mx-auto bg-linear-to-r from-transparent via-gray-100 to-transparent">
                </div>

                <livewire:replies.list-view
                    :key="'reply-list-'. $comment->id"
                    :message="$comment"
                    :relatedModel="$model"
                    :total="$comment->replies_count"
                />
            </div>
        @endif
    </div>

    @if(Helpers::isFancyTheme())
        </div>

        <!-- Curved Nested Reply Tree -->
        <div x-cloak x-show="showReplyList && !isCollapsed" x-transition>
            <livewire:replies.list-view
                :key="'reply-list-'. $comment->id"
                :message="$comment"
                :relatedModel="$model"
                :total="$comment->replies_count"
            />
        </div>
    @endif
</div>
