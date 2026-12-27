@php use LakM\Commenter\Helpers; @endphp

@props(["loadingTarget" => "", "dirtyTarget" => "", "type" => "submit", "size" => "md", "severity" => "primary"])

@php
    $isFancy = Helpers::isFancyTheme();
    $class = $size === "sm" ? "py-1! px-2! text-sm! " : "py-1 px-2 text-sm lg:text-base lg:py-[0.4rem] lg:px-3 ";

    $severityClass = $isFancy
        ? "bg-linear-to-br from-indigo-600 to-purple-600 dark:from-indigo-500 dark:to-purple-500 text-white shadow-[0_4px_14px_rgba(99,102,241,0.35),inset_0_1px_0_rgba(255,255,255,0.25)] hover:brightness-110 hover:-translate-y-px hover:shadow-[0_6px_20px_rgba(99,102,241,0.45),inset_0_1px_0_rgba(255,255,255,0.3)] active:scale-[0.97] transition-all duration-200 "
        : match ($severity) {
            "info" => "hover:bg-[" . config('commenter.button_hover_color') . "]! ",
            "primary" => "hover:bg-[" . config('commenter.button_hover_color') . "]! ",
        };

    $severityStyle = $isFancy
        ? ""
        : match ($severity) {
            "info" => 'background: ' . config('commenter.button_color'),
            "primary" => 'background: ' . config('commenter.button_color'),
        };

    $baseRadius = $isFancy ? "rounded-[10px] " : "rounded-sm ";
@endphp

@if ($type === "submit")
    <button
        wire:loading.remove
        wire:dirty.remove.attr="disabled"
        wire:dirty.class="cursor-pointer"
        @if ($dirtyTarget || $loadingTarget)
            wire:target="{{ $dirtyTarget }},{{ $loadingTarget }}"
        @endif
        disabled
        type="submit"
        {{ $attributes->merge(["class" => $class . $severityClass . $baseRadius . "inline-flex items-center gap-x-2 font-semibold justify-center border border-transparent text-white disabled:opacity-50 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-gray-600 cursor-not-allowed"]) }}
        @if($severityStyle) @style([$severityStyle]) @endif
    >
        {{ $slot }}
    </button>

    <button
        wire:loading.inline-flex
        @if ($loadingTarget)
            wire:target="{{ $loadingTarget }}"
        @endif
        type="button"
        disabled
        {{ $attributes->merge(["class" => $class . $severityClass . $baseRadius . "inline-flex justify-center items-center gap-x-2 font-semibold border border-transparent text-white disabled:opacity-50 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-gray-600"]) }}
        @if($severityStyle) @style([$severityStyle]) @endif
    >
        <span>{{ $slot }}</span>
        <x-commenter::spin color="white"/>
    </button>
@endif

@if ($type === "button")
    <button
        wire:loading.remove
        @if ($loadingTarget)
            wire:target="{{ $loadingTarget }}"
        @endif
        type="button"
        {{ $attributes->merge(["class" => $class . $severityClass . $baseRadius . "inline-flex hover:cursor-pointer justify-center items-center gap-x-2 font-semibold border border-transparent text-white disabled:opacity-50 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-gray-600"]) }}
        @if($severityStyle) @style([$severityStyle]) @endif
    >
        {{ $slot }}
    </button>

    <div
        wire:loading.delay.longer
        @if ($loadingTarget)
            wire:target="{{ $loadingTarget }}"
        @endif
    >
        <button
            wire:loading.inline-flex
            @if ($loadingTarget)
                wire:target="{{ $loadingTarget }}"
            @endif
            disabled
            type="button"
            {{ $attributes->merge(["class" => $class . $severityClass . $baseRadius . "inline-flex justify-center items-center gap-x-2 font-semibold border border-transparent text-white disabled:opacity-50 dark:focus:outline-hidden dark:focus:ring-1 dark:focus:ring-gray-600 cursor-not-allowed"]) }}
            @if($severityStyle) @style([$severityStyle]) @endif
        >
            <span>{{ $slot }}</span>
            <x-commenter::spin color="white"/>
        </button>
    </div>
@endif
