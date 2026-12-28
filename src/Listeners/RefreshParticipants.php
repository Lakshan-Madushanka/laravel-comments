<?php

namespace LakM\Commenter\Listeners;

use LakM\Commenter\Helpers;
use Livewire\Component;
use Livewire\Livewire;

class RefreshParticipants
{
    public function handle(): void
    {
        if (!Helpers::isFancyTheme()) {
            return;
        }

        $component = Livewire::current();

        if (!$component instanceof Component) {
            return;
        }

        $component->dispatch('participants-updated');
    }
}
