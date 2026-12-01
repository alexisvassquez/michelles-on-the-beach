---
name: prepush-check
description: Pre-deploy checklist to run before using LocalWP's push to WP Engine/Flywheel. Scans the theme for hardcoded local URLs, leftover debug code, and uncommitted changes.
disable-model-invocation: true
---

Run these checks from the repo root and report a pass/fail list. Do not modify files — only report, with `file:line` for each hit.

1. **Uncommitted work**: `git status --porcelain`. Flag anything uncommitted or unpushed (`git log @{u}..` if an upstream exists).
2. **Hardcoded local URLs**: search PHP, CSS, JS, HTML, and JSON files for `.local`, `localhost`, `127.0.0.1`, and `Local Sites`. Hits should use `home_url()`, `get_stylesheet_directory_uri()`, or relative paths instead.
3. **Debug leftovers**: search for `var_dump(`, `print_r(`, `error_log(`, `die(`, `dd(`, `console.log(`, and `debugger`.
4. **Child-theme header**: confirm `style.css` still contains `Template: twentytwentyfive` and bump-worthy changes have a new `Version:`.
5. **theme.json validity**: confirm it parses as JSON.
6. **PHP syntax**: PHP is not on PATH here. Tell the user to run `php -l` on changed `.php` files from Local's "Open site shell" (list the exact files), or run it yourself if `php` is available.

End with a reminder: Site Editor changes live in the database, so confirm whether the push should include the database or files only.
