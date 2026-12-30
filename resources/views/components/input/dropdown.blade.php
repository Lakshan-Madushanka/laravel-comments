<div {{$attributes->merge(['class' => 'inline-flex'])}}>
    <div
        @class($theme->get('dropdown.class'))
        role="menu" aria-orientation="vertical" aria-labelledby="hs-dropdown-with-dividers"
    >
        {{$slot}}
    </div>
</div>
