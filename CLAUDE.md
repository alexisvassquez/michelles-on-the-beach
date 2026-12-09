# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project

WordPress **child theme** of Twenty Twenty-Five (a block/FSE theme) for the Michelle's on the Beach site. Run locally with LocalWP; no build step — plain PHP, CSS, and JS. No test suite.

Michelle's on the Beach — WordPress child theme

Restaurant site (steak, lobster, seafood, bar) built locally in LocalWP at <https://michelles-on-the-beach.local>. This folder is the child theme; it is the only code under version control.

## Linting

PHPCS with WordPress Coding Standards (`phpcs.xml.dist`): text domain `michelles-on-the-beach`, global prefix `michelles_`. Run `composer lint` (or `composer lint:fix`) after editing PHP; `vendor/` is not committed, run `composer install` if it's missing. Keep composer scripts on `@php vendor/...` — the `vendor/bin/*.bat` proxies call a bare `php`, which isn't on PATH.

## Child-theme rules

- Never edit files in `wp-content/themes/twentytwentyfive/` — parent updates overwrite them. Override instead:
  - Styles/settings → child `theme.json` (merged over the parent's)
  - Templates → same filename in child `templates/` or `parts/`
  - Reusable layouts → `patterns/`
- `style.css` header must keep `Template: twentytwentyfive`.
- Block themes are driven by `theme.json` and block markup; prefer that over PHP template files or custom CSS.
- Changes made in the Site Editor are saved to the database, not to theme files — they won't be in git and they'll override file-based templates until reset.

## Stack and rules

- Block theme: child of Twenty Twenty-Five. No page builders (no Elementor/Divi).
- Design tokens live in `theme.json` (palette, fonts, spacing) — never hard-code hex values in templates or CSS when a preset exists.
- The business name must NEVER be typed into templates or patterns. Use the `core/site-title` and `core/site-logo` blocks so a rename is a Settings change.
- Keep JS dependency-free and small. Enqueue assets from `functions.php`, only on pages that use them.
- The owner is non-technical and will edit menu items, hours and photos himself in the block editor. Prefer editable blocks/patterns over hard-coded markup.
- Accessibility: real buttons/links, alt text, 4.5:1 text contrast, 44px touch targets.

## Location gotcha

This repo lives at `wp-content/michelles/michelles-on-the-beach/`; WordPress loads it through a Windows directory junction at `wp-content/themes/michelles-on-the-beach/`. Both paths are the same files — edit in the repo path, and never delete the junction with a recursive delete (that would wipe the repo's contents); remove it with `cmd /c rmdir`.

## Design (from the approved mockup)

Mockups live in `docs/mockups/` (home page: `Mahogany-Home.dc.html`). Keep them out of `templates/` — WordPress loads every `.html` there as a page template.

- Fonts: "Big Shoulders Display" 800 (headings, uppercase), "Instrument Serif" (italic accents, dish names), "DM Sans" (body). Self-hosted woff2 in `assets/fonts/` (Latin subset only), registered via theme.json fontFace. Only these weights exist: Big Shoulders 800; Instrument Serif 400 normal/italic; DM Sans 400–700 variable — don't use other weights. Headings and body are set globally in theme.json `styles`; apply Instrument Serif per block (preset slug `instrument-serif`).
- Palette:
  - maroon `#6E1F2A` — buttons, bands, rules, accent text on light backgrounds
  - mahogany `#4A2621` — steak section, feature panels
  - ink `#150E0D` / ink-2 `#1F1514` — hero, carousel, footer
  - ivory `#F7F1EA`, cream `#FBF7F2`, white `#FFFFFF` — light sections, header
  - text-dark `#241614`, body-dark `#4A3A35`, muted-dark `#6B5A52`
  - text-light `#F3E9DF`, text-soft `#D6C9BE` (body copy on dark), muted-light `#B3A398`, rose-gold `#D9A47E` (accent on dark)
  - rule-light `#E3D7CB` / rule-dark `#3A2A27` — hairline borders on light / dark sections
  - Preset slugs reuse the parent's names so parent templates/patterns stay colored: `base`=cream, `contrast`=text-dark, `accent-1`=rose-gold, `accent-2`=ivory, `accent-3`=maroon, `accent-4`=muted-dark, `accent-5`=white, `accent-6`=muted-light. The rest use their own slugs (`mahogany`, `ink`, `ink-2`, `body-dark`, `text-light`, `text-soft`, `rule-light`, `rule-dark`).
- Rhythm: alternate light and dark sections; 1280px max content width.

## Pages

- Home, Menu, About, Gallery, Contact.
  - Home: hero, hours/location/phone strip, "Land & sea" three-card section (steaks, seafood, pasta), house-favorites carousel (CSS scroll-snap + prev/next buttons), about teaser, maroon reservation band, footer.
  - Menu: Lunch / Dinner / Bar / Happy Hour tabs (`assets/js/menu-tabs.js`; tabs are `.michelles-tablist` links to `.michelles-tab-panel` groups, plain jump links without JS). Lunch panel; Dinner panel = section nav, raw bar, USDA Prime steak cards (cut, oz, price), lobster & seafood, starters/sides; Bar panel = cocktails/wine; advisory band below all tabs.
  - NAP (name, address, phone) must match the Google Business Profile exactly.

## Environment

- PHP, Composer, and WP-CLI are bundled with LocalWP and are **not** on PATH. Call them by full path (PowerShell):

  ```powershell
  $php = "$env:APPDATA/Local/lightning-services/php-8.2.29+0/bin/win64/php.exe"
  $ext = "$env:APPDATA/Local/lightning-services/php-8.2.29+0/bin/win64/ext"
  $composer = "$env:LOCALAPPDATA/Programs/Local/resources/extraResources/bin/composer/composer.phar"
  & $php -l file.php                                    # syntax check (no flags needed)
  & $php -d extension_dir="$ext" -d extension=openssl -d extension=mbstring -d extension=curl -d extension=zip $composer lint
  ```

  Outside Local this PHP loads no php.ini, so Composer needs those `-d` extension flags. If the site's PHP version changes in Local, update `php-8.2.29+0` here and in `.claude/skills/prepush-check/SKILL.md`. WP-CLI needs the site's DB running, so use Local's "Open site shell" for `wp` commands.
- Local site has `WP_ENVIRONMENT_TYPE` = `local`, `WP_DEBUG` = `false`.
- Deploy: Local's built-in push to WP Engine/Flywheel. Never hardcode the local `.local` site URL; use `get_stylesheet_directory_uri()`, `home_url()`, etc.
