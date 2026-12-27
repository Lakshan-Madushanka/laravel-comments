Commenter ships a reaction manager with built-in `like` and `dislike` handlers, a generic toggle handler for custom reaction types, and a secure guest mode layer for passwordless guest comments. Reaction data is stored in the configured `commenter.reaction_model`.

## ReactionManager

`LakM\Commenter\Reactions\ReactionManager::handle()` dispatches to the handler for a reaction type:

```php
use LakM\Commenter\Reactions\ReactionManager;

$manager = app(ReactionManager::class);

// Auth mode — pass the authenticated user's key as $authId.
$manager->handle('like', $comment, authMode: true, authId: auth()->id());

// Guest mode — $authId is ignored; the handler resolves the current guest.
$manager->handle('like', $comment, authMode: false, authId: null);
```

- `'like'` uses `Like`
- `'dislike'` uses `Dislike`
- any other type uses the generic `Reaction` handler

`handle()` returns the boolean result of the handler (`?bool` in the docblock). All handlers wrap their work in a database transaction. Handlers work with both comments and replies because replies share the messages table.

### Like & Dislike

- `Like::handle()` removes an existing `dislike`, then either removes the existing `like` or creates a new one. Calling it twice toggles the like off.
- `Dislike::handle()` removes an existing `like`, then either removes the existing `dislike` or creates a new one.

### Generic Reaction

`Reaction::handle()` toggles the given `$type` for the current owner: it deletes an existing reaction of the same type, otherwise creates it. Custom types configured under `commenter.reactions` (for example `happy`, `love`, `sad`) use this handler and do not remove other reaction types.

### ReactionContract

`Like`, `Dislike`, and `Reaction` extend `ReactionContract`, which exposes:

- `createReaction()` — persists a `Reaction` for the message and current owner.
- `reactionBuilder()` — returns the message's `ReactionBuilder` query for the current owner.

You can extend `ReactionContract` and call these helpers to build custom reaction handlers.

### Displaying reactions

Reaction counts for configured types are added by `Queries::allRelatedComments()` through `Queries::addCount()`, which creates `{type}s_count` attributes (for example `likes_count`, `dislikes_count`) using Eloquent's `withCount`. Use `Queries::reactedUsers()` or `Queries::lastReactedUser()` to get `UserData` for users who reacted to a message. See [Queries](queries.md) and [Models](models.md) for the `reactions()` and `ownerReactions()` relations.

## Secure guest mode

Secure guest mode requires guests to verify their email through a passwordless link before participating. Enable it in `config/commenter.php`:

```php
'guest_mode' => [
    'enabled' => true,
    'email_enabled' => true,
    'secured' => true,
],
```

When enabled, `CommenterServiceProvider` registers a `guest` session guard backed by the configured guest model, and `Commenter` switches to that guard for guest visibility.

### Facade API

Use `LakM\Commenter\Facades\SecureGuestMode`, which proxies `SecureGuestModeManager`:

```php
use LakM\Commenter\Facades\SecureGuestMode;

SecureGuestMode::enabled();   // is commenter.guest_mode.secured true?
SecureGuestMode::allowed();   // true unless secure mode is enabled and nobody is logged in
SecureGuestMode::user();      // current Guest or null
SecureGuestMode::logOut();    // log out and invalidate the session
```

### Sending verification links

```php
use LakM\Commenter\Facades\SecureGuestMode;

if (!SecureGuestMode::limitLinkSending($email)) {
    $seconds = SecureGuestMode::availableIn($email);
    abort(429, "Please wait {$seconds} seconds before requesting another link.");
}

SecureGuestMode::sendLink(
    name: 'Jane Doe',
    email: 'jane@example.com',
    redirectUrl: route('posts.show', $post),
);
```

- `createGuest($name, $email)` — creates or updates the guest record by email.
- `sendLink($name, $email, $redirectUrl)` — creates/updates the guest, generates a NoPass link routed to the `verify-guest` route with `mail` and `redirect_url` parameters, and sends the `VerifyLinkGenerated` notification.
- `limitLinkSending($email)` — consumes an attempt from the rate limiter keyed by email.
- `availableIn($email)` — seconds remaining before another link can be sent.
- `GuestModeRateLimiter` (in [Utilities](utilities.md)) controls `$maxAttempts` (default `3`) and `$decaySeconds` (default `60`).

### Verification route

Commenter registers `GET /verify-guest` (named `verify-guest`). The route's controller calls `VerifyGuestAction::execute($request)`, logs valid guests into the `guest` guard, regenerates the session, and redirects to `redirect_url` with `?verified=1`. Invalid links abort with `403`.
