These data transfer objects carry input between your application and Commenter's actions, views, and Livewire components. All three are `final` classes that implement Livewire's `Wireable` and can be serialized through Livewire's request lifecycle. `MessageData` and `GuestData` also implement Laravel's `Arrayable`.

## MessageData

Carries a message body plus optional guest identity fields.

```php
use LakM\Commenter\Data\MessageData;

// Auth mode: only text is needed.
$data = new MessageData(text: 'Great article!');

// Guest mode: add the guest's display name and email.
$guestMessage = new MessageData(
    text: 'Great article!',
    name: 'Jane Doe',
    email: 'jane@example.com',
);
```

- `text` — message body (required).
- `name`, `email` — optional guest identity fields.
- `ip_address` — defaults to `request()->ip()` when omitted.
- `fromArray($data)` — builds from an array; `name` and `email` fall back to `''`, and `ip_address` is always the current request IP.
- `toArray()` — returns `text`, `name`, `email`, and `ip_address`.
- `toLivewire()` / `fromLivewire()` — Livewire serialization hooks.

## GuestData

Carries guest identity and IP address for guest-mode actions.

```php
use LakM\Commenter\Data\GuestData;

$guestData = new GuestData(
    name: 'Jane Doe',
    email: 'jane@example.com',
);
```

- `name`, `email`, `ip_address` — all optional; `ip_address` defaults to `request()->ip()`.
- `fromArray($data)` — `name` and `email` fall back to `''`; `ip_address` is the current request IP.
- `toArray()` — returns `name`, `email`, and `ip_address`.
- `toLivewire()` / `fromLivewire()` — Livewire serialization hooks.

## UserData

Read-only projection of a commenter returned by query helpers and mention search.

```php
use LakM\Commenter\Data\UserData;

$user = new UserData(name: 'Jane Doe', email: 'jane@example.com', photo: 'https://example.com/avatar.jpg');
```

- `name` — display name (required parameter, may be `null`).
- `email`, `photo` — optional email and photo URL.
- `toLivewire()` / `fromLivewire()` — Livewire serialization hooks.

`Queries::reactedUsers()`, `Queries::lastReactedUser()`, `Queries::usersStartWithName()`, and `Queries::guest()` return `UserData` instances.

## Sort enum

`LakM\Commenter\Enums\Sort` is a string-backed enum accepted by query methods and sort configuration.

```php
use LakM\Commenter\Enums\Sort;

$defaultSort = Sort::TOP;      // 'top' — highest computed score
$newestFirst = Sort::LATEST;   // 'latest'
$oldestFirst = Sort::OLDEST;   // 'oldest'
$mostReplies = Sort::REPLIES;  // 'replies'

$post->getCommentsSortOrder(); // returns a Sort case
```

| Case | Value | Behavior |
| --- | --- | --- |
| `TOP` | `top` | Orders by computed `score` descending. |
| `LATEST` | `latest` | Orders newest first. |
| `OLDEST` | `oldest` | Orders oldest first. |
| `REPLIES` | `replies` | Orders by reply count descending. |

Use `Sort` cases wherever config expects a sort order (`commenter.default_sort`, `commenter.reply.default_sort`) or when passing `$sortBy` to `Queries` methods.
