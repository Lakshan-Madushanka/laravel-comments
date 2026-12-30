@props(['name', 'icon' => null])
<div class="p-1 space-y-0.5 flex items-center gap-x-2 cursor-pointer">
    <span @class($theme->get('dropdown.item'))>
        @if($icon)
            <x-dynamic-component :component="'commenter::icons.' . $icon" />
        @endif
        {{$name}}
    </span>
</div>
