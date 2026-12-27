@php use LakM\Commenter\Helpers; @endphp

<div x-data="{ showMsg: false }" @class([
    'relative mt-2 rounded-2xl p-3.5 bg-slate-50 border border-slate-900/[0.08] focus-within:border-indigo-600 focus-within:ring-4 focus-within:ring-indigo-600/10 dark:bg-[#090c14]/70 dark:border-white/[0.08] dark:focus-within:border-indigo-400 dark:focus-within:ring-indigo-500/15 transition-all duration-200' => Helpers::isFancyTheme(),
])>
    @if ($showEditor)
        <div>
            <livewire:comments-editor wire:model="text" :$editorId :$guestModeEnabled />
        </div>

        <div class="min-h-6">
            @if ($errors->has('text'))
                <span class="align-top text-xs text-red-500 sm:text-sm">
                    {{ __($errors->first('text')) }}
                </span>
            @endif

            <div x-show="showMsg" x-transition>
                <span x-transition class="align-top text-xs text-green-500 sm:text-sm">
                    {{ __('Reply updated and will be displayed once approved !') }}
                </span>
            </div>
        </div>

        <div
            x-show="!showMsg"
            x-transition
            @reply-updated.window="(e) => {
                let key = @js($reply->getKey());
                if(e.detail.replyId === key && $wire.approvalRequired) {
                    showMsg = true;
                }
            }"
        >
            <x-commenter::button wire:click="save" size="sm" dirtyTarget="text" loadingTarget="save" class="me-4">
                {{ __('Save') }}
            </x-commenter::button>
            <x-commenter::button wire:click="discard" size="sm" severity="info" type="button" loadingTarget="discard">
                {{ __('Discard') }}
            </x-commenter::button>
        </div>
    @endif
</div>
