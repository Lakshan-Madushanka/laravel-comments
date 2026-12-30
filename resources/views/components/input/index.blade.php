@props([
    'type' => 'text',
    'shouldDisable' => false,
])

<input
    @disabled($shouldDisable)
    type="{{ $type }}"
    {{ $attributes->class($theme->get('input.class')) }}
/>
