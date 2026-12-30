@php
    use Illuminate\Support\Number;
    use LakM\Commenter\Helpers;
@endphp

<div x-data="{ showReplyForm: false, showShareMenu: false }">
    <div @class($theme->has('reactions.bar') ? $theme->get('reactions.bar') : 'commenter-scrollbar flex w-full overflow-x-auto sm:overflow-visible justify-between gap-x-4 dark:text-white!')>
        <div @class($theme->get('reactions.group.left'))>
            @foreach ($lReactions as $key => $value)
                @if ($key === "like")
                    <div
                        x-data="{
                            isLiked: $wire.reactions['like']['reacted'],
                            showUsers: false,
                        }"
                        @mouseleave="showUsers=false"
                        @message-disliked.window="(e) => {
                            if(e.detail.id === @js($message->getKey())) {
                                    isLiked = false;
                            }
                        }"
                        @click="
                            if ($wire.loginRequired) {
                                $wire.redirectToLogin('window.location.ref')
                                return;
                            }

                            if (!$wire.secureGuestModeAllowed) {
                                window.location.hash = ''
                                window.location.hash = 'verify-email-button';
                                return;
                            }

                            if(isLiked === true) {
                                $dispatch('message-liked', {id: @js($message->getKey())});
                            }
                        "
                        data-reaction="{{ $key }}"
                        @class([
                            'relative',
                            $theme->get('reactions.reaction'),
                            'is-zero' => Helpers::isFancyTheme() && $reactions[$key]['count'] <= 0,
                        ])
                        @if($theme->has('reactions.active'))
                            :class="isLiked ? @js($theme->get('reactions.active')) : ''"
                        @endif
                    >
                        <div
                            @click="if($wire.loginRequired || !$wire.secureGuestModeAllowed){return}; isLiked = !isLiked; showUsers=false"
                            wire:click="handle('{{ $key }}')"
                            @if ($authMode)
                                @mouseover="
                                    if(!$wire.loginRequired && $wire.reactions['{{ $key }}']['count'] > 0 && !showUsers) {
                                            showUsers = true;
                                            $wire.lastReactedUser('{{ $key }}')
                                        }
                                    "
                            @endif
                            @class([
                                'flex cursor-pointer items-center',
                                'min-w-[2.2rem] justify-between' => ! Helpers::isFancyTheme(),
                                'gap-1.5' => Helpers::isFancyTheme(),
                            ])
                            title="like"
                        >
                            <div x-show="!isLiked">
                                <x-commenter::show-reaction-icon :type="$key" :isFilled="false"/>
                            </div>
                            <div x-show="isLiked">
                                <x-commenter::show-reaction-icon :type="$key" :isFilled="true"/>
                            </div>
                            <div @class(['ps-1 sm:ps-2' => ! Helpers::isFancyTheme()])>
                                <span @class($theme->get('reactions.count'))>{{ Number::abbreviate($reactions["like"]["count"]) }}</span>
                            </div>
                        </div>

                        <x-commenter::show-reacted-users
                            @mouseleave="showUsers=false"
                            :$lastReactedUserName
                            :$reactions
                            :$key
                            :$message
                            :$authMode
                        />
                    </div>
                @elseif ($key === "dislike")
                    <div
                        x-data="{
                            isDisliked: $wire.reactions['dislike']['reacted'],
                            showUsers: false,
                        }"
                        @mouseleave="showUsers=false"
                        @message-liked.window="(e) => {
                            if(e.detail.id === @js($message->getKey())) {
                                    isDisliked = false;
                            }
                        }"
                        @click="
                             if ($wire.loginRequired) {
                                $wire.redirectToLogin('window.location.ref')
                                return;
                            }

                             if (!$wire.secureGuestModeAllowed) {
                                window.location.hash = ''
                                window.location.hash = 'verify-email-button';
                                return;
                            }

                            if(isDisliked === true) {
                                $dispatch('message-disliked', {id: @js($message->getKey())});
                            }
                        "
                        data-reaction="{{ $key }}"
                        @class([
                            'relative',
                            $theme->get('reactions.reaction'),
                            'is-zero' => Helpers::isFancyTheme() && $reactions[$key]['count'] <= 0,
                        ])
                        @if($theme->has('reactions.active'))
                            :class="isDisliked ? @js($theme->get('reactions.active')) : ''"
                        @endif
                    >
                        <div
                            @click="if($wire.loginRequired || !$wire.secureGuestModeAllowed){return}; isDisliked = !isDisliked; showUsers=false"
                            wire:click="handle('{{ $key }}')"
                            @if ($authMode)
                                @mouseover="
                                    if(!$wire.loginRequired && $wire.reactions['{{ $key }}']['count'] > 0 && !showUsers) {
                                         showUsers = true;
                                         $wire.lastReactedUser('{{ $key }}')
                                     }
                                     "
                            @endif
                            @class([
                                'flex cursor-pointer items-center',
                                'min-w-[2.2rem] justify-between' => ! Helpers::isFancyTheme(),
                                'gap-1.5' => Helpers::isFancyTheme(),
                            ])
                            title="dislike"
                        >
                            <div x-show="!isDisliked">
                                <x-commenter::show-reaction-icon :type="$key" :isFilled="false"/>
                            </div>
                            <div x-show="isDisliked">
                                <x-commenter::show-reaction-icon :type="$key" :isFilled="true"/>
                            </div>

                            <div @class(['ps-1 sm:ps-2' => ! Helpers::isFancyTheme()])>
                                <span @class($theme->get('reactions.count'))>{{ Number::abbreviate($reactions["dislike"]["count"]) }}</span>
                            </div>
                        </div>
                        <x-commenter::show-reacted-users
                            @mouseleave="showUsers=false"
                            :$lastReactedUserName
                            :$reactions
                            :$key
                            :$message
                            :$authMode
                        />
                    </div>
                @else
                    <x-commenter::show-reaction
                        :$message
                        :$lastReactedUserName
                        :$reactions
                        :$key
                        :$authMode
                        :$loginRequired
                        :$secureGuestModeAllowed
                    />
                @endif
            @endforeach

            @if ($theme->has('reactions.divider') && ($enableReply || $shouldEnableShareButton))
                <span aria-hidden="true" @class($theme->get('reactions.divider'))></span>
            @endif

            @if ($theme->has('reactions.actions'))
                <div @class($theme->get('reactions.actions'))>
            @endif

            @if ($enableReply)
                <div
                    @click="
                    if ($wire.loginRequired) {
                        $wire.redirectToLogin('window.location.ref')
                        return;
                    }

                    if (!$wire.secureGuestModeAllowed) {
                        window.location.hash = ''
                        window.location.hash = 'verify-email-button';
                        return;
                    }

                     $dispatch('show-create-reply-form-' + @js($message->getKey()));
                     showReplyForm = !showReplyForm;
                    "
                    @reply-discarded.window="
                        if ($event.detail.messageId === @js($message->getKey())) {
                            showReplyForm = false;
                        }
                     "
                    @reply-created-{{$message->getKey()}}.window="
                        if ($event.detail.messageId === @js($message->getKey())) {
                            setTimeout(() => {showReplyForm = !showReplyForm}, 2000)
                        }
                     "
                    @class($theme->get('reactions.reply.button'))
                >
                    <x-commenter::link
                        @class($theme->get('reactions.reply.link'))
                        type="popup"
                    >
                        @if($theme->has('reactions.reply.icon'))
                            <x-commenter::icons.reply/>
                        @endif
                        <span>{{__('Reply')}}</span>
                    </x-commenter::link>
                </div>
            @endif

            @if($shouldEnableShareButton)
                <div
                    class="relative"
                    x-data="copyToClipboard"
                    @click.outside="showShareMenu = false"
                >
                    <div
                        @click="showShareMenu = !showShareMenu"
                        @class($theme->get('reactions.share.button'))
                    >
                        <div>
                            <x-commenter::link
                                @class($theme->get('reactions.share.link'))
                                type="popup"
                            >
                                @if($theme->has('reactions.share.icon'))
                                    <x-commenter::icons.share/>
                                @endif
                                <span>{{__('Share')}}</span>
                            </x-commenter::link>
                        </div>
                    </div>

                    <div
                        x-cloak
                        x-show="showShareMenu"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                        role="menu"
                        aria-orientation="vertical"
                        class="absolute bottom-full start-0 z-[200] mb-2 origin-bottom-left"
                    >
                        <div class="relative min-w-[10.5rem] rounded-xl border border-slate-900/[0.08] bg-white p-1 shadow-[0_12px_28px_-6px_rgba(15,23,42,0.16)] dark:border-white/[0.1] dark:bg-[#181f30] dark:shadow-[0_14px_32px_-6px_rgba(0,0,0,0.75)]">
                            <button
                                type="button"
                                role="menuitem"
                                @click="
                                    const url = new URL(window.location.href);
                                    url.searchParams.set('message_type', 'single');
                                    url.searchParams.set('message_id', @js($message->getKey()));
                                    copy(url.href);
                                    showShareMenu = false;
                                "
                                class="flex w-full cursor-pointer items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-900/[0.05] hover:text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500/40 dark:text-slate-200 dark:hover:bg-white/[0.07] dark:hover:text-white"
                            >
                                <x-commenter::icons.link class="size-3.5 shrink-0 text-slate-500 dark:text-slate-400"/>
                                <span class="whitespace-nowrap">{{ __('Copy link') }}</span>
                            </button>

                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -bottom-[5px] start-4 size-2.5 rotate-45 border-b border-e border-slate-900/[0.08] bg-white dark:border-white/[0.1] dark:bg-[#181f30]"
                            ></span>
                        </div>
                    </div>

                    <div
                        x-cloak
                        x-show="isCopied"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                        role="status"
                        aria-live="polite"
                        class="pointer-events-none absolute bottom-full start-0 z-[200] mb-2 origin-bottom-left"
                    >
                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg border border-emerald-500/25 bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 shadow-[0_8px_20px_-6px_rgba(16,185,129,0.28)] dark:border-emerald-400/25 dark:bg-emerald-950/90 dark:text-emerald-300 dark:shadow-[0_10px_24px_-6px_rgba(0,0,0,0.6)]">
                            <svg class="size-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd"/>
                            </svg>
                            {{ __('Link copied') }}
                        </span>
                    </div>
                </div>
            @endif

            @if ($theme->has('reactions.actions'))
                </div>
            @endif
        </div>

        <div @class($theme->get('reactions.group.right'))>
            @foreach ($rReactions as $key => $value)
                <x-commenter::show-reaction
                    :$message
                    :$lastReactedUserName
                    :$reactions
                    :$key
                    :$authMode
                    :$loginRequired
                    :$secureGuestModeAllowed
                    align="end"
                />
            @endforeach
        </div>
    </div>

    @if ($enableReply)
        <div x-show="showReplyForm" x-transition class="my-4">
            <livewire:replies.create-form :message="$message" :$guestMode :$relatedModel/>
        </div>
    @endif

    @if ($authMode)
        <div
            x-data="{show: false, type: ''}"
            @@show-user-list.window="
                if($wire.get('id') == $event.detail.id) {
                     show=true;
                     type=$event.detail.type;
                }
            "
        >
            <x-commenter::modal loadingTarget="loadReactedUsers" class="commenter-scrollbar-indigo">
                <div @class([
                    'flex py-4 dark:bg-black' => !Helpers::isFancyTheme(),
                    'flex flex-col sm:flex-row' => Helpers::isFancyTheme(),
                ])>
                    <div @class([
                        'space-y-2 border-r-2 border-gray-200 dark:border-slate-900' => !Helpers::isFancyTheme(),
                        'flex w-full shrink-0 gap-1 overflow-x-auto border-b border-slate-900/[0.08] p-2 dark:border-white/[0.08] sm:w-24 sm:flex-col sm:overflow-visible sm:border-b-0 sm:border-e' => Helpers::isFancyTheme(),
                    ])>
                        <div @class([
                            'mb-4 border-b-2 border-gray-200 p-4 dark:border-slate-900' => !Helpers::isFancyTheme(),
                            'flex shrink-0 items-center justify-center border-slate-900/[0.06] px-1 pb-2 dark:border-white/[0.06] sm:mb-1 sm:border-b' => Helpers::isFancyTheme(),
                        ])>
                            <span @class([
                                'bg-(--commenter-active) text-(--commenter-primary) px-4 py-2 font-bold' => !Helpers::isFancyTheme(),
                                'inline-flex min-w-10 items-center justify-center rounded-full bg-slate-900/[0.05] px-2.5 py-1 font-mono text-sm font-bold tabular-nums text-slate-800 dark:bg-white/[0.06] dark:text-slate-100' => Helpers::isFancyTheme(),
                            ])>
                                {{ $total }}
                            </span>
                        </div>
                        @foreach (config("commenter.reactions") as $key => $reaction)
                            <div
                                @if ($reactions[$key]["count"] > 0)
                                    wire:click="loadReactedUsers('{{ $key }}')"
                                    @click="type = '{{ $key }}'"
                                @endif
                                wire:loading.class="cursor-not-allowed"
                                wire:target="loadReactedUsers"
                                @class([
                                    'relative p-4' => !Helpers::isFancyTheme(),
                                    'cursor-pointer hover:bg-(--commenter-hover) dark:hover:bg-slate-700!' => !Helpers::isFancyTheme() && $reactions[$key]["count"] > 0,
                                    'cursor-not-allowed' => !Helpers::isFancyTheme() && $reactions[$key]["count"] <= 0,
                                    'flex w-full shrink-0 select-none flex-col items-center justify-center gap-1 rounded-xl px-3 py-2.5 transition-colors duration-150' => Helpers::isFancyTheme(),
                                    'cursor-pointer' => Helpers::isFancyTheme() && $reactions[$key]["count"] > 0,
                                    'pointer-events-none opacity-55' => Helpers::isFancyTheme() && $reactions[$key]["count"] <= 0,
                                ])
                                @if (Helpers::isFancyTheme())
                                    :class="type === '{{ $key }}'
                                        ? 'bg-indigo-600/10 text-indigo-700 ring-1 ring-inset ring-indigo-600/20 hover:bg-indigo-600/15 dark:bg-indigo-500/15 dark:text-indigo-300 dark:ring-indigo-400/30 dark:hover:bg-indigo-500/20'
                                        : 'text-slate-500 hover:bg-slate-900/[0.05] hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/[0.06] dark:hover:text-slate-50'"
                                @else
                                    :class="type === '{{ $key }}' ? 'bg-(--commenter-active) dark:bg-slate-800!' : ''"
                                @endif
                            >
                                <span class="flex size-8 items-center justify-center text-base leading-none">
                                    @if ($reactions[$key]["reacted"])
                                        <x-commenter::show-reaction-icon :type="$key" :isFilled="true"/>
                                    @else
                                        <x-commenter::show-reaction-icon :type="$key" :isFilled="false"/>
                                    @endif
                                </span>

                                @if (Helpers::isFancyTheme())
                                    <span
                                        class="inline-flex min-w-5 items-center justify-center rounded-full px-1.5 py-0.5 font-mono text-[0.68rem] font-semibold leading-none tabular-nums transition-colors"
                                        :class="type === '{{ $key }}'
                                            ? 'bg-indigo-600/15 text-indigo-700 dark:bg-indigo-500/25 dark:text-indigo-200'
                                            : 'bg-slate-900/[0.06] text-slate-600 dark:bg-white/[0.08] dark:text-slate-300'"
                                    >
                                        {{ $reactions[$key]["count"] }}
                                    </span>
                                @else
                                    <span class="absolute start-8 top-1 rounded-full bg-(--commenter-bg-primary) text-(--commenter-primary) px-1.5 py-0.5 text-xs leading-none">
                                        {{ $reactions[$key]["count"] }}
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if ($selectedReactionType)
                        <div @class([
                            'mt-4 flex w-full flex-col items-start px-4' => !Helpers::isFancyTheme(),
                            'flex min-h-0 w-full flex-1 flex-col p-4' => Helpers::isFancyTheme(),
                        ])>
                            <div @class([
                                'w-full' => !Helpers::isFancyTheme(),
                                'w-full space-y-1' => Helpers::isFancyTheme(),
                            ])>
                                @foreach ($this->getReactedUsers($selectedReactionType) as $user)
                                    <div @class([
                                        'flex w-full items-center gap-x-4 border-b border-gray-200 p-2' => !Helpers::isFancyTheme(),
                                        'flex w-full items-center gap-3 rounded-lg px-2 py-2 text-sm text-slate-700 transition-colors hover:bg-slate-900/[0.04] dark:text-slate-200 dark:hover:bg-white/[0.05]' => Helpers::isFancyTheme(),
                                    ])>
                                        <img
                                            @class([
                                                'h-[1.8rem] w-[1.8rem] rounded-full border border-gray-200 text-xs' => !Helpers::isFancyTheme(),
                                                'size-8 shrink-0 rounded-full object-cover shadow-[0_2px_6px_rgba(15,23,42,0.16)] ring-2 ring-white dark:ring-[#181f30]' => Helpers::isFancyTheme(),
                                            ])
                                            src="{{ $user->photo }}"
                                            alt="{{ $user->name }}"
                                        />
                                        <span @class([
                                            'font-medium truncate' => Helpers::isFancyTheme(),
                                        ])>{{ $user->name }}</span>
                                    </div>
                                @endforeach
                            </div>

                            @if ($this->getReactedUsersLimit($selectedReactionType) < $reactions[$selectedReactionType]["count"])
                                <div class="mt-4! flex w-full justify-center">
                                    <x-commenter::button
                                        wire:click="loadReactedUsers('{{$selectedReactionType}}')"
                                        type="button"
                                        size="sm"
                                    >
                                        {{__('Load')}}
                                    </x-commenter::button>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </x-commenter::modal>
        </div>
    @endif
</div>
