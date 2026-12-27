<div align="center">

**[Documentation](https://lakm.gitbook.io/commenter)** |
**[Overview](#overview)** |
**[Key Features](#key-features)** |
**[Why Commenter](#why-commenter)** |
**[Quick Start](#quick-start)** |
**[Themes](#themes)** |
**[Demo](#demo)** |
**[Roadmap](#roadmap)** |
**[Contributing](#contributing)** |
**[Sponsor](#sponsor-this-project)**

![Commenter for Laravel](./art/commenter_poster.svg)

**Everything you need for your commenting system**

A feature-rich, self-hosted commenting package for Laravel with a modern Livewire UI and an optional admin panel. 😍

[![Laravel](https://img.shields.io/badge/laravel-%5E11.0%20%7C%20%5E12.0%20%7C%20%5E13.0-red)](https://laravel.com)
[![PHP](https://img.shields.io/badge/php-%5E8.3-777BB4)](https://www.php.net)
[![Livewire](https://img.shields.io/badge/livewire-%5E4.0-fb70a9)](https://livewire.laravel.com)
[![GitHub Actions Workflow Status](https://img.shields.io/github/actions/workflow/status/Lakshan-Madushanka/laravel-comments/run-tests.yml)](https://github.com/Lakshan-Madushanka/laravel-comments/actions?query=workflow%3ATests+branch%3Amain)
[![Packagist Version](https://img.shields.io/packagist/v/lakm/laravel-comments)](https://packagist.org/packages/lakm/laravel-comments)
[![Downloads](https://img.shields.io/packagist/dt/lakm/laravel-comments)](https://packagist.org/packages/lakm/laravel-comments)
[![Monthly Downloads](https://poser.pugx.org/lakm/laravel-comments/d/monthly)](https://packagist.org/packages/lakm/laravel-comments)
[![GitHub License](https://img.shields.io/github/license/Lakshan-Madushanka/laravel-comments)](https://github.com/Lakshan-Madushanka/laravel-comments/blob/main/LICENSE.md)

</div>

## Overview

Commenter gives your Laravel application a complete commenting system out of the box. Comments live in your own database, are rendered with Blade and Livewire, and there is no third-party service, ad script or external tracking involved.

```blade
<x-commenter::index :model="$post" />
```

Read the [documentation](https://lakm.gitbook.io/commenter/basics/installation) for installation, configuration and theming guides.

<p align="center">
    <img src="./art/screenshot1.jpeg" alt="Commenter comment list">
</p>

### Articles

- [Laravel News](https://laravel-news.com/laravel-commentable-package)
- [Enable commenting in seconds with Laravel](https://medium.com/@epmadushanka/enable-commenting-in-seconds-with-laravel-6cb7cc7eb6f2)

## Key Features

- ❤️ Simple, modern and user-friendly interface powered by Livewire 4 and Alpine.js.
- 📱 Mobile responsive with dark mode support.
- 🎨 Three built-in themes — `default`, `github` and `modern`.
- 📝 Rich text editor (Quill), syntax highlighting and user mentions.
- 📞 Threaded replies with pagination, sorting and filtering.
- 🤩 Reactions (like, dislike, happy, love, sad) with an optional list of reacted users.
- 📌 Pin comments and replies (configurable).
- 👮 Support for auth mode, guest mode and secure guest mode with email verification.
- 🔒 Security-first: HTML sanitization, honeypot spam protection, rate limiting and link-visit confirmation.
- 🔍 Moderation tools: approval workflow, authorization policies and per-user comment/reply limits.
- 🛠 Optional [admin panel](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel) to manage comments across all commentable models.
- 🧩 Events, actions and queries for integrating comments with the rest of your application or building a custom UI.
- 🚀 Lazy loading, publishable config/migrations/views/assets, Pest test suite and PHPStan static analysis.

## Why Commenter

Commenting is a common requirement for modern Laravel applications, yet the options are limited. Most existing packages are outdated or missing essential features, require you to build an admin panel yourself, or push you toward hosted services like Disqus that keep your comments (and your users' data) on someone else's servers.

| | **Commenter** | **Disqus** | **Roll your own** |
| --- | --- | --- | --- |
| Comments stored in your own database | ✅ | ❌ | ✅ |
| No ads, trackers or third-party scripts | ✅ | ❌ on the free plan | ✅ |
| Native Laravel — Eloquent, policies, events, Livewire | ✅ | ❌ | ✅ |
| Threaded replies, mentions, reactions and pinning | ✅ | ⚠️ partial | ❌ |
| Guest mode with email verification | ✅ | ⚠️ account required | ❌ |
| Moderation, approval workflow and admin panel | ✅ | ✅ | ❌ build it yourself |
| Spam protection and HTML sanitization included | ✅ | ✅ | ❌ build it yourself |
| Setup time | Minutes | Minutes | Days or weeks |
| Cost | Free (MIT) | Free tier + paid plans | Your time |

> As a full-stack developer, I have personally encountered these issues. That's why I developed this package — not only for my own projects, but also to benefit other developers.

## Quick Start

**Requirements:** PHP 8.3+, Laravel 11, 12 or 13, and Livewire 4 (all installed automatically by Composer).

### Installation

```bash
composer require lakm/laravel-comments -W
php artisan commenter:install
```

The installer publishes the configuration, builds and publishes the frontend assets, publishes the migrations and offers to run them for you.

### Usage

Implement `CommentableContract` and use the `Commentable` trait on every model that can receive comments.

```php
use LakM\Commenter\Concerns\Commentable;
use LakM\Commenter\Contracts\CommentableContract;

class Post extends Model implements CommentableContract
{
    use Commentable;
}
```

Implement `CommenterContract` and use the `Commenter` trait on your user model.

```php
use LakM\Commenter\Concerns\Commenter;
use LakM\Commenter\Contracts\CommenterContract;

class User extends Model implements CommenterContract
{
    use Commenter;
}
```

Include the styles in your layout's `<head>`.

```blade
<html>
    <head>
        @commenterStyles
    </head>
</html>
```

Include the scripts before the closing `</body>` tag.

```blade
<html>
    <body>
        @commenterScripts
    </body>
</html>
```

Render the comments component for the model.

```blade
<x-commenter::index :model="$post" />
```

> [!Note]
> You can omit the `index` part (`<x-commenter:: :model="$post" />`), but keep the double colon so Laravel resolves the package component instead of an application component.

Optional: install the [admin panel](https://github.com/Lakshan-Madushanka/laravel-comments-admin-panel) to moderate comments, replies and reactions from a dedicated dashboard.

## Themes

Choose between the built-in `default`, `github` and `modern` themes in `config/commenter.php`:

```php
'theme' => 'modern',
```

See the [theming documentation](https://lakm.gitbook.io/commenter/basics/themes) for customization options.

## Demo

### Demo project

https://github.com/Lakshan-Madushanka/laravel-comments-demo

<!-- LIVE DEMO SLOT: add the hosted playground URL here once deployed (see docs/maintainers/growth-plan.md). -->

### Videos

- [Mini demo video](https://youtu.be/6CxgmvESsdc)
- [Full demo video](https://youtu.be/dvFIOhSpmv8)

## Roadmap

| Feature | Status | Version |
| --- | --- | --- |
| Guest mode email verification | ✅ Shipped | [2.0.0](https://github.com/Lakshan-Madushanka/laravel-comments/releases/tag/2.0.0) |
| Dark mode support | ✅ Shipped | [2.0.0](https://github.com/Lakshan-Madushanka/laravel-comments/releases/tag/2.0.0) |
| Nested replies | ✅ Shipped | [3.0.0](https://github.com/Lakshan-Madushanka/laravel-comments/releases/tag/3.0.0) |
| Pin comments and replies | ✅ Shipped | [4.0.0](https://github.com/Lakshan-Madushanka/laravel-comments/releases/tag/4.0.0) |
| Comment and reply reporting | 🔜 Planned | — |

Have an idea for the next feature? Open a [feature request](https://github.com/Lakshan-Madushanka/laravel-comments/issues/new/choose) or start a [GitHub Discussion](https://github.com/Lakshan-Madushanka/laravel-comments/discussions).

## Contributing

Contributions of every size are welcome — bug reports, documentation fixes, feature ideas, themes and pull requests.

- Read [CONTRIBUTING.md](CONTRIBUTING.md) for local setup, testing and pull request guidelines.
- Browse issues labelled [`good first issue`](https://github.com/Lakshan-Madushanka/laravel-comments/labels/good%20first%20issue).
- Have a question or an idea? Start a [GitHub Discussion](https://github.com/Lakshan-Madushanka/laravel-comments/discussions).

## Changelog

Please see [CHANGELOG](https://github.com/Lakshan-Madushanka/laravel-comments/blob/main/CHANGELOG.md) for information about what has changed recently.

## Testing

```bash
./vendor/bin/pest
composer analyze
```

## Security

Please see [SECURITY.md](https://github.com/Lakshan-Madushanka/laravel-comments/blob/main/SECURITY.md) for our security policy.

## License

The MIT License (MIT). Please see [License File](https://github.com/Lakshan-Madushanka/laravel-comments/blob/main/LICENSE.md) for more information.

## Sponsor this project

You might think we're biased, but this is genuinely one of the best commenting systems available for paid or free (we doubt there's a paid solution that's as tailored to your needs as this one). We're dedicated to continuously improving this package and meeting your requirements. Isn't it reassuring to have a well-tested, feature-rich commenting system available for free for your Laravel projects?

We truly appreciate any sponsorship you offer. Your contribution is a direct investment in your future as well, with every penny supporting the growth of this project and other open-source initiatives.

If you find value in this project, please consider supporting it by visiting the sponsor page: https://github.com/sponsors/Lakshan-Madushanka. Your support means a lot 💗!

## Intertwined packages

- [TrueReviewer](https://truereviewer.netlify.app)

We often find that the majority of projects using Commenter also require a review and rating system. With our [TrueReviewer](https://truereviewer.netlify.app) package, you can seamlessly integrate a complete review and rating solution into your project without breaking a sweat.
