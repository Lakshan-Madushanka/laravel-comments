Commenter defines two model contracts and three default policies.

## Contracts

### CommentableContract

Implement `LakM\Commenter\Contracts\CommentableContract` on any model that can receive comments. The `LakM\Commenter\Concerns\Commentable` trait provides a complete implementation.

```php
use Illuminate\Database\Eloquent\Model;
use LakM\Commenter\Concerns\Commentable;
use LakM\Commenter\Contracts\CommentableContract;

class Post extends Model implements CommentableContract
{
    use Commentable;
}
```

The contract covers the comments relationship, guard/auth helpers, guest-mode and approval flags, comment limits, default sort queries, and permission helpers.

### CommenterContract

Implement `LakM\Commenter\Contracts\CommenterContract` on user and guest models. The `LakM\Commenter\Concerns\Commenter` trait provides the implementation.

```php
use Illuminate\Foundation\Auth\User as Authenticatable;
use LakM\Commenter\Concerns\Commenter;
use LakM\Commenter\Contracts\CommenterContract;

class User extends Authenticatable implements CommenterContract
{
    use Commenter;
}
```

The contract covers the `comments()` relationship, `name()`, `email()`, `photoUrl()`, and `profileUrl()`. Commenter's built-in `Guest` model already implements it.

`Helpers::checkCommentableModelValidity()` and `Helpers::checkCommenterModelValidity()` validate these contracts and throw `InvalidModelException` when a model does not implement the required interface.

## Policies

Policies are registered as Laravel gates from `config/commenter.php`:

```php
'permissions' => [
    'create-comment' => [CommentPolicy::class, 'create'],
    'update-comment' => [CommentPolicy::class, 'update'],
    'delete-comment' => [CommentPolicy::class, 'delete'],
    'create-reply' => [ReplyPolicy::class, 'create'],
    'update-reply' => [ReplyPolicy::class, 'update'],
    'delete-reply' => [ReplyPolicy::class, 'delete'],
    'pin-message' => [PinMessagePolicy::class, 'pin'],
],
```

### CommentPolicy

- `create()` — returns `true` by default.
- `update($user, $comment, $isGuestMode)` — checks ownership through the internal `CanManipulate` concern.
- `delete($user, $comment, $isGuestMode)` — checks ownership through `CanManipulate`.

### ReplyPolicy

Same structure as `CommentPolicy`, operating on `Reply` instances.

In **auth mode**, `CanManipulate` requires an authenticated user whose morph class and key match the message's `commenter_type` / `commenter_id`. In **guest mode**, secure guest sessions must match the secure guest's key and morph class; plain guest mode compares the message owner's `ip_address` with the current request IP.

### PinMessagePolicy

- `pin($user, $commentable, $msg)` — returns `false` by default. Override this policy or replace it in `commenter.permissions` to allow pinning. Pinning is also gated by `commenter.pin.enable_comment` and `commenter.pin.enable_reply`, checked by `Helpers::canPinMsg($commentable, $msg)`.

## Customizing policies

Replace the policy class and method in `config/commenter.php`:

```php
'permissions' => [
    'create-comment' => [App\Policies\CommentPolicy::class, 'create'],
    'update-comment' => [App\Policies\CommentPolicy::class, 'update'],
    'delete-comment' => [App\Policies\CommentPolicy::class, 'delete'],
    // ...
],
```

Your policy methods must keep the same signatures as the defaults if you reuse the `Commentable` / `Reply` helpers:

- `update(?Authenticatable $user, Comment $comment, bool $isGuestMode): bool`
- `delete(?Authenticatable $user, Comment $comment, bool $isGuestMode): bool`
- `pin(?Authenticatable $user, CommentableContract $commentable, Message $msg): bool`

For per-model behavior, you can also define `commentCanCreate(?Authenticatable $user = null)` or `commentCanEdit(Comment $comment)` on your commentable model; `Commentable::canCreateComment()`, `canEditComment()`, and `canDeleteComment()` delegate to those methods when they exist.
