@php use LakM\Commenter\Helpers; @endphp

@props([
    'lastReactedUserName',
    'reactions',
    'key',
    'message',
    'authMode',
])

<div class="absolute" x-show="showUsers" x-transition>
    <div class="{{ $attributes->get('wrapperClass') }} absolute! p-1" wire:loading wire:target="lastReactedUser">
        <x-commenter::spin />
    </div>

    @if ($authMode && $lastReactedUserName)
        <div
            {{ $attributes->merge(['class' => 'absolute z-10 flex items-center inset-0  bottom-[-3.8rem] -start-8 w-[max-content]']) }}
            wire:loading.remove
            wire:target="lastReactedUser"
        >
            <div @class([
                'flex flex-col rounded-sm border border-gray-200 bg-white dark:bg-black! p-1 text-sm shadow-sm dark:border-slate-700' => !Helpers::isFancyTheme(),
                'flex flex-col gap-0.5 rounded-xl border border-slate-900/[0.08] bg-white p-2.5 text-xs text-slate-600 shadow-[0_14px_32px_-6px_rgba(15,23,42,0.15)] dark:border-white/[0.1] dark:bg-[#181f30] dark:text-slate-300 dark:shadow-[0_14px_32px_-6px_rgba(0,0,0,0.75)]' => Helpers::isFancyTheme(),
            ])>
                <span>
                    {{ Str::limit($lastReactedUserName, 10) }}
                    @if ($reactions[$key]['count'] > 1)
                        {{ __('and') }} {{ $reactions[$key]['count'] - 1 }} {{ __('other') }}
                    @endif

                    {{ __('reacted') }}.
                </span>
                @if ($reactions[$key]['count'] > 1)
                    <span
                        wire:click="loadReactedUsers('{{ $key }}')"
                        @click="$dispatch('show-user-list', {id: '{{ $message->getKey() }}', type: '{{ $key }}'})"
                        @class([
                            'w-full cursor-pointer text-center' => !Helpers::isFancyTheme(),
                            'w-full cursor-pointer text-center font-semibold text-indigo-600 hover:underline dark:text-indigo-400' => Helpers::isFancyTheme(),
                        ])
                    >
                        <x-commenter::link type="popup">{{ __('show all') }}</x-commenter::link>
                    </span>
                @endif
            </div>
        </div>
    @endif
</div>
