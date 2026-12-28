<?php

use Illuminate\Support\Facades\Blade;
use LakM\Commenter\Abstracts\AbstractQueries;
use LakM\Commenter\Data\UserData;
use LakM\Commenter\Livewire\Comments\ListView;

use function Pest\Laravel\travel;
use function Pest\Livewire\livewire;

it('retrieves unique participants from comments and nested replies ordered by latest activity', function () {
    onGuestMode(false);
    approvalRequired(comment: false, reply: false);

    $video = video();

    $first = user();
    $second = user();
    $third = user();

    $comment = createCommentsForAuthUser($first, $video);

    travel(5)->minutes();
    createCommentsForAuthUser($second, $video);

    travel(5)->minutes();
    $reply = createCommentRepliesForAuthMode($comment, $first);

    travel(5)->minutes();
    $nestedReply = $reply->replies()->create(['text' => 'nested reply']);
    $third->comments()->save($nestedReply);

    $participants = app(AbstractQueries::class)->participants($video);

    // The first user also replied, so their latest activity is newer than the second user's comment.
    expect($participants->pluck('name')->all())
        ->toBe([$third->name, $first->name, $second->name]);

    expect($participants->every(fn (UserData $participant) => !empty($participant->photo)))->toBeTrue();
});

it('excludes unapproved comments and replies from participants when approval is required', function () {
    onGuestMode(false);
    approvalRequired(comment: true, reply: true);

    $video = video();

    $approvedAuthor = user();
    $unapprovedAuthor = user();
    $approvedReplyAuthor = user();
    $unapprovedReplyAuthor = user();

    $comment = createCommentsForAuthUser($approvedAuthor, $video, data: ['approved' => true]);
    createCommentsForAuthUser($unapprovedAuthor, $video);

    createCommentRepliesForAuthMode($comment, $approvedReplyAuthor, data: ['approved' => true]);
    createCommentRepliesForAuthMode($comment, $unapprovedReplyAuthor);

    $participants = app(AbstractQueries::class)->participants($video);

    expect($participants->pluck('name')->all())
        ->toBe([$approvedReplyAuthor->name, $approvedAuthor->name]);
});

it('resolves profile urls for participants when configured', function () {
    config(['commenter.profile_url_column' => 'name']);
    onGuestMode(false);
    approvalRequired(comment: false, reply: false);

    $video = video();
    $author = user();
    createCommentsForAuthUser($author, $video);

    $participant = app(AbstractQueries::class)->participants($video)->first();

    expect($participant->profileUrl)->toBe($author->name);
});

it('includes guest participants', function () {
    onGuestMode(true);
    approvalRequired(comment: false, reply: false);

    $video = video();

    $commenter = guest();
    $replier = guest();

    $comment = createCommentsForGuest($video, guest: $commenter);

    $reply = $comment->replies()->create(['text' => 'guest reply']);
    $replier->comments()->save($reply);

    $participants = app(AbstractQueries::class)->participants($video);

    expect($participants->pluck('name')->all())
        ->toBe([$replier->name, $commenter->name]);
});

it('returns an empty collection when there are no participants', function () {
    $video = video();

    expect(app(AbstractQueries::class)->participants($video))->toBeEmpty();
});

it('renders overlapping avatars with overflow count and participant list in fancy theme', function () {
    config(['commenter.theme' => 'fancy']);

    $users = collect(range(1, 7))->map(
        fn (int $index) => new UserData(name: "Participant {$index}", photo: "https://example.com/{$index}.jpg")
    );

    $html = Blade::render('<x-commenter::participants :users="$users" :max="5" />', ['users' => $users]);

    expect($html)
        ->toContain('View participants')
        ->toContain('+2')
        ->toContain('Participant 1')
        ->toContain('Participant 7')
        ->toContain('Participants');
});

it('does not render without overflow when participants fit within max', function () {
    config(['commenter.theme' => 'fancy']);

    $users = collect([
        new UserData(name: 'Alice', photo: 'https://example.com/alice.jpg'),
        new UserData(name: 'Bob', photo: null),
    ]);

    $html = Blade::render('<x-commenter::participants :users="$users" :max="5" />', ['users' => $users]);

    expect($html)
        ->toContain('Alice')
        ->toContain('Bob')
        ->not->toContain('+');
});

it('renders initials fallback when a participant has no photo', function () {
    config(['commenter.theme' => 'fancy']);

    $html = Blade::render(
        '<x-commenter::participants :users="$users" :max="5" />',
        ['users' => collect([new UserData(name: 'Alice', photo: null)])]
    );

    expect($html)
        ->toContain('Alice')
        ->not->toContain('<img')
        ->toContain('A');
});

it('links participant list items only when a profile url is set', function () {
    config(['commenter.theme' => 'fancy']);

    $users = collect([
        new UserData(name: 'Alice', photo: 'https://example.com/alice.jpg', profileUrl: 'https://example.com/alice'),
        new UserData(name: 'Bob', photo: 'https://example.com/bob.jpg'),
    ]);

    $html = Blade::render('<x-commenter::participants :users="$users" :max="5" />', ['users' => $users]);

    expect($html)
        ->toContain('href="https://example.com/alice"')
        ->toContain('target="_blank"')
        ->toContain('rel="noopener noreferrer"')
        ->toContain('Alice')
        ->toContain('Bob');

    expect(preg_match_all('/<a\b/', $html))->toBe(1);
});

it('renders nothing when there are no participants', function () {
    config(['commenter.theme' => 'fancy']);

    $html = Blade::render('<x-commenter::participants :users="$users" :max="5" />', ['users' => collect()]);

    expect(trim($html))->toBe('');
});

it('renders nothing outside the fancy theme', function () {
    config(['commenter.theme' => 'modern']);

    $html = Blade::render(
        '<x-commenter::participants :users="$users" :max="5" />',
        ['users' => collect([new UserData(name: 'Alice', photo: 'https://example.com/alice.jpg')])]
    );

    expect(trim($html))->toBe('');
});

it('shows participants in the fancy comment list header', function () {
    config(['commenter.theme' => 'fancy']);
    onGuestMode(false);
    approvalRequired(comment: false, reply: false);
    setPaginateForComments();

    $video = video();

    foreach (range(1, 7) as $index) {
        createCommentsForAuthUser(user(), $video);
    }

    livewire(ListView::class, ['model' => $video])
        ->assertSee('View participants')
        ->assertSee('+2')
        ->assertOk();
});

it('does not show participants in non fancy themes', function () {
    config(['commenter.theme' => 'modern']);
    onGuestMode(false);
    approvalRequired(comment: false, reply: false);
    setPaginateForComments();

    $video = video();
    createCommentsForAuthUser(user(), $video);

    livewire(ListView::class, ['model' => $video])
        ->assertDontSee('View participants')
        ->assertOk();
});

it('refreshes participants when a participants-updated event is received', function () {
    config(['commenter.theme' => 'fancy']);
    onGuestMode(false);
    approvalRequired(comment: false, reply: false);
    setPaginateForComments();

    $video = video();
    $author = user();
    createCommentsForAuthUser($author, $video);

    $component = livewire(ListView::class, ['model' => $video])
        ->assertSeeText($author->name);

    $newParticipant = user();
    createCommentsForAuthUser($newParticipant, $video);

    $component
        ->dispatch('participants-updated')
        ->assertSeeText($newParticipant->name)
        ->assertOk();
});
