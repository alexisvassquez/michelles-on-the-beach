---
name: scaffold-child-theme
description: Create the base files for the michelles-on-the-beach Twenty Twenty-Five child theme (style.css, functions.php, theme.json, templates/parts/patterns folders). Use when the theme has no style.css yet or the user asks to scaffold/set up the child theme.
---

Scaffold the child theme in the repo root. Do not overwrite any file that already exists — report it and skip.

1. `style.css` with the theme header:
   ```css
   /*
   Theme Name:  Michelle's on the Beach
   Template:    twentytwentyfive
   Version:     0.1.0
   Requires at least: 6.7
   Text Domain: michelles-on-the-beach
   */
   ```
   Ask the user for Description/Author if they want them filled in.

2. `functions.php` that enqueues the child stylesheet (block themes load the parent's styles via theme.json, so don't enqueue the parent `style.css`):
   - Prefix all functions with `michelles_` and guard the file with `defined( 'ABSPATH' ) || exit;`.
   - Hook on `wp_enqueue_scripts`; use `get_stylesheet_uri()` and `wp_get_theme()->get( 'Version' )` for cache-busting.

3. `theme.json` with `"$schema": "https://schemas.wp.org/trunk/theme.json"`, `"version": 3`, and empty `settings` / `styles` objects. Only add values the user specifies — anything set here overrides the parent.

4. Empty `templates/`, `parts/`, and `patterns/` directories (add a `.gitkeep` in each).

5. Add a `.gitignore` ignoring `vendor/`, `.DS_Store`, `Thumbs.db`, `node_modules/`, and `*.log` if none exists.

6. Remind the user the theme won't appear in **Appearance → Themes** until this folder is moved or symlinked into `wp-content/themes/` (see CLAUDE.md), and that `screenshot.png` (1200×900) is optional but recommended.
