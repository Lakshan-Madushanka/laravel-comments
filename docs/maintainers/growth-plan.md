# Commenter — Launch and Content Plan

Working growth plan for making Commenter the default commenting package in the Laravel ecosystem.
Baseline as of **2026-12-27** (v4.1.5):

| Metric | Baseline |
| --- | --- |
| GitHub stars | 403 |
| Forks | 22 |
| Packagist downloads (total) | ~24,400 |
| Packagist downloads (monthly) | ~2,100 |
| Packagist dependents | 1 |
| Open issues / PRs | 0 |
| Demo repo last updated | January 2025 (behind v3/v4) |

The package quality is already there (Pest suite, PHPStan, security policy, Laravel 11–13 and Livewire 4 support). The bottleneck is **discovery and conversion**: not enough people find the package, and those who do cannot try it in one click.

## Goals for the next 90 days

1. Make the project easy to try: hosted live playground running the current release.
2. Make the README/docs convert: corrected snippets, comparison table, clear positioning, contributing path.
3. Reach **750+ GitHub stars** and **4,000+ monthly Packagist downloads**.
4. Ship one visible feature release with a coordinated launch (v4.2).
5. Land 3–5 external pieces of coverage (Laravel News follow-up, Laravel Daily, tutorial posts, YouTube demos).
6. Grow from 1 to 5+ public dependents/integrations (Filament plugin, starter kits, community projects).

## Week 1 — Conversion fixes

Completed in this pass:

- [x] Fix README hero snippet (`<x-commenter::index :model="$post" />`) and usage consistency.
- [x] Fix typos, broken roadmap table and stale notes; add Requirements section.
- [x] Add Commenter vs Disqus vs roll-your-own comparison table.
- [x] Add badges for PHP, Livewire, tests, Packagist and license.
- [x] Update feature list to match v4 (pinning, themes, reactions, backend API, admin panel).
- [x] Clean up bug report template; add feature request template and issue chooser config.
- [x] Add `CONTRIBUTING.md`.
- [x] Update Packagist keywords, GitHub topics, repo description and canonical star link.

Still to do (owner action):

- [ ] **Deploy a hosted live playground** (auth + guest + admin panel tabs) and add its URL at the `LIVE DEMO SLOT` marker in `README.md`. Deploy from the demo repo or a small Laravel app; keep it on the latest release and seed it with data.
- [ ] Refresh the `laravel-comments-demo` repo for v4 and link to it from the docs.
- [ ] Record a 15–20 second screen capture (post, reply, react, pin, dark mode) and add an animated GIF or MP4 near the top of the README. Save the source in `art/` so it can be reused on social posts.
- [ ] Publish one "how to install" YouTube Short / vertical clip with the live demo link in the description.
- [ ] Create 3–5 scoped `good first issue` issues (e.g. docs typos, extra theme, more tests, i18n strings, screenshot refresh).

## Positioning and messaging

- **One name everywhere.** The code and docs call it *Commenter*; the Packagist/repo name is `lakm/laravel-comments`. Lead with **"Commenter — the commenting system for Laravel"** and treat `lakm/laravel-comments` as the install name. Use the same one-line description on GitHub, Packagist, Laravel News, X and the docs home page.
- **Core promise:** "Everything you need for comments in Laravel — self-hosted, no ads, no third-party scripts, installs in minutes."
- **Strongest differentiators to repeat everywhere:**
  1. Your comments stay in your database (vs Disqus).
  2. Feature-complete out of the box: replies, reactions, mentions, pinning, moderation, guest mode.
  3. Native Laravel/Livewire, well tested, actively maintained, MIT.
- **Primary audience:** Laravel developers building blogs, community sites, documentation, marketplaces and SaaS feedback boards on Laravel 11–13 + Livewire 4.
- **Search phrases to own:** "Laravel comments package", "Laravel comment system", "self-hosted Disqus alternative Laravel", "Livewire comments", "Laravel guest comments", "Laravel comment moderation".

## Content plan

Each piece should solve one concrete developer problem and link to the docs + demo. Publish on the author's site/dev.to/Medium and cross-post with canonical links.

| # | Title | Target query / job | Format | Primary channel | Funnel CTA |
| --- | --- | --- | --- | --- | --- |
| 1 | Add comments to your Laravel app in 5 minutes with Commenter | "laravel comments package" | Step-by-step tutorial with GIF | dev.to, Medium, Laravel News pitch | `composer require`, demo link |
| 2 | Replace Disqus with a self-hosted Laravel comment system | "disqus alternative laravel", "self-hosted comments" | Migration guide (incl. data export/import notes) | dev.to, Hacker News, r/laravel | Migration checklist, demo |
| 3 | Laravel guest comments without forcing users to sign up | "laravel guest comments", "comment without login" | Tutorial focusing on guest mode + email verification | dev.to, X thread | Docs guest-mode page |
| 4 | Moderating comments in Laravel: approvals, policies, pinning and reporting | "laravel comment moderation" | Guide with config snippets | Medium, Laravel Daily pitch | Admin panel repo |
| 5 | Building a community comment section with Livewire 4 and Alpine.js | "livewire comments component" | Walkthrough of component internals / customization | dev.to, Laracasts forum | GitHub repo |
| 6 | Commenter v4.2 release: [headline feature] | brand + feature query | Release post with short video | GitHub Releases, X, Laravel News | Upgrade guide |
| 7 | Add comments to a Filament admin panel with Commenter | "filament comments", "filament plugin" | Tutorial + plugin launch | Filament community, dev.to | Filament plugin repo |
| 8 | Self-hosting comments: privacy, SEO and data ownership | "self hosted comment system" | Opinion/comparison piece (Disqus, Commento, Isso, Commenter) | Hacker News, dev.to | Demo + comparison table |
| 9 | How we test a Laravel Livewire package with Pest (case study) | "pest livewire testing" | Engineering post | dev.to, Laravel News | GitHub, contributing |
| 10 | 5 ways to customize Commenter themes | "laravel comments theme" | Visual tutorial | Medium, X | Docs themes page |

Cadence: **one substantial piece every two weeks**, plus one short video or screenshot-led X post per week. Do not post "my package exists" — always lead with the problem and show the result.

## Launch playbooks

### 1. Live playground launch (Week 1–2)

- Publish the hosted demo URL in README, Packagist README, docs home page and GitHub description.
- Post on r/laravel (title: "I built a self-hosted commenting system for Laravel — try it without installing anything"), X/Twitter thread with a 20s clip, and the Laravel community Discord/forums where self-promo is allowed.
- Submit to Product Hunt and relevant "awesome" lists once the demo is stable.

### 2. v4.2 feature launch (Weeks 3–6)

Pick the most requested roadmap item — **comment/reply reporting** is the clear candidate — and make it the headline.

- Cut a clean release with named features (not mostly Dependabot bumps).
- Write the release blog post + 45s demo video.
- Pitch Laravel News using the existing relationship from the 2024 article (they already covered Commenter v1).
- Post an X thread showing before/after, and a short Reddit post focused on the workflow solved.
- Tag the release in GitHub with `--generate-notes` and make sure the changelog highlights the feature first.

### 3. Disqus migration campaign (Weeks 4–8)

- Ship a migration guide and, ideally, an Artisan command/importer for Disqus XML exports.
- Publish the comparison/migration article (#2 and #8 above).
- Pitch Hacker News / Lobsters / r/selfhosted and r/laravel with the privacy + ownership angle.
- Add a "Coming from Disqus?" section to the docs and README.

### 4. Integration launches (Month 2–3)

- **Filament plugin** for the admin panel: publish separately, submit to the Filament plugin directory and awesome-filament, write tutorial #7.
- **Starter kit / blueprint**: one-command install that seeds a working demo (`php artisan commenter:install --demo` or a Laravel blueprint recipe).
- **Headless/API mode** (or documented actions/queries recipes) to reach Inertia, Vue/React and mobile apps — this expands the addressable audience significantly.

## Outreach templates

### Laravel News / Laravel Daily pitch

> Subject: Commenter for Laravel — now supports Laravel 13, Livewire 4, and [new feature]
>
> Hi [name],
>
> I maintain Commenter (`lakm/laravel-comments`), a self-hosted commenting package for Laravel. You covered the v1 release in 2024 (https://laravel-news.com/laravel-commentable-package) — thank you! Since then it has grown to include threaded replies, reactions, mentions, pinning, secure guest mode, themes, and Laravel 13 / Livewire 4 support.
>
> I just shipped [feature] with a live demo at [URL] and a short video at [URL]. If it would be useful for your readers, I can send a ready-to-edit tutorial (screenshots included) or a short news blurb.
>
> Thanks for everything you do for the Laravel community,
> Lakshan

### Reddit / forum post structure

1. One-line problem statement (no link in the title).
2. What the package does, with 3–4 bullet features.
3. Screenshot or short clip.
4. Honest comparison/limitations (e.g. Livewire 4 only, Blade components).
5. Link to live demo and GitHub; ask for feedback in the comments and reply to every comment.

## Social proof and community

- **Testimonials page/section:** ask existing users (Laravel News commenters, issue/PR authors, demo users) for a one-line quote and a link. Add 3–5 to the README.
- **Used by / built with:** collect production sites and integrations; even a few real examples beat raw star counts. Ask in Discussions and on X.
- **GitHub Discussions:** seed 3–5 posts ("Show your setup", "Feature requests", "Q&A"). Reply to new issues within 24–48 hours.
- **Good first issues + contributor recognition:** thank contributors in release notes; mention their GitHub handle in the changelog (PR titles already include it).
- **Case study:** publish "How [project] uses Commenter" once a real user is willing.

## Product roadmap signals that drive distribution

Ranked by expected marketing impact:

1. **Live hosted demo** — conversion, highest immediate ROI.
2. **Comment/reply reporting** — already on the public roadmap, easy launch story.
3. **Filament admin panel plugin** — access to Filament's large audience.
4. **Disqus import command + migration guide** — gives switching users a reason to act now.
5. **Email notifications for replies/mentions** — frequently requested in comment systems; strong tutorial topic.
6. **Comment search / moderation filters** — admin panel value.
7. **Headless API / Inertia component** — unlocks Vue/React/SPA apps.
8. **Translations / RTL support** — opens non-English Laravel communities (localized docs later).

Do not bundle these into silent minor releases — each meaningful feature deserves its own post, video and announcement.

## Distribution checklist (repeat for every launch)

- [ ] README updated: hero snippet, feature list, demo link, docs link.
- [ ] Docs updated (GitBook) with a dedicated page and screenshots.
- [ ] Short video/GIF recorded and uploaded (YouTube + X + README).
- [ ] Release notes with feature first, then fixes, then dependency bumps.
- [ ] Packagist latest version verified and README rendered correctly (cache can lag).
- [ ] X/Twitter thread with demo link.
- [ ] Reddit post (value-first, disclose authorship).
- [ ] Dev.to / Medium article with canonical URL.
- [ ] Laravel News / Laravel Daily pitch sent if the feature is noteworthy.
- [ ] Laravel community Discords/forums where self-promotion is allowed.
- [ ] Reply to comments and collect feedback for the next iteration.

## Metrics and review

Track monthly in a simple table:

| Metric | Baseline | 30 days | 60 days | 90 days |
| --- | --- | --- | --- | --- |
| GitHub stars | 403 | | | |
| Packagist monthly downloads | ~2,100 | | | |
| Packagist dependents | 1 | | | |
| Demo visits (unique) | — | | | |
| Issues / discussions opened | 0 | | | |
| External articles / mentions | 2 | | | |

Review the plan every two weeks: kill content formats that do not drive demo clicks or installs, and double down on the channel that converts best.

## Notes / decisions needed

- **Canonical name:** keep "Commenter" in all copy; consider eventually renaming the GitHub repo to `commenter` (GitHub redirects old URLs) so brand, repo and docs match. Packagist name stays `lakm/laravel-comments` to avoid breaking installs.
- **Demo hosting:** choose a permanent host (Laravel Cloud, Forge, Fly.io, etc.) with a scheduled reset/seed so the playground stays clean.
- **Pricing/open source:** keep the core MIT with optional sponsorships; any paid add-ons (e.g. advanced spam/AI moderation, priority support) should stay separate from the core commenting features.
