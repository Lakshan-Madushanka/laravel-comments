The `Queries` service contains the read logic for comments, replies, reactions, and reaction users. Resolve it through the container using the `AbstractQueries` binding so you can swap in your own implementation.

```php
use LakM\Commenter\Abstracts\AbstractQueries;

$queries = app(AbstractQueries::class);
$queries::allRelatedComments($post, 15, \LakM\Commenter\Enums\Sort::TOP);
```

You can bind a custom query class in a service provider:

```php
use App\Support\CustomQueries;
use LakM\Commenter\Abstracts\AbstractQueries;

public function register(): void
{
    $this->app->bind(AbstractQueries::class, CustomQueries::class);
}
```

`CustomQueries` should extend `AbstractQueries` and implement its abstract methods. All query methods are static; call them on the resolved instance (`$queries::method(...)`) or directly on `LakM\Commenter\Queries` for the built-in implementation.

## Comments for a model

```php
use LakM\Commenter\Abstracts\AbstractQueries;
use LakM\Commenter\Enums\Sort;

$queries = app(AbstractQueries::class);

// Returns a LengthAwarePaginator when pagination is enabled for the model, otherwise a Collection.
$comments = $queries::allRelatedComments(
    $post,
    limit: 15,
    sortBy: Sort::TOP,
    filter: '',
);

// Fetch a specific comment with the filter pipeline applied.
$comment = $queries::relatedComment($post, $commentId, 15, Sort::LATEST);

// Fetch the pinned comment or reply, if any.
$pinned = $queries::pinnedMsg($post);
```

### Sorting

Pass any `LakM\Commenter\Enums\Sort` case as `$sortBy`:

- `Sort::TOP` — highest computed `score` first
- `Sort::LATEST` — newest first
- `Sort::OLDEST` — oldest first
- `Sort::REPLIES` — most replies first

### Filtering

The `$filter` argument supports the value `'own'` to show only the current user's or guest's messages. Leave it as an empty string to show everything.

```php
$ownComments = $queries::allRelatedComments($post, 15, Sort::LATEST, filter: 'own');
```

## Replies

```php
$replies = $queries::commentReplies(
    message: $comment,
    relatedModel: $post,
    approvalRequired: $post->approvalRequired(),
    limit: 10,
    sortBy: Sort::LATEST,
    filter: '',
);
```

Pagination is controlled by `commenter.reply.pagination.enabled` / `commenter.reply.pagination.per_page` rather than the commentable model. Pass `$approvalRequired: true` to hide unapproved replies.

## Reaction queries

```php
$users = $queries::reactedUsers($comment, 'like', 10, authMode: true);

$last = $queries::lastReactedUser($comment, 'like', authMode: true);
```

Both return `UserData` instances built from the reaction owner. `$authMode` tells the query which name column `ownerName()` should read (the configured auth user name column when `true`, the guest's `name` column when `false`).

## Counts and users

```php
$queries::guestCommentCount($post);
$queries::userCommentCount($user, $post);
$queries::userReplyCountForMessage($comment, guestMode: true, user: null);
$queries::usersCount();
$queries::usersCount(guestMode: true);

// Users whose name starts with a prefix (plus guests when in guest mode), useful for mention suggestions.
$mentions = $queries::usersStartWithName('Ja', guestMode: false, limit: 10);

// Resolve the current guest's name/email data.
$guest = $queries::guest();
```

`usersCount()` counts the configured `commenter.user_model` records and adds guest records when `$guestMode` is `true`. `usersStartWithName()` returns matching registered users in auth mode, and matching registered users plus matching guests (deduplicated by name) in guest mode. `guest()` returns cached `UserData` when available, otherwise looks up the guest for the current request IP and caches it in `AbstractQueries::$guest`.

## Building custom queries

The concrete `LakM\Commenter\Queries` class exposes two additional helpers that `AbstractQueries` does not declare:

- `Queries::applyFilters($query, $relatedModel, $sortBy, $filter)` — applies the same pipeline used by `allRelatedComments()`: ownership filter, owner reactions eager-load, commenter eager-load, reaction counts, reply counts, approval filtering, score selection for the modern theme, and sorting.
- `Queries::addCount()` — returns the `withCount` definitions for every configured reaction type (for example `likes_count`, `dislikes_count`).

```php
use LakM\Commenter\Enums\Sort;
use LakM\Commenter\ModelResolver;
use LakM\Commenter\Queries;

$query = ModelResolver::commentQuery()->isPinned();

$comments = Queries::applyFilters(
    query: $query,
    relatedModel: $post,
    sortBy: Sort::LATEST,
    filter: '',
)->get();
```
