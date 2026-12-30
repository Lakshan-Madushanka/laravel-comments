<?php

use LakM\Commenter\Livewire\ReactionManager;

use function Pest\Livewire\livewire;

it('can get last reacted user name for guest mode', function () {
    onGuestMode();

    $comment = createCommentsForGuest(video());
    $reaction = createReactionForGuestMode(comment: $comment, type: 'like');

    livewire(ReactionManager::class, ['message' => $comment, 'relatedModel' => video()])
        ->call('lastReactedUser', 'like')
        ->assertSet('lastReactedUserName', $reaction->owner->name);
});

it('can load reacted users for guest mode', function () {
    onGuestMode();

    $comment = createCommentsForGuest(video());
    createReactionForGuestMode(comment: $comment, type: 'like', count: 2);

    $component = livewire(ReactionManager::class, ['message' => $comment, 'relatedModel' => video()])
        ->call('loadReactedUsers', 'like');

    $users = $component->get('reactedUsers')['like']['users'];

    expect($users)->toHaveCount(2)
        ->and(collect($users)->pluck('name')->filter())->toHaveCount(2);
});

it('shows the last reacted guest name in the popover', function () {
    onGuestMode();

    $comment = createCommentsForGuest(video());
    $reaction = createReactionForGuestMode(comment: $comment, type: 'like');

    livewire(ReactionManager::class, ['message' => $comment, 'relatedModel' => video()])
        ->call('lastReactedUser', 'like')
        ->assertSee(\Illuminate\Support\Str::limit($reaction->owner->name, 10));
});
