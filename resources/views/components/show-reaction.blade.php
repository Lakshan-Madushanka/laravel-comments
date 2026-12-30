@php
    use Illuminate\Support\Number;
    use LakM\Commenter\Helpers;
@endphp
@props([
    "key",
    "reactions",
    "lastReactedUserName",
    "message",
    "authMode",
    "loginRequired",
    "secureGuestModeAllowed",
])

<div
    x-data="{
        isReacted: $wire.reactions['{{ $key }}']['reacted'],
        showUsers: false,
    }"
    @mouseleave="showUsers=false"
    data-reaction="{{ $key }}"
    @class([
        $theme->has('reaction.show.active')
            ? ($reactions[$key]["reacted"] ? $theme->get('reaction.show.active') : $theme->get('reaction.show.inactive'))
            : $theme->get('reaction.show'),
        'is-zero' => Helpers::isFancyTheme() && $reactions[$key]["count"] <= 0,
    ])
    @if($theme->has('reactions.active') || $theme->has('reactions.inactive'))
        :class="isReacted
            ? @js($theme->get('reactions.active'))
            : @js($theme->get('reactions.inactive'))"
    @endif
>
    <div
        @if ($authMode)
            @mouseover="
                 if(@js($authMode && ! $loginRequired) && $wire.reactions['{{ $key }}']['count'] > 0 && !showUsers) {
                     showUsers = true;
                     $wire.lastReactedUser('{{ $key }}')
                 }
                 "
        @endif
        @click="
                if(@js($loginRequired)) {
                    $wire.redirectToLogin('window.location.ref')
                    return;
                }

                if(@js(!$secureGuestModeAllowed)) {
                    window.location.hash = ''
                    window.location.hash = 'verify-email-button';
                    return;
                }

                isReacted = !isReacted
                $wire.handle('{{ $key }}')
                @if($authMode)
                 $wire.lastReactedUser('{{ $key }}')
                @endif
                showUsers=false
                "
        @class([
            'flex cursor-pointer items-center',
            'min-w-[2.2rem] justify-between gap-x-1' => ! Helpers::isFancyTheme(),
            'gap-1.5' => Helpers::isFancyTheme(),
        ])
        wire:loading.class="cursor-not-allowed"
        wire:target="lastReactedUser"
        title="{{ $key }}"
    >
        @if ($reactions[$key]["reacted"])
            <x-commenter::show-reaction-icon :type="$key" :isFilled="true"/>
        @else
            <x-commenter::show-reaction-icon :type="$key" :isFilled="false"/>
        @endif

        <span @class($theme->get('reactions.count'))>{{ Number::abbreviate($reactions[$key]["count"]) }}</span>
    </div>

    <x-commenter::show-reacted-users
        :$lastReactedUserName
        :$reactions
        :$key
        :$message
        :$authMode
        class="bottom-[-4.8rem]! -start-8"
        wrapperClass="start-[-0.8rem] -bottom-12"
    />
</div>
