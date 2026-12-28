@php use LakM\Commenter\Helpers; @endphp

<span
    {{ $attributes->merge(['class' => 'font-medium hover:underline cursor-pointer ' . (Helpers::isFancyTheme() ? 'text-slate-600 dark:text-slate-200' : 'text-(--commenter-primary) dark:text-white!')]) }}
>
    {{ $slot }}
</span>
