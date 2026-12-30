@props([
    'model',
])

<div
    class="lakm_commenter"
    style="
        --commenter-primary: {{ config('commenter.primary_color') }};
        --commenter-secondary: {{ config('commenter.secondary_color') }};
        --commenter-bg-primary: {{ config('commenter.bg_primary_color') }};
        --commenter-bg-secondary: {{ config('commenter.bg_secondary_color') }};
        --commenter-active: {{ config('commenter.active_color') }};
        --commenter-hover: {{ config('commenter.hover_color') }};
        --commenter-button: {{ config('commenter.button_color') }};
        --commenter-button-hover: {{ config('commenter.button_hover_color') }};
    "
>
    <div @class($theme->get('app.frame'))>
        <div aria-hidden="true" @class($theme->get('app.glow.top'))></div>
        <div aria-hidden="true" @class($theme->get('app.glow.bottom'))></div>
        <div
            x-cloak
            x-data
            @class($theme->get('app.surface'))
        >
            @if(config('commenter.should_confirm_link_visit'))
                <x-commenter::link-visit-confirm-modal/>
            @endif
            <livewire:comments.list-view :lazy="config('commenter.lazy_loading', true)" :model="$model"/>
            <hr @class($theme->get('app.divider'))/>
            <div id="create-comment-form">
                <livewire:comments.create-form :model="$model"/>
            </div>
        </div>
    </div>
</div>
