# Documentation of the changes

## 5.0.0 - 2027-01-02

### What's Changed

* feat: add fancy theme with participants support by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/216
* refactor: use CSS variables for configurable colors by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/217
* refactor: add semantic CSS skins for repeated UI by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/218
* Refactor themes into dedicated definition files by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/219
* fix: responsive comment header and reaction hover scrollbars by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/220
* feat: enhance mention list and reaction modal UI by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/221
* feat: redesign fancy reaction bar as glass toolbar by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/224
* fix: show pin option on comments and replies not owned by user by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/225
* Fix: Fancy reaction popup alignment by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/226
* Fix: Syntax highlighting not working by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/227
* Fix: syntax highlighting not working after pinning and unpinnig messages by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/229
* fix: center pin message dialog, fix screen lock, and redesign confirm modal by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/228
* Fix share button positioning, copy URL handling, and popup design by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/230
* fix: handle missing email in profile photo URL by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/231
* Apply fixes from StyleCI by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/232

### Breaking Changes

* **New theme system**: Theme styles are moved into dedicated theme definition files and views are rendered through a `$theme` object. Published views and custom themes must be updated or republished.
* **`AbstractQueries` contract**: `LakM\Commenter\Abstracts\AbstractQueries` now has a new abstract method:
  ```php
  public static function participants(Model $relatedModel): Collection;
  ```
  Custom query classes extending `AbstractQueries` must implement this method.
* **Published assets**: The CSS and JavaScript assets have been updated and rely on new CSS variables and the new `x-highlight` Alpine directive. Republish compiled assets (`commenter-assets`) and raw assets (`commenter-raw-assets`).
* **Confirm modal**: `<x-commenter::confirm-modal>` no longer dispatches the `action-confirmed` and `action-cancelled` events on button clicks. It now calls `confirmAction()` and `cancelAction()` from the parent Alpine scope when available, or simply closes the modal.
* **User model contract**: `ModelResolver::userModel()` now enforces the `LakM\Commenter\Contracts\CommenterContract` return type. The configured `commenter.user_model` must implement `CommenterContract`.
* **View composer**: A view composer for `components.*` views injects a `$theme` variable. Custom component views under `resources/views/components` that use `$theme` should rename the variable to avoid it being overwritten.

### Behavior Changes

* **Profile photos**: `ownerPhotoUrl()` no longer throws when the owner has no email address; it falls back to a Gravatar URL generated from an empty email and checks the configured email column first.
* **HTML sanitization**: The sanitizer now preserves additional Quill elements and attributes (`s`, `code`, `pre`, `blockquote`, headings, `class`, `data-language`). Class attributes are limited to `link`, `ql-*`, `hljs*`, and `language-*` classes; other classes are removed.
* **Comment scores**: Comment queries now always include the `score` value, regardless of the active theme.

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/4.1.5...5.0.0

## 4.1.5 - 2026-12-27

### What's Changed

* fix: support Laravel 13 and PHP 8.6 by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/211
* fix: require PHP releases with December 2026 security fixes by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/213
* feat: add backend documentation generator and deploy workflow by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/214
* chore(deps): bump source-map-js from 1.2.1 to 1.3.0 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/212
* chore(deps): bump moment from 2.30.1 to 2.31.0 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/206
* chore(deps-dev): bump vite from 8.3.0 to 8.4.4 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/210
* chore(deps): bump tar and @tailwindcss/postcss by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/208
* Apply fixes from StyleCI by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/215

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/4.1.4...4.1.5

## 4.1.4 - 2026-09-16

### What's Changed

* chore(deps-dev): bump postcss from 8.5.6 to 8.5.25 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/203
* chore(deps-dev): bump tar from 7.5.11 to 7.5.22 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/202

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/4.1.3...4.1.4

## 4.1.3 - 2026-04-22

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/4.1.2...4.1.3

## 4.1.2 - 2026-04-20

### What's Changed

* feat: laravel 13 support by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/198
* chore(deps-dev): bump vite from 7.1.12 to 7.3.2 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/196
* chore(deps): bump lodash-es from 4.17.23 to 4.18.1 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/195
* chore(deps): bump picomatch by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/194
* chore(deps-dev): bump tar from 7.5.9 to 7.5.11 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/192

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/4.1.1...4.1.2

## 4.1.1 - 2026-02-26

### What's Changed

* fix: styles of showing reacted users when hover by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/190

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/4.1.0...4.1.1

## 4.1.0 - 2026-02-26

### What's Changed

### Drop Support:

- PHP v8.1 & v8.2 support
- Livewire v3 support
- Laravel framework v10 support

### Add Support:

- Livewire v4

### Features & Fixes:

* fix: migration are published in wrong order by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/181
* Feat/upgrade by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/182
* Fix: Not showing single thread by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/184
* fix: unpin message functionality not working by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/185
* Fix: Invalid snapshot issue by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/186
* Fix: Share button drilling by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/187
* Fix: Vite manifest generating absolute paths by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/188
* Apply fixes from StyleCI by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/189
* chore(deps-dev): bump tar from 7.5.6 to 7.5.9 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/180
* chore(deps): bump rollup from 4.52.5 to 4.59.0 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/183
* chore(deps): bump lodash-es from 4.17.21 to 4.17.23 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/177

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/4.0.2...4.1.0

## 4.0.2 - 2026-01-21

### What's Changed

* Fix: Throwing missing attribute exceptions by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/174
* Fix some style issues by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/175
* chore(deps-dev): bump tar from 7.5.2 to 7.5.3 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/173
* chore(deps-dev): bump tar from 7.5.3 to 7.5.6 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/176

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/4.0.1...4.0.2

## 4.0.1 - 2026-01-06

### What's Changed

* chore(deps-dev): bump tar from 7.5.1 to 7.5.2 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/165
* fix: timeout issue in asset building phrase by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/170

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/4.0.0...4.0.1

## 4.0.0 - 2025-10-27

### What's Changed

* chore(deps-dev): bump vite from 6.3.4 to 6.3.6 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/153
* Feat: Pin comments/replies by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/157
* Upgrade: Tailwing css to v4 by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/158
* Fix: fix & improve some design issues by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/159
* design: improve design & fix some design related issues by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/160
* Apply fixes from StyleCI by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/161
* chore(deps-dev): bump vite from 6.3.4 to 6.4.1 by @dependabot\[bot\] in https://github.com/Lakshan-Madushanka/laravel-comments/pull/162
* dependencies(npm): upgrade vite & laravel-vite-plugin by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/163
* dependencies(npm): quill to ^2.0.0 stable by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/164

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/3.0.5...4.0.0

## 3.0.5 - 2025-07-28

### What's Changed

* Fix/binding by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/152

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/3.0.4...3.0.5

## 3.0.4 - 2025-07-28

### What's Changed

* Feat: Ability to disable lazy loading by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/151

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/3.0.3...3.0.4

## 3.0.3 - 2025-07-22

### What's Changed

* feat: add commentable relationship in Reply.php by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/148
* Security: update livewire version to ^3.6.4 to refrain from Livewire remote command execution during property update hydration by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/149

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/3.0.2...3.0.3

## 3.0.2 - 2025-07-03

### What's Changed

* fix: Undefined array key commenter #142 by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/144
* fix: not loading published views #143 by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/145

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/3.0.1...3.0.2

## 3.0.1 - 2025-07-02

### What's Changed

* fix: failing install command by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/140

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/3.0.0...3.0.1

## 2.3.0 - 2025-03-06

### What's Changed

* Update dev dependencies to compatible with Laravel 12 by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/105
* Feat: reference link to a single comment (share) by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/106
* Apply fixes from StyleCI by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/107

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.2.10...2.3.0

## 2.2.10 - 2025-02-26

### What's Changed

* Add RTL support by @zvizvi in https://github.com/Lakshan-Madushanka/laravel-comments/pull/99
* chore: update to laravel v12 by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/102
* Bump esbuild, laravel-vite-plugin and vite by @dependabot in https://github.com/Lakshan-Madushanka/laravel-comments/pull/103

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.2.9...2.2.10

## 2.2.9 - 2025-02-19

### What's Changed

* Feature: Configurable Placeholder Count in Comments by @zvizvi in https://github.com/Lakshan-Madushanka/laravel-comments/pull/93
* Replace graham-campbell/security with mews/purifier by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/97
* Apply fixes from StyleCI by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/98

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.2.8...2.2.9

## 2.2.8 - 2025-02-08

### What's Changed

* Official PHP 8.4 support by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/95

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.2.7...2.2.8

## 2.2.7 - 2025-02-06

### What's Changed

* fix: assets directives(@commentsScripts and @commentsStyles) render the same assets by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/91
* Fix a few styles issues by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/92
* Add title attribute to display exact date-time by @zvizvi in https://github.com/Lakshan-Madushanka/laravel-comments/pull/89
* Adding missing localizations by @zvizvi in https://github.com/Lakshan-Madushanka/laravel-comments/pull/88

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.2.6...2.2.7

## 2.2.6 - 2025-02-02

### What's Changed

* fix: The Profile URL points to the current user profile for all comments by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/86
* Add missing localization to Blade component strings by @viktorruskai in https://github.com/Lakshan-Madushanka/laravel-comments/pull/84
* Apply fixes from StyleCI by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/87

### New Contributors

* @viktorruskai made their first contribution in https://github.com/Lakshan-Madushanka/laravel-comments/pull/84

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.2.5...2.2.6

## 2.2.5 - 2025-01-22

### What's Changed

* fix(setup command): ProcessTimedOutException by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/80

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.2.4...2.2.5

## 2.2.4 - 2025-01-22

### What's Changed

* Bump nanoid from 3.3.7 to 3.3.8 by @dependabot in https://github.com/Lakshan-Madushanka/laravel-comments/pull/67
* Bump rollup from 4.13.2 to 4.22.4 by @dependabot in https://github.com/Lakshan-Madushanka/laravel-comments/pull/38
* Bump vite from 5.4.6 to 5.4.14 by @dependabot in https://github.com/Lakshan-Madushanka/laravel-comments/pull/79

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.2.3...2.2.4

## 2.2.3 - 2025-01-22

### What's Changed

* fix(style): flaky loading indicators by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/78

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.2.2...2.2.3

## 2.2.2 - 2025-01-15

### What's Changed

* Fix replies default_sort bug by @zvizvi in https://github.com/Lakshan-Madushanka/laravel-comments/pull/76

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.2.1...2.2.2

## 2.2.1 - 2025-01-14

### What's Changed

* Bug fix: add missing parameter by @zvizvi in https://github.com/Lakshan-Madushanka/laravel-comments/pull/75

### New Contributors

* @zvizvi made their first contribution in https://github.com/Lakshan-Madushanka/laravel-comments/pull/75

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.2.0...2.2.1

## 2.2.0 - 2025-01-11

### What's Changed

* Add assets build phrase to install command and improve dark mode support by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/71
* Apply fixes from StyleCI by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/72

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.1.1...2.2.0

## 2.1.1 - 2025-01-10

### What's Changed

* Fix: Loading skeleton not showing and comments' list margin issues by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/70

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.1.0...2.1.1

## 2.1.0 - 2024-12-21

### What's Changed

* This will add a modern theme by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/64

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.0.11...2.1.0

## 2.0.11 - 2024-12-11

### What's Changed

* Handle nullable names by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/66

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.0.10...2.0.11

## 2.0.10 - 2024-12-01

### What's Changed

* Fix loading state indicator styles overriding issue by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/63

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.0.9...2.0.10

## 2.0.9 - 2024-11-23

### What's Changed

* \[Fix\]: Error throws when uuid/ulid is used by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/58

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.0.8...2.0.9

## 2.0.8 - 2024-11-21

### What's Changed

* \[Fix\]: Cannot resolve comments table when custom model is used by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/57

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.0.7...2.0.8

## 2.0.7 - 2024-11-17

### What's Changed

* \[Design\]: Add missing class prefix by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/56

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.0.6...2.0.7

## 2.0.6 - 2024-11-16

### What's Changed

* \[Fix\]: Comments' sort by top algorithm throws SQLSTATE(42703) error in pgsql by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/52
* Apply fixes from StyleCI by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/54

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.0.5...2.0.6

## 2.0.4 - 2024-10-22

### What's Changed

* Fix showing logout when secure guest mode disabled by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/46

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.0.3...2.0.4

## 2.0.3 - 2024-10-01

### What's Changed

* Fix guests table migration stub by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/43

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.0.2...2.0.3

## 2.0.2 - 2024-10-01

### What's Changed

* Bump vite from 5.2.7 to 5.4.6 by @dependabot in https://github.com/Lakshan-Madushanka/laravel-comments/pull/29
* Fix #41, issue of dropping redundant columns in comments table by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/42

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.0.1...2.0.2

## 2.0.1 - 2024-09-24

### What's Changed

* Update UPGRADE.md by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/39

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.0.0...2.0.1

## 1.5.2 - 2024-09-24

### What's Changed

* Fix: v2 upgrade command related issues.

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.5.1...1.5.2

## 1.5.1 - 2024-09-23

### What's Changed

* Fix CHANGELOG.md by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/35

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.5.0...1.5.1

## 1.5.0 - 2024-09-21

* Command for a seamless upgrade to v2 by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/32
* Apply fixes from StyleCI by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/33
* Fix static analysis by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/34

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.4.5...1.5.0

## 1.4.5 - 2024-09-10

What's Changed

- \[v1\] Fix: Quill editor not working after disabling toolbar #26 from [#204d0e8](https://github.com/Lakshan-Madushanka/laravel-comments/commit/204d0e83284777498467c3546ce7a7b55a0ad62c)

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.4.4...1.4.5

## 1.4.4 - 2024-09-02

### What's Changed

* Bug Fixing by @Lakshan-Madushanka in https://github.com/Lakshan-Madushanka/laravel-comments/pull/17

**Full Changelog**: https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.4.3...1.4.4

## 1.4.3 - 2024-08-29

- Fix #15 by @Lakshan-Madushanka in #16
- [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.4.2...1.4.3)

## 1.4.2 - 2024-08-22

- Fix: Initial navigation to comment form [09aa24f](https://github.com/Lakshan-Madushanka/laravel-comments/commit/09aa24f587bb2d1e8f9e5c4c4a79d219fe3d25ad)
- Suggest admin panel in `composer.json` [d9bcc73](https://github.com/Lakshan-Madushanka/laravel-comments/commit/d9bcc73b0753d0e97f36eb21e5d38c9313423941)
- [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.4.1...1.4.2)

## 1.4.1 - 2024-08-22

- Fix: `editorId` accessed before initialization issue in ReplyForm [fea8b23](https://github.com/Lakshan-Madushanka/laravel-comments/commit/fea8b23d8a7afbd6de9178d1604b97d2bb4e08ca)
- [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.4.0...1.4.1)

## 1.4.0 - 2024-08-20

- Ability to define default sort order of comment list [#8d7989a](https://github.com/Lakshan-Madushanka/laravel-comments/commit/8d7989a18ddf01fb2c2b2b5cbce1f6e22232b7ad)
- Ability to define default sort order of reply list [#f00be43](https://github.com/Lakshan-Madushanka/laravel-comments/commit/f00be4314ffcdd3eb3f7ab59368de56eab54b06f)
- [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.3.1...1.4.0)

## 1.3.1 - 2024-08-17

- `Queries` bind to the `AbstractQueries` [6caeaa6](https://github.com/Lakshan-Madushanka/laravel-comments/commit/6caeaa62fc189b337cfe40c0b70d77de532bf579)
- Fix reply filters not highlighting correctly [00cd27d](https://github.com/Lakshan-Madushanka/laravel-comments/commit/00cd27dbf0152b7d5856999b240e06e7b7d3f1cb)
- Fix editor not clearing after reply is created [f063502](https://github.com/Lakshan-Madushanka/laravel-comments/commit/f063502243efe3394f4c0b0104900c1ba306fcf1)
- Fix comment filters not highlighting correctly [0d0f5b2](https://github.com/Lakshan-Madushanka/laravel-comments/commit/0d0f5b201e1f8c7d8318c24927f6374d47e02e1f)
- [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.3.0...1.3.1)

## 1.3.0 - 2024-08-09

- Feature: Add a new theme and allow users to choose their preferred one.
- Update Livewire requirement to ^3.5
- Fix GitHub workflows
- Fix tests failing due to lazy loading components.
- [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.2.0...1.3.0)

## 1.2.0 - 2024-08-08

- Enhance page loading speed by making livewire components load lazily.
- [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.1.0...1.2.0)

## 1.1.0 - 2024-07-31

* Add a feature to enable display of a confirmation dialog before visiting a link.
* Fix the issue with the reply-created event not working.
* [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.0.2...1.1.0)

## 1.0.2 - 2024-07-31

- UI/UX improvement
  
- Following renaming
  
  * `src/Model.php`  -> `src/ModelResolver.php`
  * `src/Model.php`  ->  `src/ModelResolver.php`
  
- Fix commenter model example by @phpfour in https://github.com/Lakshan-Madushanka/laravel-comments/pull/10 and address some other bugs in README.md.
  

### New Contributors

- @phpfour made their first contribution in https://github.com/Lakshan-Madushanka/laravel-comments/pull/10
- [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.0.1...1.0.2)

## 1.0.1 - 2024-07-11

- Improve mobile responsiveness and design.
- [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.0.0...1.0.1)

## 1.0.0 - 2024-07-10

First Stable Release

## 3.0.0-beta - 2024-06-26

- Introduce CommentableContract and CommenterContract interfaces for more type supports.
- Minimize n+1 issues.
- Make user name and email columns configurable.
- Bump braces from 3.0.2 to 3.0.3 by @dependabot in #4
- Apply fixes from StyleCI in #5
- Fix issues reported by larastan.
- [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments/compare/2.0.0-beta...3.0.0-beta)

## 2.0.0-beta - 2024-06-23

- [Full Changelog](https://github.com/Lakshan-Madushanka/laravel-comments/compare/1.0.0-beta...2.0.0-beta)

## 1.0.0-beta - 2024-06-15

- Beta release
