# Michelle's on the Beach — WordPress theme

A commissioned work for a new oceanfront restaurant located in Fort Lauderdale, FL. I am currently working on it and am using Claude Code for development assistance in LocalWP.

Child theme of [Twenty Twenty-Five](https://wordpress.org/themes/twentytwentyfive/) for Michelle's on the Beach, a steak, lobster, seafood and bar restaurant.

It's a block theme: layout comes from `theme.json`, block templates and patterns. There's no build step and no page builder — plain PHP, CSS and a little dependency-free JS.

## Requirements

- WordPress 6.7+ with the **Twenty Twenty-Five** theme installed (the parent theme)
- PHP 7.4+
- [LocalWP](https://localwp.com/) for local development
- Composer (only for linting)

## Local setup

1. Create a site in LocalWP and install Twenty Twenty-Five.
2. Clone this repo anywhere under the site's `wp-content/` (it currently lives at `wp-content/michelles/michelles-on-the-beach/`).
3. Link it into the themes folder with a directory junction (Windows, from `wp-content/`):

   ```bat
   mklink /J themes\michelles-on-the-beach michelles\michelles-on-the-beach
   ```

   > To remove the junction, use `cmd /c rmdir themes\michelles-on-the-beach`. **Never** delete it with a recursive delete — that wipes the repo's files through the link.

4. Activate **Michelle's on the Beach** under **Appearance → Themes**.
5. Recommended for local development, in the site's `wp-config.php`:

   ```php
   define( 'WP_DEVELOPMENT_MODE', 'theme' );
   ```

   Without it, WordPress caches the theme's pattern list for up to 30 minutes, so new or edited patterns don't show up.

## What's in the repo

```bash
theme.json              Design tokens: palette, fonts, button and heading styles
style.css               Theme header + the few styles theme.json can't express
functions.php           Asset loading, site-title "Lockup" style
templates/
  front-page.html       Home page: stacks the section patterns below
parts/
  header.html           Logo lockup, navigation, Reserve button
  footer.html           Logo, address, hours, social links
patterns/
  hero.php              Full-bleed hero photo, headline, buttons
  visit-strip.php       Hours / address / phone strip
  land-and-sea.php      Steak and seafood feature cards
  house-favorites.php   Scrolling dish carousel
  about-teaser.php      Photo + short story, link to About
  reservation-band.php  Maroon "Save a seat" call to action
assets/
  fonts/                Self-hosted woff2 (Big Shoulders Display, Instrument Serif, DM Sans)
  js/carousel.js        Prev/next buttons for the carousel (front page only)
  js/menu-tabs.js       Lunch / Dinner / Bar tabs (pages with menu tab panels only)
docs/mockups/           Approved HTML mockups — reference only, not loaded by WordPress
```

## Design

The approved home page mockup is [`docs/mockups/Mahogany-Home.dc.html`](docs/mockups/Mahogany-Home.dc.html).

- **Fonts:** Big Shoulders Display 800 (headings, uppercase), Instrument Serif (italic accents, dish names), DM Sans (body). All are under the SIL Open Font License; see each font's `OFL.txt`.
- **Colors:** maroon, mahogany and ink with ivory/cream light sections and rose-gold accents. Every color is a preset in `theme.json` — use the preset, never a raw hex value.
- **Layout:** alternating light and dark full-width sections, 1280px max content width.
- Purchasing Brittany Signature font for commercial use.

## Editing content

Most day-to-day changes happen in the WordPress editor, not in code:

- **Photos:** each photo slot is a Cover block. Select it, choose **Replace**, pick an image, add alt text, and delete the "Photo: …" placeholder caption.
  - Currently in development. I am taking real time photos of the restaurant as I move forward.
- **Text, hours, prices:** click and type. Hours and address appear in both the strip under the hero and the footer.
- **Business name:** Michelle's On The Beach, a new luxury oceanfront restaurant and bar.

Edits made in **Appearance → Editor** are saved to the database and take priority over the theme files. If a change to a template or part in this repo doesn't appear, open it in the Site Editor and choose **Reset**.

## Development

- Never edit files in the parent `themes/twentytwentyfive/` folder; override them here instead (same filename in `templates/` or `parts/`, settings in `theme.json`).
- Put reusable sections in `patterns/` as PHP files so their text is translatable and links can use `home_url()`.
- Prefix PHP functions with `michelles_`; the text domain is `michelles-on-the-beach`.
- Keep JS small and dependency-free, and enqueue it only on pages that use it.
- Accessibility baseline: real links and buttons, alt text, 4.5:1 text contrast, 44px touch targets.

### Linting

PHP is checked with PHPCS and the WordPress Coding Standards:

```sh
composer install
composer lint       # report problems
composer lint:fix   # auto-fix what it can
```

LocalWP comes with its own PHP and Composer but doesn't make them available in a regular terminal, so typing `composer` there won't work. Instead, right-click the site in Local, choose **Open site shell**, change into this theme's folder, and run the commands from there. (To run them from a regular terminal instead, see [CLAUDE.md](CLAUDE.md#environment) for the full paths to Local's copies.)

## Deployment

The site is deployed with LocalWP's built-in push to WP Engine / Flywheel. Before pushing:

- Bump `Version:` in `style.css`. This also clears WordPress's cached pattern list on the live site.
- Make sure nothing hard-codes the local `.local` URL; use `home_url()` / `get_stylesheet_directory_uri()`.
