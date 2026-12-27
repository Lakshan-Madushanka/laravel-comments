Commenter uses two main model traits plus smaller helper concerns.

## Commentable

Add `LakM\Commenter\Concerns\Commentable` and implement `LakM\Commenter\Contracts\CommentableContract` on models that can receive comments.

```php
use LakM\Commenter\Concerns\Commentable;
use LakM\Commenter\Contracts\CommentableContract;

class Post extends Model implements CommentableContract
{
    use Commentable;
}
```

The trait adds:

- `comments()` — a `MorphMany` relationship to the configured comment model.
- `authCheck()`, `getAuthGuard()`, `getAuthUser()` — guard and user resolution.
- `canCreateComment()`, `canEditComment()`, `canDeleteComment()` — permission checks wired to Commenter gates.
- `guestModeEnabled()`, `approvalRequired()`, `paginationEnabled()` — behavior flags.
- `limitExceeded()`, `checkLimitForGuest()`, `checkLimitForAuthUser()`, `getCommentLimit()` — comment limit checks.
- `getCommentsSortOrder()`, `getRepliesSortOrder()` — default sort order resolution.

### Per-model overrides

Declare these properties on your model to override configuration for that model only:

```php
class Post extends Model implements CommentableContract
{
    use Commentable;

    public bool $guestMode = false;
    public ?int $commentLimit = 5;
    public bool $approvalRequired = true;
    public ?\LakM\Commenter\Enums\Sort $commmentsSortOrder = \LakM\Commenter\Enums\Sort::LATEST;
    public ?\LakM\Commenter\Enums\Sort $repliesSortOrder = \LakM\Commenter\Enums\Sort::OLDEST;
}
```

> **Note:** The property name for the comments sort order is spelled `$commmentsSortOrder` (with three `m`s) to match the trait implementation.

You can also define these hook methods on your model to customize permission checks:

- `commentCanCreate(?Authenticatable $user = null): bool`
- `commentCanEdit(Comment $comment): bool`

When present, the trait delegates `canCreateComment()` to `commentCanCreate()` and `canEditComment()` / `canDeleteComment()` to `commentCanEdit()`.

### Comment limits

`commenter.limit` sets the default limit (`null` means unlimited). The `commentLimit` property overrides it per model. When a limit is reached, `canCreateComment()` throws `CommentLimitExceededException`.

## Commenter

Add `LakM\Commenter\Concerns\Commenter` and implement `LakM\Commenter\Contracts\CommenterContract` on your user model. The guest model also uses this trait.

```php
use LakM\Commenter\Concerns\Commenter;
use LakM\Commenter\Contracts\CommenterContract;

class User extends Model implements CommenterContract
{
    use Commenter;
}
```

The trait adds:

- `comments()` — a `MorphMany` relationship to the configured comment model.
- `name()`, `email()` — read from `commenter.user_name_column` and `commenter.user_email_column`.
- `photoUrl()` — resolves the profile photo through `HasProfilePhoto`.
- `profileUrl()` — reads the configured `commenter.profile_url_column` if set.
- Relationships/reaction helpers from `HasProfilePhoto` and `HasReactions`.

```php
$user->name();
$user->email();
$user->photoUrl();
$user->profileUrl();
```

## Helper traits

- `LakM\Commenter\Models\Concerns\HasOwner` — adds `ownerName(bool $isAuthMode)` used by messages and reactions to resolve the owner display name, with `commenter.replace_null_name` as fallback.
- `LakM\Commenter\Models\Concerns\HasProfilePhoto` — adds `ownerPhotoUrl()`, which reads `commenter.profile_photo.url_column`, then the configured default URL, then Gravatar.
- `LakM\Commenter\Models\Concerns\HasReactions` — adds `reactions()` (a `MorphMany` relationship) to models that can own reactions.
