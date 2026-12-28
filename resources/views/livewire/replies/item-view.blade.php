@php use LakM\Commenter\Helpers; @endphp
<div
    x-ref="reply{{ $reply->getKey() }}"
    x-data="{ replyCount: @js($replyCount), showReplyList: $wire.entangle('showReplyList'), isCollapsed: false }"
    x-effect="if (replyCount <= 0) isCollapsed = false"
    @class([
       "flex flex-col gap-x-2 sm:gap-x-4 dark:text-white!" => !Helpers::isFancyTheme(),
       "border rounded-lg p-4" => Helpers::isModernTheme(),
       "flex flex-col transition-all duration-200" => Helpers::isFancyTheme(),
       "rounded-2xl p-1 bg-linear-to-br from-indigo-500/[0.08] to-purple-500/[0.04] border border-indigo-500/25 dark:from-indigo-500/[0.12] dark:to-purple-500/[0.05] dark:border-indigo-400/30" => Helpers::isFancyTheme() && $reply->is_pinned,
   ])
    @if(!Helpers::isFancyTheme())
        @style([
            'color: ' . config('commenter.secondary_color')
        ])
    @endif
>
    <div
        @class([
            "flex flex-col gap-x-2 sm:gap-x-4" => !Helpers::isFancyTheme(),
            "flex flex-row!" => !Helpers::isModernTheme() && !Helpers::isFancyTheme(),
            "group/reply flex items-stretch gap-3 rounded-[14px] p-2 sm:p-2.5 hover:bg-slate-900/[0.025] dark:hover:bg-white/[0.03] transition-colors duration-200" => Helpers::isFancyTheme(),
        ])
    >
        @if(Helpers::isFancyTheme())
            <div class="relative flex flex-col items-center shrink-0 w-8">
                <a href="{{ $profileUrl ?? $reply->ownerPhotoUrl($authMode) }}" target="_blank" class="block">
                    <img
                        class="rounded-full h-8 w-8 object-cover border-2 border-white dark:border-[#181f30] shadow-[0_3px_10px_rgba(0,0,0,0.18)]"
                        src="{{ $reply->ownerPhotoUrl($authMode) }}"
                        alt="{{ $reply->ownerName($authMode) }}"
                    />
                </a>
                <div
                    x-cloak
                    x-show="showReplyList && !isCollapsed && replyCount > 0"
                    class="w-0.5 flex-1 mt-1.5 -mb-2.5 rounded-full bg-slate-900/[0.12] dark:bg-slate-400/[0.18]"
                ></div>
            </div>
        @else
            <div
                @class([
                        "basis-14",
                        'hidden' => Helpers::isModernTheme()
                ])
            >
                <a href="{{ $profileUrl ?? $reply->ownerPhotoUrl($authMode) }}" target="_blank">
                    <img
                        class="h-10 w-10 sm:h-12 sm:w-12 rounded-full border border-gray-200"
                        src="{{ $reply->ownerPhotoUrl($authMode) }}"
                        alt="{{ $reply->ownerName($authMode) }}"
                    />
                </a>
            </div>
        @endif
        <div
            x-data="{ showUpdateForm: false }"
            @reply-update-discarded.window="(e) => {
                 if(e.detail.replyId === @js($reply->getKey())) {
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
                ])
            >
                <div
                    @class([
                        "flex items-start justify-between gap-x-4 p-1 sm:flex-row sm:items-center sm:justify-between",
                        "mb-2 border-b border-gray-200 bg-gray-100 dark:bg-slate-800 dark:border-slate-900" => Helpers::isGithubTheme(),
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
                            <a href="{{ $profileUrl ?? $reply->ownerPhotoUrl($authMode) }}" target="_blank">
                                <img
                                    class="h-8 w-8 sm:h-10 sm:w-10 rounded-full border border-gray-200"
                                    src="{{ $reply->ownerPhotoUrl() }}"
                                    alt="{{ $reply->ownerName($authMode) }}"
                                />
                            </a>
                        </div>

                        <div>
                            <span class="text-sm font-semibold sm:hidden me-px">
                                {{ Str::limit($reply->ownerName($authMode), 10) }}
                            </span>

                            <span
                                class="hidden text-sm font-semibold sm:inline me-px"
                            >
                                {{ Str::limit($reply->ownerName($authMode), 25) }}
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
                                    :title="moment(@js($reply->created_at)).format('YYYY/M/D H:mm')"
                                >
                                    {{ $reply->created_at->diffForHumans() }}
                                </span>
                            @else
                                <span
                                    x-text="moment(@js($reply->created_at)).format('YYYY/M/D H:mm')"
                                    @class([
                                        "text-xs" => !Helpers::isFancyTheme(),
                                        "font-mono text-[0.72rem] text-slate-500 dark:text-slate-400 ms-1" => Helpers::isFancyTheme(),
                                    ])
                                ></span>
                            @endif

                            @if(Helpers::isFancyTheme() && $reply->is_pinned)
                                <span class="inline-flex items-center gap-1 text-[0.68rem] font-semibold text-indigo-600 bg-indigo-600/10 dark:text-indigo-400 dark:bg-indigo-500/15 px-2 py-0.5 rounded-full ms-1.5" title="{{__('Pinned')}}">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M16 3H8a1 1 0 0 0-1 1v3.586l-2.707 2.707A1 1 0 0 0 5 12h6v8l1 2 1-2v-8h6a1 1 0 0 0 .707-1.707L17 7.586V4a1 1 0 0 0-1-1z"/></svg>
                                    {{ __('Pinned') }}
                                </span>
                            @endif

                            @if ($reply->isEdited())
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


                    @if (Helpers::isFancyTheme() || $canManipulate)
                        <div @class([
                            'contents' => !Helpers::isFancyTheme(),
                            'flex items-center gap-2' => Helpers::isFancyTheme(),
                        ])>
                            @if(Helpers::isFancyTheme())
                                <button
                                    type="button"
                                    x-cloak
                                    x-show="replyCount > 0"
                                    @click="isCollapsed = !isCollapsed"
                                    class="inline-flex cursor-pointer items-center gap-1 rounded-lg px-2 py-1 text-[0.72rem] font-semibold text-slate-500 transition-all duration-150 hover:bg-slate-900/[0.05] hover:text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500/40 dark:text-slate-400 dark:hover:bg-white/[0.06] dark:hover:text-slate-50 md:opacity-0 md:group-hover/reply:opacity-100 md:focus-visible:opacity-100"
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

                            @if ($canManipulate)
                        <div class="relative flex items-center justify-center gap-x-2">
                            @if($reply->is_pinned && !Helpers::isFancyTheme())
                                <span
                                    class="absolute top-[-45px] right-[-35px] font-bold text-sm"
                                    title="{{__('Pinned')}}"
                                >
                                    <x-commenter::icons.pinned
                                        height="40"
                                        width="40"
                                        fill="{{config('commenter.primary_color')}}"
                                    />
                                </span>
                            @endif

                            <div title="{{__('My Reply')}}">
                                <x-commenter::user-check height="14" width="14" />
                            </div>

                            <x-commenter::spin wire:loading wire:target="delete({{$reply}})" class="text-blue-500!" />

                            <div
                                x-data="{ showEditMenu: false }"
                                wire:loading.remove
                                wire:target="delete({{ $reply }})"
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
                                        "rounded border border-[gray-100] bg-white dark:border-slate-900 dark:bg-slate-800 shadow-lg" => !Helpers::isFancyTheme(),
                                        "rounded-xl bg-white border border-slate-900/[0.08] shadow-[0_14px_32px_-6px_rgba(15,23,42,0.15)] dark:bg-[#181f30] dark:border-white/[0.1] dark:shadow-[0_14px_32px_-6px_rgba(0,0,0,0.75)]" => Helpers::isFancyTheme(),
                                    ])
                                >
                                    @if(Helpers::canPinMsg($relatedModel, $reply))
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
                                            <livewire:pin-message :commentable="$relatedModel" :msg="$reply" />
                                        </li>
                                    @endif

                                    @if ($this->canUpdateReply($reply))
                                        <li
                                            @click="
                                                 showUpdateForm = !showUpdateForm;
                                                 showEditMenu=false
                                                 $dispatch('show-reply-update-form-@js($reply->getKey())', {show: showUpdateForm})
                                                 "
                                            @class([
                                                "hover:bg-gray-200! dark:hover:bg-slate-900!" => !Helpers::isFancyTheme(),
                                                "hover:bg-slate-900/[0.05] dark:hover:bg-white/[0.06]" => Helpers::isFancyTheme(),
                                                "flex items-center gap-x-2 rounded p-2"
                                            ])
                                        >
                                            <x-commenter::pencil height="13" width="13"
                                                                 strokeColor="{{ Helpers::isFancyTheme() ? 'currentColor' : config('commenter.primary_color') }}" />
                                            <x-commenter::action class="text-sm hover:no-underline! sm:text-sm">
                                                {{ __('Edit') }}
                                            </x-commenter::action>
                                        </li>
                                    @endif

                                    @if ($this->canDeleteReply($reply))
                                        <li
                                            wire:click="delete({{ $reply }})"
                                            wire:confirm="{{ __('Are you sure you want to delete this reply?') }}"
                                            @click="showEditMenu=false"
                                            @class([
                                                "hover:bg-gray-200! dark:hover:bg-slate-900!" => !Helpers::isFancyTheme(),
                                                "hover:bg-rose-500/[0.08] dark:hover:bg-rose-500/[0.12]" => Helpers::isFancyTheme(),
                                                "flex items-center gap-x-2 rounded p-2"
                                            ])
                                        >
                                            <x-commenter::trash height="13" width="13" strokeColor="red" />
                                            <x-commenter::action
                                                wire:loading.remove
                                                wire:target="delete({{$reply}})"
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
                    @endif
                </div>

                @if(Helpers::isFancyTheme())
                    <button
                        type="button"
                        x-cloak
                        x-show="isCollapsed"
                        @click="isCollapsed = false; if (!showReplyList) { $dispatch('show-replies.' + @js($reply->getKey())); $wire.loadReplies(); }"
                        class="mb-2 inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-indigo-600/10 px-2.5 py-1.5 text-[0.76rem] font-semibold text-indigo-600 transition-colors hover:bg-indigo-600/15 dark:bg-indigo-500/15 dark:text-indigo-400 dark:hover:bg-indigo-500/25"
                    >
                        <x-commenter::icons.chevron-down class="size-3.5 -rotate-90" />
                        <span x-text="@js(__('Expand thread')) + ' (' + replyCount + ' ' + (replyCount === 1 ? @js(__('reply')) : @js(__('replies'))) + ')'"></span>
                    </button>
                @endif

                <div
                    x-ref="text"
                    x-show="!isCollapsed"
                    @reply-updated.window="(e) => {
                    let key = @js($reply->getKey());
                    if(e.detail.replyId === key) {
                            let elm = 'reply'+ key;
                             setTimeout(() => {
                                 if(e.detail.approvalRequired) {
                                   $refs[elm].classList.add('hidden')
                                   $dispatch('unauthorized-reply-updated', {'messageId': @js($message->getKey()) })
                                 }
                                 showUpdateForm = false;
                             }, 2000);

                            $refs.text.innerHTML = e.detail.text;
                        }
                    }"
                    @class([
                        "p-1" => !Helpers::isFancyTheme(),
                        "text-[0.925rem] leading-relaxed text-slate-700 dark:text-slate-300 break-words py-1 mb-1.5 [&_code]:font-mono [&_code]:text-[0.82em] [&_code]:bg-slate-900/[0.04] [&_code]:border [&_code]:border-slate-900/[0.08] [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:rounded-md dark:[&_code]:bg-white/[0.05] dark:[&_code]:border-white/[0.08] [&_code]:text-slate-900 dark:[&_code]:text-slate-100 [&_pre]:rounded-lg [&_pre]:overflow-x-auto [&_pre]:my-2 [&_pre]:p-3 [&_pre]:bg-slate-900/[0.04] dark:[&_pre]:bg-white/[0.05] [&_pre]:border [&_pre]:border-slate-900/[0.08] dark:[&_pre]:border-white/[0.08]" => Helpers::isFancyTheme(),
                    ])
                >
                    {!! $reply->text !!}
                </div>

                @if(!Helpers::isFancyTheme())
                    <div
                        class="flex bg-gray-200 my-4 justify-center items-center h-px max-w-[10%] mx-auto bg-linear-to-r from-transparent via-gray-100 to-transparent">
                    </div>
                @endif

                <!--Reaction manager -->
                <div x-show="!showUpdateForm && !isCollapsed" class="mt-2">
                    <livewire:reaction-manager
                        :key="'reply-reaction-manager' . $reply->getKey()"
                        :message="$reply"
                        :$guestMode
                        :$relatedModel
                        :$shouldEnableShareButton
                    />
                </div>
            </div>

            <div x-show="showUpdateForm && !isCollapsed" x-transition class="basis-full">
                @if ($this->canUpdateReply($reply))
                    <livewire:replies.update-form
                        :key="'reply-update-form' . $reply->getKey()"
                        :$reply
                        :guestModeEnabled="$guestMode"
                    />
                @endif
            </div>

            {{-- Replies count--}}
            @if (config('commenter.reply.enabled'))
                <div
                    x-show="!isCollapsed"
                    @reply-created-{{ $reply->getKey() }}.window="
                    if($event.detail.messageId === {{ $reply->getKey() }}) {
                        if(!event.detail.approvalRequired) {
                            replyCount += 1;
                        }
                    }
                "
                    @reply-deleted-{{ $reply->getKey() }}.window="
                    if($event.detail.messageId === {{ $reply->getKey() }}) {
                        replyCount -= 1;
                    }
                "
                    @unauthorized-reply-updated.window="(e) => {
                    let key = @js($reply->getKey());
                    if(e.detail.messageId === key) {
                            replyCount -= 1;
                    }
                }"
                    class="mt-2 text-xs"
                >
                    <div
                        x-show="replyCount > 0"
                        x-transition
                        @click="isCollapsed = false; $dispatch('show-replies.' + @js($reply->getKey()));"
                        wire:click="loadReplies"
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


    @if($showReplyList)
        <div
            x-cloak
            x-show="!isCollapsed"
            @class([
                "ml-6" => !Helpers::isFancyTheme(),
                "ml-2!" => Helpers::isModernTheme(),
        ])
        >
            @if(!Helpers::isFancyTheme())
                <div
                    class="flex bg-gray-200 mb-6 mt-4 justify-center items-center h-px max-w-full mx-auto bg-linear-to-r from-transparent via-gray-100 to-transparent">
                </div>
            @endif
            <livewire:replies.list-view
                :key="'nested-reply-list-'. $reply->id"
                :message="$reply"
                :$relatedModel
                :total="$replyCount"
                :show="true"
                :nested="true"
            />
        </div>
    @endif
</div>
