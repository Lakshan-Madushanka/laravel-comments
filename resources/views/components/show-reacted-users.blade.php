@props([
    'lastReactedUserName',
    'reactions',
    'key',
    'message',
    'authMode',
    'align' => 'start',
])

<div
    x-data="{
        ready: false,
        timer: null,
        startDelay() {
            clearTimeout(this.timer);
            this.ready = false;
            this.timer = setTimeout(() => { this.ready = true }, 300);
        },
        resetDelay() {
            clearTimeout(this.timer);
            this.ready = false;
        },
    }"
    x-init="$watch('showUsers', value => value ? startDelay() : resetDelay())"
    @class([
        'absolute top-full z-30 pt-1.5 w-max',
        'start-0' => $align !== 'end',
        'end-0' => $align === 'end',
    ])
    x-show="showUsers"
    x-transition
    @click.stop
>
    <div
        x-show="!ready"
        @class([
            'p-1 flex items-center',
            'justify-start' => $align !== 'end',
            'justify-end' => $align === 'end',
        ])
    >
        <x-commenter::spin />
    </div>

    <div x-show="ready" style="display: none;">
        <div
            @class([
                'p-1 flex items-center',
                'justify-start' => $align !== 'end',
                'justify-end' => $align === 'end',
            ])
            wire:loading.flex
            wire:target="lastReactedUser"
        >
            <x-commenter::spin />
        </div>

        <div wire:loading.remove wire:target="lastReactedUser">
            @if ($authMode && $lastReactedUserName)
                <div @class($theme->get('reaction.popover'))>
                    <span class="whitespace-nowrap">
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
                            @class(['w-full cursor-pointer text-center', $theme->get('reaction.popover.link')])
                        >
                            <x-commenter::link type="popup">{{ __('show all') }}</x-commenter::link>
                        </span>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
