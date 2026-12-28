@php use Illuminate\Support\Number;use LakM\Commenter\Helpers; @endphp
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
    @class([
          "flex flex-row items-center justify-center rounded-md px-1 py-[2px]" => !Helpers::isFancyTheme(),
          "hover:bg-["  . config('commenter.hover_color') . "]!" => Helpers::isGithubTheme() || Helpers::isModernTheme(),
          "border hover:bg-gray-200! dark:border-slate-700 dark:hover:bg-slate-900!" => Helpers::isDefaultTheme(),
          "dark:bg-slate-900! dark:hover:bg-slate-600!" => Helpers::isGithubTheme(),
          "rounded-[1000px]! py-[2px]! px-[8px]! dark:bg-slate-900! dark:hover:bg-slate-600!" => Helpers::isModernTheme(),
          "inline-flex flex-row items-center justify-center gap-1.5 rounded-full px-2.5 py-[3px] text-xs font-semibold border transition-all duration-200 hover:-translate-y-px cursor-pointer" => Helpers::isFancyTheme(),
          "bg-indigo-600/10 border-indigo-600/35 text-slate-900 dark:bg-indigo-500/20 dark:border-indigo-400/45 dark:text-slate-50" => Helpers::isFancyTheme() && $reactions[$key]["reacted"],
          "bg-slate-900/[0.04] border-slate-900/[0.08] text-slate-700 hover:border-slate-900/[0.16] dark:bg-white/[0.04] dark:border-white/[0.08] dark:text-slate-300 dark:hover:border-white/[0.16]" => Helpers::isFancyTheme() && !$reactions[$key]["reacted"],
    ])
    @if(Helpers::isFancyTheme())
        :class="isReacted
            ? '!bg-indigo-600/10 !border-indigo-600/35 !text-slate-900 dark:!bg-indigo-500/20 dark:!border-indigo-400/45 dark:!text-slate-50'
            : '!bg-slate-900/[0.04] !border-slate-900/[0.08] !text-slate-700 dark:!bg-white/[0.04] dark:!border-white/[0.08] dark:!text-slate-300'"
    @endif
    @style([
          'background: ' . config('commenter.bg_primary_color') => Helpers::isGithubTheme() || Helpers::isModernTheme(),
   ])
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
        class="min-w-[2.2rem] flex cursor-pointer justify-between items-center gap-x-1"
        wire:loading.class="cursor-not-allowed"
        wire:target="lastReactedUser"
        title="{{ $key }}"
    >
        @if ($reactions[$key]["reacted"])
            <x-commenter::show-reaction-icon :type="$key" :isFilled="true"/>
        @else
            <x-commenter::show-reaction-icon :type="$key" :isFilled="false"/>
        @endif

        <span @class([
            'text-sm' => !Helpers::isFancyTheme(),
            'font-mono text-[0.72rem] font-semibold tabular-nums' => Helpers::isFancyTheme(),
        ])>{{ Number::abbreviate($reactions[$key]["count"]) }}</span>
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
