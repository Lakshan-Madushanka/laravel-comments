# Backend docs generator

This directory contains the standalone PHP CLI tool that generates Commenter's backend API documentation as GitBook-compatible Markdown. It uses PHP Reflection and existing PHPDoc blocks on `src/` — no runtime dependency and no extra comments in package source are required.

## Usage

```bash
composer docs:generate
```

The command writes one page per backend area to `docs/backend` (git-ignored). Existing docblocks are used for class, method, parameter, return, and `@throws` details; curated introductions live in `tools/docs/content/` and supplementary descriptions live in `tools/docs/overrides.php`.

### Options

```bash
composer docs:generate -- --help
composer docs:generate -- --output=docs/backend
composer docs:generate -- --summary=docs-repo/SUMMARY.md
composer docs:generate -- --check
composer docs:generate -- --force
composer docs:generate -- --no-clean
```

| Option | Description |
| --- | --- |
| `--output=<dir>` | Output directory. Defaults to `docs/backend`. Relative paths resolve from the package root. |
| `--summary=<file>` | Update a GitBook `SUMMARY.md` file with a managed `## Backend` section pointing at the generated pages. |
| `--check` | Compare generated output with existing files without writing. Exits non-zero when files are missing, stale, or outdated. |
| `--force` | Allow writing into a non-empty directory that has no `.commenter-docs-manifest.json`. |
| `--no-clean` | Keep previously generated files that are no longer produced by the generator. |
| `-h`, `--help` | Show command help. |

Generated files are listed in `.commenter-docs-manifest.json`. On subsequent runs the generator removes stale files listed in that manifest and refuses to write into unmanaged non-empty directories unless `--force` is passed.

### Pages

`tools/docs/config.php` defines the generated pages and which `src/` paths each page documents:

- `README.md` — Backend Overview
- `actions.md` — Actions
- `queries.md` — Queries
- `traits.md` — Traits
- `models.md` — Models
- `builders.md` — Builders
- `events.md` — Events
- `data-enums.md` — Data & Enums
- `contracts-policies.md` — Contracts & Policies
- `reactions.md` — Reactions & Secure Guest Mode
- `utilities.md` — Utilities & Exceptions

Each page starts with GitBook frontmatter, an H1 title, and a curated intro from `tools/docs/content/<page>.md`, followed by an `## API Reference` section generated from the configured classes (H3 per class, H4 per public method, parameter/return/throws tables, public constants/properties, enum cases, and magic `@method`/`@property` listings).

## Curated content and overrides

- `tools/docs/content/*.md` — hand-written usage guides and examples prepended to each page. They are not generated from `src/`.
- `tools/docs/overrides.php` — optional descriptions keyed by `FQCN`, `FQCN::method`, `FQCN::$property`, or `FQCN::ENUM_CASE`. Overrides take precedence over PHPDoc summaries.
- `tools/docs/config.php` — page metadata, intro files, source paths, and exclusions. `namespace` and `source_root` control how source files map to fully-qualified class names.

When adding a new backend class under one of the configured `src/` paths, it appears in the matching page automatically on the next run. If the class lives in a new area, add a page entry and intro file in `tools/docs/config.php`.

## Deploying to the documentation repository

`.github/workflows/deploy-docs.yml` is a manual (`workflow_dispatch`) workflow that:

1. Installs Composer dependencies and checks out the documentation repository into `docs-repo`.
2. Runs `php tools/docs/generate.php --output=docs-repo/backend --summary=docs-repo/SUMMARY.md`.
3. Commits and pushes only changed files to the selected branch as `github-actions[bot]`.

Inputs:

- `docs_branch` — target branch, default `v4`.
- `docs_repo` — target repository, default `Lakshan-Madushanka/laravel-comments-documentation`.
- `dry_run` — when `true`, prints the generated diff without committing or pushing.

### Setup

1. Create a fine-grained personal access token with **Contents: read and write** access to `Lakshan-Madushanka/laravel-comments-documentation`.
2. In this package repository, add it as an Actions secret named `DOCS_REPO_TOKEN`.
3. Make sure the target branch (`v4`) already exists in the documentation repository before running the workflow. If it does not exist yet, create it from the desired base branch, for example:

   ```bash
   git clone https://github.com/Lakshan-Madushanka/laravel-comments-documentation.git
   cd laravel-comments-documentation
   git checkout -b v4 origin/v3   # or another base branch
   git push -u origin v4
   ```

4. Run **Deploy Docs** from the Actions tab. Use `dry_run: true` first to review the diff without pushing.

The workflow updates only the `## Backend` section of `SUMMARY.md`; other sections and the content after the `***` separator are preserved.
