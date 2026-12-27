# Contributing to Commenter

Thank you for considering a contribution to Commenter! Whether it's a bug report, a documentation fix, a new theme, a feature idea or a pull request, every contribution helps make the package better for everyone.

This guide covers local setup, testing and the pull request process. By participating, you agree to follow our [Code of Conduct](CODE_OF_CONDUCT.md).

## Ways to contribute

- **Report bugs** using the [bug report template](https://github.com/Lakshan-Madushanka/laravel-comments/issues/new/choose). A minimal reproduction in the [issue reproducer repository](https://github.com/Lakshan-Madushanka/commenter-issue-reproducer) gets priority.
- **Request features** using the [feature request template](https://github.com/Lakshan-Madushanka/laravel-comments/issues/new/choose), or start a [GitHub Discussion](https://github.com/Lakshan-Madushanka/laravel-comments/discussions) for open-ended ideas.
- **Improve documentation** in this repository (`docs/backend`, README, guides) or in the [documentation repository](https://github.com/Lakshan-Madushanka/laravel-comments-documentation).
- **Submit code** for open issues. Issues labelled [`good first issue`](https://github.com/Lakshan-Madushanka/laravel-comments/labels/good%20first%20issue) are a great starting point.
- **Share themes or examples** of Commenter in the wild — they help other users and inspire new features.

## Security issues

Please **do not** open a public issue for security vulnerabilities. Follow the process in [SECURITY.md](SECURITY.md) instead.

## Local development setup

### Requirements

- PHP 8.3 or newer (with the security patch level required by `composer.json`)
- [Composer](https://getcomposer.org)
- Node.js and npm (for building frontend assets)

### Installation

```bash
git clone https://github.com/Lakshan-Madushanka/laravel-comments.git
cd laravel-comments

composer install
npm install
```

Build the frontend assets when you change anything under `resources/`:

```bash
npm run build     # production build
npm run dev       # watch mode
```

Check formatting before submitting a PR:

```bash
npm run prettier:check
```

## Running tests and static analysis

Commenter uses [Pest](https://pestphp.com) for its test suite and [PHPStan](https://phpstan.org) (via Larastan) for static analysis.

```bash
# Run the full test suite
./vendor/bin/pest

# Run a single test file or filter by test name
./vendor/bin/pest tests/Livewire/CommentListTest.php
./vendor/bin/pest --filter=comment

# Run static analysis (level 5)
composer analyze
```

The CI runs Pest on PHP 8.3, 8.4, 8.5 and 8.6, and PHPStan on PHP 8.4. Please make sure your changes pass both locally before opening a pull request.

### Test guidelines

- Every bug fix should include a regression test.
- Every new feature should include tests for the main paths and edge cases.
- Livewire components are tested with `Livewire::test(...)`; see `tests/Livewire` for examples.
- Test models and fixtures live in `tests/Fixtures` and `tests/TestCase.php`.
- Avoid asserting on exact HTML where behaviour can be asserted instead, so tests remain stable across style changes.

## Code style

- Follow **PSR-12** for PHP; imports must be alphabetically ordered and unused imports removed (enforced by StyleCI — see `.styleci.yml`).
- Match the existing style in the surrounding code and keep docblocks up to date when you change public APIs.
- Frontend code under `resources/` is formatted with Prettier.

## Documentation

The backend API reference lives in `docs/backend` and is generated from the source docblocks in `src/`. Regenerate it with:

```bash
composer docs:generate
```

Do not edit generated files in `docs/backend` by hand. The user-facing guides are maintained in the [documentation repository](https://github.com/Lakshan-Madushanka/laravel-comments-documentation).

## Pull request process

1. Fork the repository and create a branch from `main` using a descriptive name, for example `feat/comment-reporting` or `fix/pinned-reply-order`.
2. Make your changes, add or update tests, and run the test suite and static analysis.
3. Use a clear, conventional commit prefix where it fits: `feat:`, `fix:`, `docs:`, `refactor:`, `test:` or `chore:`.
4. Open a pull request with a short description of the problem and the solution. Link related issues using `Closes #123` where applicable.
5. For any UI change, include before/after screenshots or a short recording.
6. Keep pull requests focused — one feature or fix per PR is easier to review and release.
7. Make sure the GitHub Actions checks pass. A maintainer will review your PR and may ask for changes.

Release notes are generated from pull request titles, so a good PR title becomes part of the public changelog.

## License

By contributing to Commenter, you agree that your contributions will be licensed under the [MIT License](LICENSE.md).
