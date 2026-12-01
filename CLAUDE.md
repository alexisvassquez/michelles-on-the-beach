# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project

WordPress **child theme** of Twenty Twenty-Five (a block/FSE theme) for the Michelle's on the Beach site. Run locally with LocalWP; no build step — plain PHP, CSS, and JS. No test suite.

## Linting

PHPCS with WordPress Coding Standards (`phpcs.xml.dist`): text domain `michelles-on-the-beach`, global prefix `michelles_`. From Local's "Open site shell" in this folder: `composer install` once, then `composer lint` (or `composer lint:fix`). `vendor/` is not committed.

## Child-theme rules

- Never edit files in `wp-content/themes/twentytwentyfive/` — parent updates overwrite them. Override instead:
  - Styles/settings → child `theme.json` (merged over the parent's)
  - Templates → same filename in child `templates/` or `parts/`
  - Reusable layouts → `patterns/`
- `style.css` header must keep `Template: twentytwentyfive`.
- Block themes are driven by `theme.json` and block markup; prefer that over PHP template files or custom CSS.
- Changes made in the Site Editor are saved to the database, not to theme files — they won't be in git and they'll override file-based templates until reset.

## Location gotcha

This repo lives at `wp-content/michelles/michelles-on-the-beach/`; WordPress loads it through a Windows directory junction at `wp-content/themes/michelles-on-the-beach/`. Both paths are the same files — edit in the repo path, and never delete the junction with a recursive delete (that would wipe the repo's contents); remove it with `cmd /c rmdir`.
## Environment

- PHP is bundled with LocalWP and is **not** on the system PATH; run `php`/`wp` commands from Local's "Open site shell".
- Local site has `WP_ENVIRONMENT_TYPE` = `local`, `WP_DEBUG` = `false`.
- Deploy: Local's built-in push to WP Engine/Flywheel. Never hardcode the local `.local` site URL; use `get_stylesheet_directory_uri()`, `home_url()`, etc.
