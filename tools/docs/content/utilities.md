These helper classes and exceptions support model resolution, validation, sanitization, rate limiting, and error handling across the package.

## ModelResolver

Use `LakM\Commenter\ModelResolver` to resolve the configured models instead of hard-coding class names. This is important when your application swaps in custom comment, reaction, guest, or user models in `config/commenter.php`.

```php
use LakM\Commenter\ModelResolver;

ModelResolver::commentClass();  // configured 'commenter.model'
ModelResolver::commentModel();  // app(commentClass()) instance
ModelResolver::commentQuery();  // new query on the configured comment model

ModelResolver::replyClass();
ModelResolver::replyModel();
ModelResolver::replyQuery();

ModelResolver::guestClass();    // configured 'commenter.guest_model'
ModelResolver::guestModel();
ModelResolver::guestQuery();

ModelResolver::reactionClass(); // configured 'commenter.reaction_model'
ModelResolver::reactionModel();
ModelResolver::reactionQuery();

ModelResolver::userClass();     // configured 'commenter.user_model'
ModelResolver::userModel();
ModelResolver::userQuery();
```

`commentQuery()` and `replyQuery()` return a `MessageBuilder`; `reactionQuery()` returns a `ReactionBuilder`.

## Helpers

`LakM\Commenter\Helpers` contains static helpers used by views, Livewire components, and your own code.

```php
use LakM\Commenter\Helpers;

Helpers::checkCommentableModelValidity($post); // true, or throws InvalidModelException
Helpers::checkCommenterModelValidity($user);   // true, or throws InvalidModelException

Helpers::isDefaultTheme();
Helpers::isGithubTheme();
Helpers::isModernTheme();

Helpers::getAuthGuard();                       // active StatefulGuard (guest guard in secure guest mode)
Helpers::canPinMsg($post, $comment);           // pin gate + pin config check
Helpers::getReactionEmoji('like');             // configured plain icon or null
Helpers::getReactionEmoji('like', true);       // configured filled icon or null
```

- `checkCommentableModelValidity()` and `checkCommenterModelValidity()` enforce the `CommentableContract` / `CommenterContract` interfaces.
- The theme helpers compare `commenter.theme` with `default`, `github`, and `modern`.
- `getAuthGuard()` returns the `guest` guard when secure guest mode is enabled, otherwise the configured `commenter.auth_guard` or Laravel's default guard.
- `canPinMsg()` checks the `pin-message` gate through `Gate::allows()` and the matching `commenter.pin.enable_comment` / `enable_reply` flag.
- `getReactionEmoji()` reads `commenter.reactions.{type}.icon.plain` or `.filled`.

## ValidationRules

`LakM\Commenter\ValidationRules::get($model, $type)` returns validation rules for a commentable model:

```php
use LakM\Commenter\ValidationRules;

$createRules = ValidationRules::get($post, 'create');
$updateRules = ValidationRules::get($post, 'update');
```

- `'create'` — requires `text`. In guest mode (without secure guest mode), `name` is required and `email` is required when `commenter.guest_mode.email_enabled` is true; both must be unique in the guests table ignoring the current request IP. In auth mode only `text` is required.
- `'update'` — requires `text`.

You can replace the built-in rule sets with static callbacks:

```php
use LakM\Commenter\ValidationRules;

ValidationRules::createCommentUsing(
    fn ($model) => ['text' => ['required', 'string', 'max:2000']]
);

ValidationRules::updateCommentUsing(
    fn ($model) => ['text' => ['required', 'string', 'max:2000']]
);
```

Callbacks receive the commentable model and must return a validation rules array. Like the action `$using` callbacks, these are static state — reset them when they are no longer needed.

## Purifier

`LakM\Commenter\Purifier::clean($value)` sanitizes user-supplied HTML so saved comments only contain a safe subset of markup.

```php
use LakM\Commenter\Purifier;

$text = Purifier::clean('<p>Hello <script>alert(1)</script><strong>world</strong></p>');
// '<p>Hello <strong>world</strong></p>'

$fields = Purifier::clean(['text' => '<b>Hi</b>', 'count' => 3]);
// ['text' => '<p><b>Hi</b></p>', 'count' => 3]
```

- Arrays are cleaned recursively; non-string values are returned unchanged.
- Allowed elements: `div`, `b`, `strong`, `i`, `em`, `u`, `a` (`href`, `title`, `target`), `ul`, `ol`, `li`, `p`, `br`, `span`, and `img` (`src`, `alt`, `width`, `height`, `title`).
- Allowed link schemes: `http`, `https`, `mailto`, `tel`; relative links and media are allowed.
- Inline-only output is wrapped in `<p>...</p>`. Empty input returns an empty string.

## GuestModeRateLimiter

`LakM\Commenter\GuestModeRateLimiter` rate-limits verification-link requests per email address using Laravel's `RateLimiter` with the key `guest-mode-verify-link:{email}`.

```php
use LakM\Commenter\GuestModeRateLimiter;

GuestModeRateLimiter::$maxAttempts = 5;
GuestModeRateLimiter::$decaySeconds = 120;

$allowed = GuestModeRateLimiter::limiter('jane@example.com');
```

`limiter($email)` returns the boolean result of `RateLimiter::attempt()`: `false` once the attempts are exhausted for the decay window. Configure this behavior through the public static properties.

## Exceptions

All exceptions live under `LakM\Commenter\Exceptions` and extend PHP's `\Exception`.

| Exception | Factory | When it is thrown |
| --- | --- | --- |
| `CommentLimitExceededException` | `make(string $modelName, ?int $limit)` | `Commentable::canCreateComment()` when the comment limit is reached. |
| `ReplyLimitExceededException` | `make(?int $limit)` | Reply form validation when the reply limit is reached. |
| `InvalidModelException` | `make(string $message)` | `Helpers` contract checks when a model does not implement the required contract. |
| `InvalidEditorIDException` | `make()` | Livewire editor setup when the editor ID is not a valid UUID. |

```php
use LakM\Commenter\Exceptions\CommentLimitExceededException;
use LakM\Commenter\Exceptions\InvalidModelException;

try {
    InvalidModelException::make('Custom validation message');
} catch (\\Throwable $e) {
    // ...
}
```
