<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use LakM\Commenter\Abstracts\AbstractQueries;
use LakM\Commenter\Data\UserData;
use LakM\Commenter\Events\Comment\CommentDeleted;
use LakM\Commenter\Livewire\Comments\CreateForm;
use LakM\Commenter\Livewire\Comments\ItemView as CommentItemView;
use LakM\Commenter\Livewire\Comments\ListView;
use LakM\Commenter\Livewire\Comments\Participants;
use LakM\Commenter\Livewire\Comments\UpdateForm;
use LakM\Commenter\Livewire\Replies\ItemView as ReplyItemView;
use LakM\Commenter\Livewire\Replies\ReplyForm;
use LakM\Commenter\Livewire\Replies\UpdateForm as ReplyUpdateForm;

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

it('refreshes participants through its own component when a participants-updated event is received', function () {
    config(['commenter.theme' => 'fancy']);
    onGuestMode(false);
    approvalRequired(comment: false, reply: false);

    $video = video();
    $author = user();
    createCommentsForAuthUser($author, $video);

    $component = livewire(Participants::class, ['model' => $video, 'max' => 5])
        ->assertSeeText($author->name);

    $newParticipant = user();
    createCommentsForAuthUser($newParticipant, $video);

    $component
        ->dispatch('participants-updated')
        ->assertSeeText($newParticipant->name)
        ->assertOk();
});

it('refreshes participants when a comment is created through a livewire action', function () {
    config(['commenter.theme' => 'fancy']);
    onGuestMode(false);
    approvalRequired(comment: false, reply: false);

    actAsAuth();
    $video = video();

    livewire(CreateForm::class, ['model' => $video])
        ->set('text', 'New comment')
        ->call('create')
        ->assertHasNoErrors()
        ->assertDispatched('participants-updated');
});

it('refreshes participants when a comment is updated through a livewire action', function () {
    config(['commenter.theme' => 'fancy']);
    onGuestMode(false);
    approvalRequired(comment: true, reply: false);

    $user = actAsAuth();
    $video = video();
    $comment = createCommentsForAuthUser($user, $video, data: ['approved' => true]);

    livewire(UpdateForm::class, ['comment' => $comment, 'model' => $video])
        ->set('text', 'Updated comment')
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('participants-updated');
});

it('refreshes participants when a comment is deleted through a livewire action', function () {
    config(['commenter.theme' => 'fancy']);
    onGuestMode(false);
    approvalRequired(comment: false, reply: false);

    $user = actAsAuth();
    $video = video();
    $comment = createCommentsForAuthUser($user, $video);
    $comment->replies_count = 0;

    livewire(CommentItemView::class, ['comment' => $comment, 'guestMode' => false, 'model' => $video, 'showReplyList' => false])
        ->call('delete', comment: $comment)
        ->assertDispatched('participants-updated');
});

it('refreshes participants when a reply is created through a livewire action', function () {
    config(['commenter.theme' => 'fancy']);
    onGuestMode(false);
    approvalRequired(comment: false, reply: false);

    $user = actAsAuth();
    $video = video();
    $comment = createCommentsForAuthUser($user, $video);

    livewire(ReplyForm::class, ['message' => $comment, 'relatedModel' => $video, 'guestMode' => false])
        ->call('showForm')
        ->set('text', 'New reply')
        ->call('create')
        ->assertHasNoErrors()
        ->assertDispatched('participants-updated');
});

it('refreshes participants when a reply is updated through a livewire action', function () {
    config(['commenter.theme' => 'fancy']);
    onGuestMode(false);
    approvalRequired(comment: true, reply: true);

    $user = actAsAuth();
    $video = video();
    $comment = createCommentsForAuthUser($user, $video, data: ['approved' => true]);
    $reply = createCommentRepliesForAuthMode($comment, $user, data: ['approved' => true]);

    livewire(ReplyUpdateForm::class, ['reply' => $reply, 'guestModeEnabled' => false])
        ->set('text', 'Updated reply')
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('participants-updated');
});

it('refreshes participants when a reply is deleted through a livewire action', function () {
    config(['commenter.theme' => 'fancy']);
    onGuestMode(false);
    approvalRequired(comment: false, reply: false);

    $user = actAsAuth();
    $video = video();
    $comment = createCommentsForAuthUser($user, $video);
    $reply = createCommentRepliesForAuthMode($comment, $user);

    livewire(ReplyItemView::class, ['message' => $comment, 'reply' => $reply, 'relatedModel' => $video, 'guestMode' => false])
        ->call('delete', reply: $reply)
        ->assertDispatched('participants-updated');
});

it('does not dispatch participant refreshes outside the fancy theme', function () {
    config(['commenter.theme' => 'modern']);
    onGuestMode(false);
    approvalRequired(comment: false, reply: false);

    actAsAuth();
    $video = video();

    livewire(CreateForm::class, ['model' => $video])
        ->set('text', 'New comment')
        ->call('create')
        ->assertHasNoErrors()
        ->assertNotDispatched('participants-updated');
});

it('ignores participant refresh events dispatched outside livewire requests', function () {
    config(['commenter.theme' => 'fancy']);

    $video = video();
    $comment = createCommentsForAuthUser(user(), $video);

    expect(fn () => Event::dispatch(new CommentDeleted($comment)))->not->toThrow(Throwable::class);
});

it('aggregates participants in the database instead of loading every message', function () {
    config(['commenter.theme' => 'fancy']);
    onGuestMode(false);
    approvalRequired(comment: false, reply: false);

    $video = video();
    $author = user();

    foreach (range(1, 10) as $index) {
        $comment = createCommentsForAuthUser($author, $video);
        $reply = createCommentRepliesForAuthMode($comment, $author);
        $nested = $reply->replies()->create(['text' => 'nested']);
        $author->comments()->save($nested);
    }

    DB::flushQueryLog();
    DB::enableQueryLog();

    $participants = app(AbstractQueries::class)->participants($video);

    $queries = DB::getQueryLog();
    DB::disableQueryLog();

    expect($participants)->toHaveCount(1)
        ->and(count($queries))->toBeLessThanOrEqual(2);
});

it('renders a loading placeholder for lazy loading', function () {
    $html = (new Participants())->placeholder()->render();

    expect($html)->toContain('animate-pulse');
});
