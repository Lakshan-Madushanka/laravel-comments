@props(['color' => 'primary'])

@php
    $colorClass = $color === 'white' ? 'text-white' : 'text-(--commenter-primary)';
@endphp

<span
    {{ $attributes->merge([
        'class' => 'inline-block size-4 animate-spin rounded-full border-[3px] border-current border-t-transparent ' . $colorClass . ' dark:!text-white'
        ])
    }}
    role="status"
    aria-label="loading"
>
    <span class="sr-only">{{ __('Loading') }}...</span>
</span>
