<span
    {{ $attributes->merge(['class' => 'font-medium hover:underline cursor-pointer ' . $theme->get('action.text')]) }}
>
    {{ $slot }}
</span>
