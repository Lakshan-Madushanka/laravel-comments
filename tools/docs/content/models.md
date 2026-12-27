Commenter ships five models. Resolve them through `LakM\Commenter\ModelResolver` or the configuration keys below so custom models are respected.

| Model | Config key | Default | Notes |
| --- | --- | --- | --- |
| `Message` | — | `LakM\Commenter\Models\Message` | Base class for comments and replies |
| `Comment` | `commenter.model` | `LakM\Commenter\Models\Comment` | Must extend `Comment` |
| `Reply` | — | `LakM\Commenter\Models\Reply` | Stored in the same table as comments via `reply_id` / `reply_type` |
| `Reaction` | `commenter.reaction_model` | `LakM\Commenter\Models\Reaction` | Must extend `Reaction` |
| `Guest` | `commenter.guest_model` | `LakM\Commenter\Models\Guest` | Must extend `Guest`; implements `CommenterContract` |
| `User` | `commenter.user_model` | `App\Models\User` | Must implement `CommenterContract` |

## Custom models

Create a subclass and update `config/commenter.php`:

```php
// app/Models/Comment.php
namespace App\Models;

use LakM\Commenter\Models\Comment as BaseComment;

class Comment extends BaseComment
{
    //
}
```

```php
// config/commenter.php
'model' => App\Models\Comment::class,
'reaction_model' => App\Models\Reaction::class,
'guest_model' => App\Models\Guest::class,
'user_model' => App\Models\User::class,
```

## Message (base model)

`Message` holds shared message behavior:

- `getTable()` resolves the table from the configured comment model.
- Casts `approved` and `is_pinned` to booleans.
- `commenter()` — `MorphTo` owner (user or guest).
- `replies()` — `MorphMany` replies.
- `reactions()`, `ownerReactions()` — `HasMany` reactions.
- `repliesCount` scope — adds a `replies_count` subquery.
- `isEdited()` — compares `created_at` and `updated_at`.
- Uses `MessageBuilder` through `newEloquentBuilder()`.

## Comment

`Comment` extends `Message` and represents a top-level comment.

- `commentable()` — the model that owns the comment.
- `replyReactions()` — reactions on the comment's replies.
- `addScore` scope — adds a computed `score` column based on reactions, replies, and dislikes.
- Fillable: `text`, `commenter_type`, `commenter_id`, `approved`.

```php
use LakM\Commenter\Models\Comment;

$comments = Comment::query()
    ->addScore()
    ->withCount('replies')
    ->latest()
    ->get();
```

## Reply

`Reply` extends `Message` and is stored in the same table using the `reply` morph columns.

- `comment()` — the parent comment (`belongsTo` via `reply_id`).
- `commentable()` — the model the reply belongs to via the `reply` morph.
- Fillable: `commenter_type`, `commenter_id`, `text`, `approved`, `reply_id`.

```php
$reply->comment;       // parent Comment
$comment->replies;     // collection of Reply models
```

## Reaction

`Reaction` stores a single reaction record.

- `owner()` — `MorphTo` owner (user or guest).
- `user()` — `BelongsTo` the configured user model.
- Fillable: `comment_id`, `type`, `owner_id`, `owner_type`.
- Uses `ReactionBuilder` through `newEloquentBuilder()`.

## Guest

`Guest` extends Laravel's authenticatable user model and implements `CommenterContract`.

- Uses the `Commenter` trait, so `comments()`, `name()`, `email()`, `photoUrl()`, and related helpers are available.
- `createOrUpdate` scope creates or updates a guest for the current request IP from `GuestData`.
- Fillable: `name`, `email`, `ip_address`.

## Database columns

The published migrations create:

- `comments` table: `text`, `approved`, `is_pinned`, `commentable_type` / `commentable_id`, `commenter_type` / `commenter_id`, `reply_type` / `reply_id`, timestamps.
- `reactions` table: `type`, `comment_id`, `owner_type` / `owner_id`, timestamps.
- `guests` table: `name`, `email`, `ip_address`, timestamps.

Check the migration stubs in `database/migrations` for the exact schema and indexes.
