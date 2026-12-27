Commenter ships a small backend layer that you can use without rendering any of its Blade or Livewire components. This is useful when you need to create or query comments from your own controllers, jobs, API endpoints, or Livewire components.

## Before you start

Your application still needs the standard Commenter setup:

1. Publish and configure `config/commenter.php` (or run `php artisan commenter:install`).
2. Run the published migrations.
3. Implement `CommentableContract` and use the `Commentable` trait on every model that can receive comments.
4. Implement `CommenterContract` and use the `Commenter` trait on your user model.

```php
use LakM\Commenter\Concerns\Commentable;
use LakM\Commenter\Contracts\CommentableContract;

class Post extends Model implements CommentableContract
{
    use Commentable;
}
```

```php
use LakM\Commenter\Concerns\Commenter;
use LakM\Commenter\Contracts\CommenterContract;

class User extends Model implements CommenterContract
{
    use Commenter;
}
```

## Backend layers

- **Actions** perform comment and reply mutations and dispatch lifecycle events.
- **Queries** retrieve comments, replies, reactions, and reaction users with Commenter's filtering, sorting, scoring, and pagination logic.
- **Traits** add relationships and model-level authorization helpers to your models.
- **Models & Builders** define the Eloquent models and custom query builders.
- **Events** let your application react to comment and reply changes.
- **Data objects & enums** carry message, guest, and user data between layers.
- **Contracts & policies** define the public interfaces and permission checks.
- **Reactions & secure guest mode** handle reactions and passwordless guest verification.
- **Utilities & exceptions** expose model resolution, validation rules, sanitization, and rate limiting helpers.

## Modes

Commenter runs in one of three modes:

- **Auth mode** — `commenter.guest_mode.enabled` is `false`. Comments are owned by the configured `user_model`.
- **Guest mode** — `commenter.guest_mode.enabled` is `true`. Comments are owned by the configured `guest_model` and identified by the request IP address.
- **Secure guest mode** — guest mode plus `commenter.guest_mode.secured` is `true`. Guests verify their email through a passwordless link before commenting.

Models can override guest mode for themselves with a `$guestMode` boolean property. See [Traits](traits.md) for the full list of model-level overrides.

## Model resolution

Use `ModelResolver` instead of hard-coding model classes so custom models configured in `commenter.php` are respected:

```php
use LakM\Commenter\ModelResolver;

$commentClass = ModelResolver::commentClass();   // configured commenter.model
$guestQuery = ModelResolver::guestQuery();       // configured commenter.guest_model query
$reactionQuery = ModelResolver::reactionQuery(); // configured commenter.reaction_model query
$user = ModelResolver::userModel();              // configured commenter.user_model instance
```

## Quick example

Create a comment directly with the comment action, then read comments with the query service:

```php
use LakM\Commenter\Abstracts\AbstractQueries;
use LakM\Commenter\Actions\Comment\CreateAction;
use LakM\Commenter\Data\GuestData;
use LakM\Commenter\Data\MessageData;
use LakM\Commenter\Enums\Sort;

$comment = CreateAction::execute(
    $post,
    new MessageData(text: 'Great article!'),
    new GuestData(),
);

$queries = app(AbstractQueries::class);
$comments = $queries::allRelatedComments(
    $post,
    15,
    Sort::TOP,
);
```

> **Important:** Actions perform persistence and dispatch events, but they do not validate input or authorize the current user. Use `$post->canCreateComment()`, `ValidationRules::get($post, 'create')`, and authorization helpers before calling actions from your own code.
