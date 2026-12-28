<?php

namespace LakM\Commenter\Livewire\Comments;

use Illuminate\Contracts\View\Factory as ViewFactory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use LakM\Commenter\Abstracts\AbstractQueries;
use LakM\Commenter\Contracts\CommentableContract;
use LakM\Commenter\Data\UserData;
use LakM\Commenter\Helpers;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Lazy;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

#[Lazy]
class Participants extends Component
{
    /** @var Model&CommentableContract */
    #[Locked]
    public Model $model;

    #[Locked]
    public int $max = 5;

    /**
     * @param  Model&CommentableContract  $model
     * @return void
     * @throws \Throwable
     */
    public function mount(Model $model, int $max = 5): void
    {
        Helpers::checkCommentableModelValidity($model);

        $this->model = $model;
        $this->max = $max;
    }

    /**
     * @return \Illuminate\Support\Collection<int, UserData>
     */
    #[Computed]
    public function participants(): \Illuminate\Support\Collection
    {
        return app(AbstractQueries::class)->participants($this->model);
    }

    #[On('participants-updated')]
    public function refreshParticipants(): void
    {
    }

    public function placeholder(array $params = []): View
    {
        /** @var view-string $view */
        $view = 'commenter::components.participants-skeleton';

        return app(ViewFactory::class)->make($view, $params);
    }

    public function render(): View
    {
        return view(Helpers::getLivewireViewString('comments.participants'));
    }
}
