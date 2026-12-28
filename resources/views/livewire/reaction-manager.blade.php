@php use Illuminate\Support\Number;
     use LakM\Commenter\Helpers;
@endphp

<div x-data="{ showReplyForm: false, showShareMenu: false, shareButtonPosition: {x: 0, y: 0} }">
    <div class="flex w-full overflow-x-auto justify-between gap-x-4 dark:text-white!">
        <div
            @class([
                "flex items-center gap-x-1 rounded-sm p-1 sm:gap-x-2" => !Helpers::isFancyTheme(),
                "border border-gray-200 bg-white dark:bg-slate-800 dark:border-slate-700" => Helpers::isGithubTheme(),
                "border-none bg-transparent dark:bg-slate-800 dark:border-slate-700 rounded-lg" =>  Helpers::isModernTheme(),
                "flex flex-wrap items-center gap-1.5" => Helpers::isFancyTheme(),
            ])
        >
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
                        @class([
                           "cursor-pointer rounded-sm px-1" => !Helpers::isFancyTheme(),
                           "hover:bg-["  . config('commenter.hover_color') . "]!" => !Helpers::isFancyTheme(),
                           "border dark:border-slate-700 dark:hover:bg-slate-900!" => Helpers::isDefaultTheme(),
                           "dark:bg-slate-900! dark:hover:bg-slate-600!" => Helpers::isGithubTheme(),
                           "rounded-[1000px]! py-[2px]! px-[8px]! rounded-lg dark:bg-slate-900! dark:hover:bg-slate-600!" => Helpers::isModernTheme(),
                           "inline-flex items-center gap-1.5 rounded-full px-2.5 py-[3px] text-xs font-semibold border transition-all duration-200 hover:-translate-y-px cursor-pointer bg-slate-900/[0.04] border-slate-900/[0.08] text-slate-700 hover:border-slate-900/[0.16] dark:bg-white/[0.04] dark:border-white/[0.08] dark:text-slate-300 dark:hover:border-white/[0.16]" => Helpers::isFancyTheme(),
                       ])
                        @if(Helpers::isFancyTheme())
                            :class="isLiked
                                ? '!bg-indigo-600/10 !border-indigo-600/35 !text-slate-900 dark:!bg-indigo-500/20 dark:!border-indigo-400/45 dark:!text-slate-50'
                                : ''"
                        @endif
                        @style([
                            'background: ' . config('commenter.bg_primary_color') => Helpers::isGithubTheme() || Helpers::isModernTheme(),
                        ])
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
                            class="min-w-[2.2rem] flex cursor-pointer items-center justify-between"
                            title="like"
                        >
                            <div x-show="!isLiked">
                                <x-commenter::show-reaction-icon :type="$key" :isFilled="false"/>
                            </div>
                            <div x-show="isLiked">
                                <x-commenter::show-reaction-icon :type="$key" :isFilled="true"/>
                            </div>
                            <div class="ps-1 sm:ps-2">
                                <span @class([
                                    'text-sm' => !Helpers::isFancyTheme(),
                                    'font-mono text-[0.72rem] font-semibold tabular-nums' => Helpers::isFancyTheme(),
                                ])>{{ Number::abbreviate($reactions["like"]["count"]) }}</span>
                            </div>
                        </div>

                        <x-commenter::show-reacted-users
                            @mouseleave="showUsers=false"
                            :$lastReactedUserName
                            :$reactions
                            :$key
                            :$message
                            :$authMode
                            class="bottom-[-3.4rem] -start-8"
                            wrapperClass="start-1 bottom-[-2.2rem]"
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
                        @class([
                            "cursor-pointer rounded-sm px-1" => !Helpers::isFancyTheme(),
                            "hover:bg-["  . config('commenter.hover_color') . "]!" => !Helpers::isFancyTheme(),
                            "border dark:border-slate-700 dark:hover:bg-slate-900!" => Helpers::isDefaultTheme(),
                            "dark:bg-slate-900! dark:hover:bg-slate-600!" => Helpers::isGithubTheme(),
                            "rounded-[1000px]! py-[2px]! px-[8px]! rounded-lg dark:bg-slate-900! dark:hover:bg-slate-600!" => Helpers::isModernTheme(),
                            "inline-flex items-center gap-1.5 rounded-full px-2.5 py-[3px] text-xs font-semibold border transition-all duration-200 hover:-translate-y-px cursor-pointer bg-slate-900/[0.04] border-slate-900/[0.08] text-slate-700 hover:border-slate-900/[0.16] dark:bg-white/[0.04] dark:border-white/[0.08] dark:text-slate-300 dark:hover:border-white/[0.16]" => Helpers::isFancyTheme(),
                        ])
                        @if(Helpers::isFancyTheme())
                            :class="isDisliked
                                ? '!bg-indigo-600/10 !border-indigo-600/35 !text-slate-900 dark:!bg-indigo-500/20 dark:!border-indigo-400/45 dark:!text-slate-50'
                                : ''"
                        @endif
                        @style([
                           'background: ' . config('commenter.bg_primary_color') => Helpers::isGithubTheme() || Helpers::isModernTheme(),
                       ])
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
                            class="min-w-[2.2rem] flex cursor-pointer justify-between items-center"
                            title="dislike"
                        >
                            <div x-show="!isDisliked">
                                <x-commenter::show-reaction-icon :type="$key" :isFilled="false"/>
                            </div>
                            <div x-show="isDisliked">
                                <x-commenter::show-reaction-icon :type="$key" :isFilled="true"/>
                            </div>

                            <div class="ps-1 sm:ps-2">
                                <span @class([
                                    'text-sm' => !Helpers::isFancyTheme(),
                                    'font-mono text-[0.72rem] font-semibold tabular-nums' => Helpers::isFancyTheme(),
                                ])>{{ Number::abbreviate($reactions["dislike"]["count"]) }}</span>
                            </div>
                        </div>
                        <x-commenter::show-reacted-users
                            @mouseleave="showUsers=false"
                            :$lastReactedUserName
                            :$reactions
                            :$key
                            :$message
                            :$authMode
                            class="bottom-[-3.4rem] -start-8"
                            wrapperClass="start-1 bottom-[-2.2rem]"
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
                    <x-commenter::show-reacted-users
                        @mouseleave="showUsers=false"
                        :$lastReactedUserName
                        :$reactions
                        :$key
                        :$message
                        :$authMode
                        class="bottom-[-3.4rem] -start-8"
                        wrapperClass="start-1 bottom-[-2.2rem]"
                    />
                @endif
            @endforeach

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
                    @class([
                        "px-1 rounded-sm dark:bg-slate-700! dark:border-slate-700" => !Helpers::isFancyTheme(),
                        "rounded-[1000px]! py-[7px]! px-[8px]! bg-transparent" =>  Helpers::isModernTheme(),
                        "hover:bg-["  . config('commenter.hover_color') . "]! dark:bg-slate-900! dark:hover:bg-slate-600!" => Helpers::isGithubTheme() || Helpers::isModernTheme(),
                        "inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-900 hover:bg-slate-900/[0.05] dark:text-slate-400 dark:hover:text-slate-50 dark:hover:bg-white/[0.06] cursor-pointer transition-colors" => Helpers::isFancyTheme(),
                    ])
                    @style([
                        'background: ' . config('commenter.bg_primary_color') => Helpers::isGithubTheme() || Helpers::isModernTheme(),
                   ])
                >
                    <x-commenter::link
                        @class([
                            "align-text-bottom text-xs",
                            "hover:border-b!" => Helpers::isDefaultTheme(),
                            "flex! gap-1.5 justify-center items-center" => Helpers::isModernTheme() || Helpers::isFancyTheme(),
                        ])
                        type="popup"
                    >
                        @if(Helpers::isModernTheme() || Helpers::isFancyTheme())
                            <x-commenter::icons.reply/>
                        @endif
                        <span>{{__('Reply')}}</span>
                    </x-commenter::link>
                </div>
            @endif

            @if($shouldEnableShareButton)
                <div
                    @click="
                        const rect = $el.getBoundingClientRect();
                        shareButtonPosition.y = rect.top + window.scrollY
                        shareButtonPosition.x = rect.left + window.scrollX
                        showShareMenu = !showShareMenu;
                    "
                    @click.outside="showShareMenu = false"
                    @class([
                        "px-1 rounded-sm dark:bg-slate-800! dark:border-slate-700 gap-2" => !Helpers::isFancyTheme(),
                        "rounded-[1000px]! py-[7px]! px-[8px]! bg-transparent" =>  Helpers::isModernTheme(),
                        "hover:bg-["  . config('commenter.hover_color') . "]! dark:bg-slate-900! dark:hover:bg-slate-600!" => Helpers::isGithubTheme() || Helpers::isModernTheme(),
                        "inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-900 hover:bg-slate-900/[0.05] dark:text-slate-400 dark:hover:text-slate-50 dark:hover:bg-white/[0.06] cursor-pointer transition-colors" => Helpers::isFancyTheme(),
                    ])
                    @style([
                        'background: ' . config('commenter.bg_primary_color') => Helpers::isGithubTheme() || Helpers::isModernTheme(),
                   ])
                >
                    <div>
                        <x-commenter::link
                            @class([
                                "align-text-bottom text-xs",
                                "hover:border-b!" => Helpers::isDefaultTheme(),
                                "flex! gap-1.5 justify-center items-center" => Helpers::isModernTheme() || Helpers::isFancyTheme(),
                            ])
                            type="popup"
                        >
                            @if(Helpers::isModernTheme() || Helpers::isFancyTheme())
                                <x-commenter::icons.share/>
                            @endif
                            <span>{{__('Share')}}</span>

                        </x-commenter::link>
                    </div>
                </div>

                <div
                    x-cloak
                    x-data="copyToClipboard"
                    class="absolute z-[200]"
                    :style="{left: shareButtonPosition.x + 20 + 'px', top: shareButtonPosition.y - 50 + 'px'}"
                >
                    <div x-show="showShareMenu">
                        <x-commenter::input.dropdown x-show="showShareMenu">
                            <div @click="
                                const url = new URL(window.location.href);
                                url.searchParams.append('message_type', 'single');
                                url.searchParams.append('message_id', '@js($message->getKey())');
                                copy(url.href);
                            ">
                                <x-commenter::input.dropdown-item name="Copy Link" icon="link"/>
                            </div>
                        </x-commenter::input.dropdown>
                    </div>
                    <span
                        x-show="isCopied"
                        class="text-nowrap"
                    >
                            Link Copied!
                        </span>
                </div>
            @endif
        </div>

        <div
            @class([
                  "flex items-center gap-x-1 rounded-sm p-1 sm:gap-x-2" => !Helpers::isFancyTheme(),
                  "border border-gray-200 bg-white dark:bg-slate-800! dark:border-slate-700" => Helpers::isGithubTheme(),
                  "rounded-lg bg-transparent dark:bg-slate-800! dark:border-slate-700" =>  Helpers::isModernTheme(),
                  "flex flex-wrap items-center gap-1.5" => Helpers::isFancyTheme(),
                ])
        >
            @foreach ($rReactions as $key => $value)
                <x-commenter::show-reaction
                    :$message
                    :$lastReactedUserName
                    :$reactions
                    :$key
                    :$authMode
                    :$loginRequired
                    :$secureGuestModeAllowed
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
            <x-commenter::modal loadingTarget="loadReactedUsers">
                <div class="flex py-4 dark:bg-black ">
                    <div class="space-y-2 border-r-2 border-gray-200 dark:border-slate-900">
                        <div class="mb-4 border-b-2 border-gray-200 p-4 dark:border-slate-900">
                            <span
                                class="bg-gray-300 dark:bg-slate-600 px-4 py-2 font-bold"
                                @style([
                                    'background: ' . config('commenter.active_color') ,
                                    'color: ' . config('commenter.primary_color'),
                                ])
                            >
                                {{ $total }}
                            </span>
                        </div>
                        @foreach (config("commenter.reactions") as $key => $reaction)
                            <div
                                @if ($reactions[$key]["count"] > 0)
                                    wire:click="loadReactedUsers('{{ $key }}')"
                                @click="type = '{{ $key }}'"
                                @class([
                                    "cursor-pointer p-4 relative dark:hover:bg-slate-700!",
                                    "hover:bg-["  . config('commenter.hover_color') . "]",
                                ])
                                @endif
                                wire:loading.class="cursor-not-allowed"
                                target="loadReactedUsers"
                                class="relative p-4 hover:cursor-not-allowed"
                                :class="type === '{{ $key }}' ? 'dark:bg-slate-800!' : ''"
                                x-bind:style="type === '{{ $key }}' ? 'background: ' + @js(config('commenter.active_color')) : ''"
                            >
                                @if ($reactions[$key]["reacted"])
                                    <x-commenter::show-reaction-icon :type="$key" :isFilled="true"/>
                                @else
                                    <x-commenter::show-reaction-icon :type="$key" :isFilled="false"/>
                                @endif

                                <span
                                    class="absolute start-8 top-1 rounded-sm bg-gray-400 px-1 text-xs dark:bg-slate-900"
                                    @style([
                                        'background: ' . config('commenter.bg_primary_color'),
                                        'color: ' . config('commenter.primary_color'),
                                    ])
                                >
                                {{ $reactions[$key]["count"] }}
                            </span>
                            </div>
                        @endforeach
                    </div>

                    @if ($selectedReactionType)
                        <div class="mt-4 flex w-full flex-col items-start px-4">
                            @foreach ($this->getReactedUsers($selectedReactionType) as $user)
                                <div class="flex w-full items-center gap-x-4 border-b border-gray-200 p-2">
                                    <div>
                                        <img
                                            class="h-[1.8rem] w-[1.8rem] rounded-full border border-gray-200 text-xs"
                                            src="{{ $user->photo }}"
                                            alt="{{ $user->name }}"
                                        />
                                    </div>
                                    <div>{{ $user->name }}</div>
                                </div>
                            @endforeach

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
