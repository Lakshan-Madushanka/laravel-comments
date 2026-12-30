@props([
    'active' => false
])

<div {{ $attributes->class($theme->get($active ? 'chip.active' : 'chip.inactive'))->merge() }}>
    {{ $slot }}
</div>
