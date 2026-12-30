@php use LakM\Commenter\Helpers; $canPin = Helpers::canPinMsg($relatedModel, $reply); @endphp
<div
    x-ref="reply{{ $reply->getKey() }}"
    x-data="{ replyCount: @js($replyCount), showReplyList: $wire.entangle('showReplyList'), isCollapsed: false }"
    x-effect="if (replyCount <= 0) isCollapsed = false"
    @class([
       $theme->get('reply.item.frame'),
       $theme->get('reply.item.frame.pinned') => $reply->is_pinned,
   ])
>
    <div @class([$theme->get('reply.item.thread.legacy'), $theme->get('reply.item.thread.root')])>
        <div @class([$theme->get('reply.item.avatar.column'), $theme->get('reply.item.avatar.column.legacy')])>
            <a href="{{ $profileUrl ?? $reply->ownerPhotoUrl($authMode) }}" target="_blank" @class(['block' => $theme->has('reply.item.avatar.column')])>
                <img
                    @class($theme->get('reply.item.avatar.image'))
                    src="{{ $reply->ownerPhotoUrl($authMode) }}"
                    alt="{{ $reply->ownerName($authMode) }}"
                />
            </a>
            @if($theme->has('reply.item.avatar.thread.line'))
                <div
                    x-cloak
                    x-show="showReplyList && !isCollapsed && replyCount > 0"
                    @class($theme->get('reply.item.avatar.thread.line'))
                ></div>
            @endif
        </div>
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
                @class($theme->get('reply.item.body.frame'))
            >
                <div @class($theme->get('reply.item.header'))>
                    <div @class($theme->get('reply.item.header.left'))>
                        <div @class($theme->get('reply.item.header.avatar'))>
                            <a href="{{ $profileUrl ?? $reply->ownerPhotoUrl($authMode) }}" target="_blank">
                                <img
                                    @class($theme->get('reply.item.header.avatar.image'))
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

                            <span @class($theme->get('reply.item.meta.separator'))></span>

                            @if (config('commenter.date_format') === 'diff')
                                <span
                                    @class($theme->get('reply.item.meta.time'))
                                    :title="moment(@js($reply->created_at)).format('YYYY/M/D H:mm')"
                                >
                                    {{ $reply->created_at->diffForHumans() }}
                                </span>
                            @else
                                <span
                                    x-text="moment(@js($reply->created_at)).format('YYYY/M/D H:mm')"
                                    @class($theme->get('reply.item.meta.time'))
                                ></span>
                            @endif

                            @if($theme->has('reply.item.pinned.badge') && $reply->is_pinned)
                                <span @class($theme->get('reply.item.pinned.badge')) title="{{__('Pinned')}}">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M16 3H8a1 1 0 0 0-1 1v3.586l-2.707 2.707A1 1 0 0 0 5 12h6v8l1 2 1-2v-8h6a1 1 0 0 0 .707-1.707L17 7.586V4a1 1 0 0 0-1-1z"/></svg>
                                    {{ __('Pinned') }}
                                </span>
                            @endif

                            @if ($reply->isEdited())
                                <span @class($theme->get('reply.item.meta.edited.separator'))></span>
                                <span @class($theme->get('reply.item.meta.edited'))>{{ __('Edited') }}</span>
                            @endif
                        </div>
                    </div>

                    @if ($theme->has('reply.item.collapse.button') || $canManipulate || $canPin)
                        <div @class($theme->get('reply.item.actions'))>
                            @if($theme->has('reply.item.collapse.button'))
                                <button
                                    type="button"
                                    x-cloak
                                    x-show="replyCount > 0"
                                    @click="isCollapsed = !isCollapsed"
                                    @class($theme->get('reply.item.collapse.button'))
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

                            @if ($canManipulate || $canPin)
                                <div class="relative flex items-center justify-center gap-x-2">
                                    @if($reply->is_pinned && $theme->has('reply.item.pinned.corner'))
                                        <span
                                            @class($theme->get('reply.item.pinned.corner'))
                                            title="{{__('Pinned')}}"
                                        >
                                            <x-commenter::icons.pinned
                                                height="40"
                                                width="40"
                                                fill="var(--commenter-primary)"
                                            />
                                        </span>
                                    @endif

                                    @if ($canManipulate)
                                        <div title="{{__('My Reply')}}">
                                            <x-commenter::user-check height="14" width="14" />
                                        </div>
                                    @endif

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
                                            @class($theme->get('reply.item.menu'))
                                        >
                                            @if($canPin)
                                                <li
                                                    click="showEditMenu=false"
                                                    @action-cancelled="showEditMenu = false"
                                                    @class($theme->get('reply.item.menu.pin'))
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
                                                    @class($theme->get('reply.item.menu.action'))
                                                >
                                                    <x-commenter::pencil height="13" width="13"
                                                                         strokeColor="{{ $theme->get('pencil.stroke') }}" />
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
                                                    @class($theme->get('reply.item.menu.delete'))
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

                @if($theme->has('reply.item.collapse.expand.button'))
                    <button
                        type="button"
                        x-cloak
                        x-show="isCollapsed"
                        @click="isCollapsed = false; if (!showReplyList) { $dispatch('show-replies.' + @js($reply->getKey())); $wire.loadReplies(); }"
                        @class($theme->get('reply.item.collapse.expand.button'))
                    >
                        <x-commenter::icons.chevron-down class="size-3.5 -rotate-90" />
                        <span x-text="@js(__('Expand thread')) + ' (' + replyCount + ' ' + (replyCount === 1 ? @js(__('reply')) : @js(__('replies'))) + ')'"></span>
                    </button>
                @endif

                <div
                    x-ref="text"
                    x-highlight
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
                    @class($theme->get('reply.item.text'))
                >
                    {!! $reply->text !!}
                </div>

                @if($theme->has('reply.item.replyList.divider'))
                    <div @class($theme->get('reply.item.replyList.divider'))>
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
                            @class($theme->get('item.replies.link'))
                        >
                            @if($theme->has('item.replies.chevrons'))
                                <span x-show="!showReplyList" @class($theme->get('item.replies.chevrons'))>
                                    <x-commenter::icons.chevron-down @class($theme->get('item.replies.chevron')) />
                                </span>
                                <span x-show="showReplyList" @class($theme->get('item.replies.chevrons'))>
                                    <x-commenter::icons.chevron-up @class($theme->get('item.replies.chevron')) />
                                </span>
                            @endif

                            <span
                                x-text="replyCount"
                                @class($theme->get('item.replies.count'))
                             >
                             </span>
                            <span>{{ __('Replies') }}</span>

                            @if($theme->has('item.replies.list.icons'))
                                <span x-show="!showReplyList" @class($theme->get('item.replies.list.icons'))>
                                    <x-commenter::icons.list-down />
                                </span>
                                <span x-show="showReplyList" @class($theme->get('item.replies.list.icons'))>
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
            @class($theme->get('reply.item.replyList.wrapper'))
        >
            @if($theme->has('reply.item.replyList.divider'))
                <div @class($theme->get('reply.item.replyList.divider'))>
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
