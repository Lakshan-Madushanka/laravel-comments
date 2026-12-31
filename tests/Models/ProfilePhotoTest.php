<?php

use LakM\Commenter\Abstracts\AbstractQueries;
use LakM\Commenter\Models\Guest;
use LakM\Commenter\Tests\Fixtures\User;

it('generates a gravatar url when the owner has no email', function () {
    $guest = Guest::create([
        'name' => 'Anonymous',
        'email' => null,
        'ip_address' => '127.0.0.1',
    ]);

    expect($guest->photoUrl())
        ->toBe('https://gravatar.com/avatar/' . hash('sha256', '') . '?d=mp');
});

it('resolves the profile photo email from the configured column', function () {
    config(['commenter.user_email_column' => 'name']);

    $user = User::create([
        'name' => 'jane@example.com',
        'email' => null,
    ]);

    expect($user->photoUrl())
        ->toBe('https://gravatar.com/avatar/' . hash('sha256', 'jane@example.com') . '?d=mp');
});

it('resolves participants when a guest has no email', function () {
    onGuestMode(true);
    $video = video();

    $guest = Guest::create([
        'name' => 'Anonymous',
        'email' => null,
        'ip_address' => '127.0.0.1',
    ]);

    $comment = createCommentsForGuest($video, guest: $guest);

    expect($comment->ownerPhotoUrl())->toContain('gravatar.com/avatar/');

    $participants = app(AbstractQueries::class)->participants($video);

    expect($participants)->toHaveCount(1)
        ->and($participants->first()->name)->toBe('Anonymous')
        ->and($participants->first()->photo)->toContain('gravatar.com/avatar/');
});
