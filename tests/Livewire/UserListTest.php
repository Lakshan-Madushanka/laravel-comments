<?php

use LakM\Commenter\Abstracts\AbstractQueries;
use LakM\Commenter\Livewire\Comments\CreateForm;
use LakM\Commenter\Livewire\UserList;
use LakM\Commenter\Models\Guest;
use LakM\Commenter\Tests\Fixtures\User;

use function Pest\Livewire\livewire;

it('shows registered users and guests in guest mode', function () {
    onGuestMode();

    User::create(['name' => 'John User', 'email' => 'john@example.com']);
    Guest::create(['name' => 'Jane Guest', 'email' => 'jane@example.com', 'ip_address' => '1.2.3.4']);

    livewire(UserList::class, ['guestModeEnabled' => true, 'editorId' => 'editor-test'])
        ->call('display', '', 'editor-test')
        ->assertSet('show', true)
        ->assertSee('John User')
        ->assertSee('Jane Guest');
});

it('only shows registered users in auth mode', function () {
    onGuestMode(false);

    User::create(['name' => 'John User', 'email' => 'john@example.com']);
    Guest::create(['name' => 'Jane Guest', 'email' => 'jane@example.com', 'ip_address' => '1.2.3.4']);

    livewire(UserList::class, ['guestModeEnabled' => false, 'editorId' => 'editor-test'])
        ->call('display', '', 'editor-test')
        ->assertSee('John User')
        ->assertDontSee('Jane Guest');
});

it('filters mention suggestions by search prefix in guest mode', function () {
    onGuestMode();

    User::create(['name' => 'John User', 'email' => 'john@example.com']);
    Guest::create(['name' => 'Jane Guest', 'email' => 'jane@example.com', 'ip_address' => '1.2.3.4']);

    livewire(UserList::class, ['guestModeEnabled' => true, 'editorId' => 'editor-test'])
        ->call('display', 'Ja', 'editor-test')
        ->assertSee('Jane Guest')
        ->assertDontSee('John User');
});

it('deduplicates mention suggestions by name in guest mode', function () {
    onGuestMode();

    User::create(['name' => 'Alex', 'email' => 'alex@example.com']);
    Guest::create(['name' => 'Alex', 'email' => 'alex-guest@example.com', 'ip_address' => '1.2.3.4']);

    $mentions = app(AbstractQueries::class)->usersStartWithName('Al', guestMode: true, limit: 10);

    expect($mentions)->toHaveCount(1)
        ->and($mentions->first()->name)->toBe('Alex');
});

it('respects the limit when merging users and guests in guest mode', function () {
    onGuestMode();

    User::create(['name' => 'User One', 'email' => 'one@example.com']);
    User::create(['name' => 'User Two', 'email' => 'two@example.com']);
    Guest::create(['name' => 'Guest One', 'email' => 'g1@example.com', 'ip_address' => '1.1.1.1']);
    Guest::create(['name' => 'Guest Two', 'email' => 'g2@example.com', 'ip_address' => '1.1.1.2']);

    expect(app(AbstractQueries::class)->usersStartWithName('', guestMode: true, limit: 3))->toHaveCount(3);
});

it('counts users and guests for mention pagination in guest mode', function () {
    onGuestMode();

    User::create(['name' => 'John User', 'email' => 'john@example.com']);
    Guest::create(['name' => 'Jane Guest', 'email' => 'jane@example.com', 'ip_address' => '1.2.3.4']);

    livewire(UserList::class, ['guestModeEnabled' => true, 'editorId' => 'editor-test'])
        ->call('display', '', 'editor-test')
        ->assertSet('total', 2);

    expect(app(AbstractQueries::class)->usersCount())->toBe(1)
        ->and(app(AbstractQueries::class)->usersCount(guestMode: true))->toBe(2);
});

it('keeps the editor enabled for unverified guests in secure guest mode', function () {
    onGuestMode(secured: true);

    $component = livewire(CreateForm::class, ['model' => \video()]);

    expect($component->get('disableEditor'))->toBeFalse()
        ->and($component->get('loginRequired'))->toBeFalse();
});

it('disables the editor for unauthenticated users in auth mode', function () {
    onGuestMode(false);

    $component = livewire(CreateForm::class, ['model' => \video()]);

    expect($component->get('disableEditor'))->toBeTrue()
        ->and($component->get('loginRequired'))->toBeTrue();
});
