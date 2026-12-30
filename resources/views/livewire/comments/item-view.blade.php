@php use LakM\Commenter\Helpers; $canPin = Helpers::canPinMsg($model, $comment); @endphp
<div
    x-ref="comment{{ $comment->getKey() }}"
    x-data="{ showReplyList: @js($showReplyList), replyCount: @js($comment->replies_count), isCollapsed: false }"
    x-effect="if (replyCount <= 0) isCollapsed = false"
    @class([
        $theme->get('item.frame'),
        $theme->get('item.frame.pinned') => $comment->is_pinned,
    ])
>
    @if($theme->has('item.thread.root'))
        <div @class($theme->get('item.thread.root'))>
    @endif

    <div @class([$theme->get('item.avatar.column'), $theme->get('item.avatar.column.legacy')])>
        <a href="{{ $profileUrl ?? $comment->ownerPhotoUrl($authMode) }}" target="_blank" @class(['block' => $theme->has('item.avatar.column')])>
            <img
                @class($theme->get('item.avatar.image'))
                src="{{ $comment->ownerPhotoUrl() }}"
                alt="{{ $comment->ownerName($authMode) }}"
            />
        </a>
        @if($theme->has('item.avatar.thread.line'))
            <div
                x-cloak
                x-show="showReplyList && !isCollapsed && replyCount > 0"
                @class($theme->get('item.avatar.thread.line'))
            ></div>
        @endif
    </div>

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
            @class($theme->get('item.body.frame'))
        >
            <div @class($theme->get('item.score.column'))>
                <div
                    class="h-full flex flex-col items-center justify-center dark:text-black"
                >
                    <div class="w-[2px] h-[30%] bg-(--commenter-bg-primary)">
                    </div>
                    @if(isset($comment->score))
                        <div class="p-[6px_12px] rounded-full bg-gray-200 text-sm">
                            {{$comment->score}}
                        </div>
                    @endif
                    <div class="w-[2px] h-[30%] bg-(--commenter-bg-primary)">
                    </div>
                </div>
            </div>

            <div @class($theme->get('item.body.inner'))>
                <div @class($theme->get('item.header'))>
                    <div @class($theme->get('item.header.left'))>
                        <div @class($theme->get('item.header.avatar'))>
                            <a href="{{ $profileUrl ?? $comment->ownerPhotoUrl($authMode) }}" target="_blank">
                                <img
                                    @class($theme->get('item.header.avatar.image'))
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

                            <span @class($theme->get('item.meta.separator'))></span>

                            @if (config('commenter.date_format') === 'diff')
                                <span
                                    @class($theme->get('item.meta.time'))
                                    :title="moment(@js($comment->created_at)).format('YYYY/M/D H:mm')"
                                >
                                    {{ $comment->created_at->diffForHumans() }}
                                </span>
                            @else
                                <span
                                    x-text="moment(@js($comment->created_at)).format('YYYY/M/D H:mm')"
                                    @class($theme->get('item.meta.time'))
                                ></span>
                            @endif

                            @if($theme->has('item.pinned.badge') && $comment->is_pinned)
                                <span @class($theme->get('item.pinned.badge')) title="{{__('Pinned')}}">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M16 3H8a1 1 0 0 0-1 1v3.586l-2.707 2.707A1 1 0 0 0 5 12h6v8l1 2 1-2v-8h6a1 1 0 0 0 .707-1.707L17 7.586V4a1 1 0 0 0-1-1z"/></svg>
                                    {{ __('Pinned') }}
                                </span>
                            @endif

                            @if ($comment->isEdited())
                                <span @class($theme->get('item.meta.edited.separator'))></span>
                                <span @class($theme->get('item.meta.edited'))>{{ __('Edited') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="relative flex items-center justify-center gap-x-2">
                        @if($theme->has('item.collapse.button'))
                            <button
                                type="button"
                                x-cloak
                                x-show="replyCount > 0"
                                @click="isCollapsed = !isCollapsed"
                                @class($theme->get('item.collapse.button'))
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

                        @if($theme->has('item.score.badge') && isset($comment->score))
                            <span
                                title="{{ __('Score') }}"
                                @class([
                                    $theme->get('item.score.badge'),
                                    $theme->get('item.score.badge.positive') => $comment->score > 0,
                                    $theme->get('item.score.badge.negative') => $comment->score < 0,
                                    $theme->get('item.score.badge.neutral') => $comment->score == 0,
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

                    @if ($canManipulate || $canPin)
                        <div class="relative flex items-center justify-center gap-x-2">
                            @if($comment->is_pinned && $theme->has('item.pinned.corner'))
                                <span @class($theme->get('item.pinned.corner'))
                                      title="{{__('Pinned')}}">
                                    <x-commenter::icons.pinned
                                        height="40"
                                        width="40"
                                        fill="var(--commenter-primary)"
                                    />
                                </span>
                            @endif

                            @if ($canManipulate)
                                <div title="{{ __('My Comment') }}">
                                    <x-commenter::user-check height="14" width="14" />
                                </div>
                            @endif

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
                                    @class($theme->get('item.menu'))
                                >
                                    @if($canPin)
                                        <li
                                            click="showEditMenu=false"
                                            @action-cancelled="showEditMenu = false"
                                            @class($theme->get('item.menu.pin'))
                                        >
                                            <livewire:pin-message :commentable="$model" :msg="$comment" />
                                        </li>
                                    @endif

                                    @if ($model->canEditComment($comment))
                                        <li
                                            @click="showUpdateForm = !showUpdateForm; showEditMenu=false"
                                            @class($theme->get('item.menu.action'))
                                        >
                                            <x-commenter::pencil height="13" width="13"
                                                                 strokeColor="{{ $theme->get('pencil.stroke') }}" />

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
                                            @class($theme->get('item.menu.delete'))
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

                @if($theme->has('item.collapse.expand.button'))
                    <button
                        type="button"
                        x-cloak
                        x-show="isCollapsed"
                        @click="isCollapsed = false; if (!showReplyList) { showReplyList = true; $dispatch('show-replies.' + @js($comment->getKey())); }"
                        @class($theme->get('item.collapse.expand.button'))
                    >
                        <x-commenter::icons.chevron-down class="size-3.5 -rotate-90" />
                        <span x-text="@js(__('Expand thread')) + ' (' + replyCount + ' ' + (replyCount === 1 ? @js(__('reply')) : @js(__('replies'))) + ')'"></span>
                    </button>
                @endif

                <div
                    x-ref="text"
                    x-highlight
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
                    @class($theme->get('item.text'))
                >
                    {!! $comment->text !!}
                </div>

                @if($theme->has('item.divider'))
                    <div @class($theme->get('item.divider'))>
                    </div>
                @endif

                <!--Reaction manager -->
                <div x-show="!showUpdateForm && !isCollapsed" @class($theme->get('item.reactions.wrapper'))>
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

        <!-- Update Form -->
        @if ($model->canEditComment($comment))
            <div x-show="showUpdateForm && !isCollapsed" x-transition class="basis-full">
                <livewire:comments.update-form :key="'update-form-'. $comment->id" :$comment :$model />
            </div>
        @endif

        @if($theme->has('item.replyList.wrapper'))
            <!-- Reply List -->
            <div
                x-show="showReplyList"
                x-transtion
                @class($theme->get('item.replyList.wrapper'))
            >
                @if($theme->has('item.replyList.divider'))
                    <div @class($theme->get('item.replyList.divider'))>
                    </div>
                @endif

                <livewire:replies.list-view
                    :key="'reply-list-'. $comment->id"
                    :message="$comment"
                    :relatedModel="$model"
                    :total="$comment->replies_count"
                />
            </div>
        @endif
    </div>

    @if($theme->has('item.thread.root'))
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
