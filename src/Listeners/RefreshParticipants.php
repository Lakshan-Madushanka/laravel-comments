<?php

namespace LakM\Commenter\Listeners;

use LakM\Commenter\Themes\Theme;
use Livewire\Component;
use Livewire\Livewire;

class RefreshParticipants
{
    public function handle(): void
    {
        if (!Theme::current()->has('participants.root')) {
            return;
        }

        $component = Livewire::current();

        if (!$component instanceof Component) {
            return;
        }

        $component->dispatch('participants-updated');
    }
}
