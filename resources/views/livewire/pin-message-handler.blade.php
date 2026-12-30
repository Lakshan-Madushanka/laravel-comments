<div
    x-data="{
        modalIsOpen: false,
        confirmAction() {
            this.modalIsOpen = false;
            $wire.pin();
        },
        cancelAction() {
            this.modalIsOpen = false;
        },
    }"
    class="w-full"
>
    <div
        x-on:click="modalIsOpen = true; $dispatch('action-cancelled')"
        class="flex w-full items-center gap-x-2 p-2"
    >
        @if ($msg->is_pinned)
            <x-commenter::icons.unpin height="16" width="16" fill="var(--commenter-primary)" />
            <span class="text-xs font-bold hover:no-underline!">
                {{ __('Unpin') }}
            </span>
        @else
            <x-commenter::icons.pin height="16" width="16" fill="var(--commenter-primary)" />
            <span class="text-xs font-bold hover:no-underline!">
                {{ __('Pin') }}
            </span>
        @endif
    </div>

    <x-commenter::confirm-modal
        :confirmText="$msg->is_pinned ? __('Unpin') : __('Pin')"
    >
        <x-slot:icon>
            @if ($msg->is_pinned)
                <x-commenter::icons.unpin height="22" width="22" fill="var(--commenter-primary)" />
            @else
                <x-commenter::icons.pin height="22" width="22" fill="var(--commenter-primary)" />
            @endif
        </x-slot:icon>

        <x-slot:header>
            @if ($msg->is_pinned)
                {{ __('Unpin message?') }}
            @else
                {{ __('Pin message?') }}
            @endif
        </x-slot:header>

        <x-slot:body>
            @if (!$msg->is_pinned)
                {{ __('This will appear at the top of the conversation and replace any previously pinned message.') }}
            @else
                {{ __('This will remove the pinned message from the top of the conversation.') }}
            @endif
        </x-slot:body>
    </x-commenter::confirm-modal>
</div>
