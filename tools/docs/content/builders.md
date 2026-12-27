Commenter extends Laravel's Eloquent builder with two custom builders. Both are returned automatically by the corresponding model's `query()` method, so you normally do not instantiate them yourself.

## MessageBuilder

`Comment` and `Reply` (through `Message`) return `LakM\Commenter\Builders\MessageBuilder`. It adds helpers for approval, ownership, pinning, and eager-loading viewer reactions.

```php
use LakM\Commenter\ModelResolver;

$comments = ModelResolver::commentQuery()
    ->approved()
    ->isPinned()
    ->withOwnerReactions($post)
    ->get();
```

### Approval

- `approved()` — shorthand for `where('approved', true)`.
- `checkApproval($relatedModel)` — adds the approved constraint only when `$relatedModel->approvalRequired()` is `true`.

### Ownership filters

- `currentUserFilter($relatedModel, $filter)` — applies the `own` filter. In guest mode it calls `currentGuest()`; in auth mode it calls `currentUser($relatedModel->getAuthUser())`.
- `currentUser($user)` — messages authored by the given user.
- `currentGuest()` — messages authored by the current guest. In secure guest mode it matches the logged-in secure guest; otherwise it matches the guest record for the current request IP.
- `guest()` — all messages authored by any guest.

### Other helpers

- `withOwnerReactions($relatedModel)` — eager-loads `ownerReactions` filtered for auth or guest mode based on the model.
- `isPinned()` — only pinned messages.

The PHPDoc declares `whereApproved(bool $value)` and `whereType(string $value)` as magic methods forwarded to Eloquent's `where*` dynamic methods.

## ReactionBuilder

`Reaction` returns `LakM\Commenter\Builders\ReactionBuilder`. It adds viewer mode helpers and forwards `whereApproved` / `whereType`.

```php
use LakM\Commenter\ModelResolver;

$guestReaction = ModelResolver::reactionQuery()
    ->whereType('like')
    ->guestMode()
    ->first();

$authReactions = ModelResolver::reactionQuery()
    ->checkMode(authMode: true)
    ->get();
```

- `checkMode(bool $authMode)` — calls `authMode()` when `true`, otherwise `guestMode()`.
- `authMode()` — reactions whose owner is the currently authenticated user.
- `guestMode()` — reactions whose owner is the secure guest (when secure guest mode is enabled) or the guest for the current request IP.

> **Note:** `authMode()` reads the default Laravel auth guard (`Auth::user()`), while `guestMode()` reads the guest model matching the current request. Use these helpers inside an authenticated request or pass explicit owner conditions for background jobs.
