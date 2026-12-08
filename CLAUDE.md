# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

The WordPress block theme for ErikMitchell.bike (text domain `emdotbike`, function prefixes `emdotbike_` and `emdb_`). It runs inside a Local by Flywheel site (`~/LocalSites/bike`), and this directory is the theme the local site loads, at https://embike.local. The templates use only core blocks and the theme's own patterns; no plugin is required. The `digiwatt-blocks` plugin in `../../plugins/` provides `dwb/*` blocks (such as `dwb/about-block`) that some post and page content uses, and has its own CLAUDE.md. Old posts may still contain `dwb/post-header`; the theme hides it on single posts because `single.html` renders the header.

## Commands

```sh
npm start              # wp-scripts watch build (unminified, with source maps)
npm run build          # wp-scripts production build (minified); commit this output, not npm start's
npm run lint:js        # eslint on src/ (add -- --fix to auto-fix)
npm run lint:scss      # stylelint src/sass (lint:scss:fix to auto-fix); runs clean

composer phpcs         # WPCS 3 + PHPCompatibilityWP via phpcs.ruleset.xml (phpcbf to auto-fix); runs clean
composer phpstan       # phpstan 2, level 6; runs clean

npm run sass:graph     # print each src/sass partial's @use/@import graph (scripts/sass-usage.js)
```

Node 22.22+ is required (`@wordpress/scripts` 37). There are no tests. All four linters (phpcs, phpstan, ESLint, stylelint) run clean; keep them that way. ESLint uses the flat config in `eslint.config.js` (the wp-scripts default plus `camelcase: off`), which includes WordPress Prettier formatting (`npm run lint:js -- --fix`). `.stylelintrc.json` deliberately allows `/* */` comments (`npm run fix:scss-comments` converts `//` to them), `@use … as *`, `$color__…` variable names and WordPress's own BEM classes and `--wp--preset--…` properties.

## Build layout

- `webpack.config.js` extends the wp-scripts config with two entry points:
  - `src/index.js` only imports `src/sass/style.scss`, and outputs `build/style-index.css` (plus a near-empty `build/index.js` that nothing enqueues; the theme has no editor JS).
  - `src/js/emdotbike.js` outputs `assets/js/emdotbike.js` through a filename override.
- Compiled output in `build/` and `assets/js/` is committed. Rebuild after editing `src/`, and commit the output with the change.
- The root `style.css` is only the theme header (Theme Name, Version, …); the actual front-end CSS is `build/style-index.css`. Don't bump the version by hand (see Releases). At runtime, `EMDOTBIKE_VERSION` is read from the theme header and used to cache-bust enqueued assets.
- There is no separate editor stylesheet. `build/style-index.css` is enqueued on `enqueue_block_assets`, so it styles both the front end and the editor. `assets/css/login.css` is hand-written (no source in `src/`).
- Anything tracked in git ships in the release zip unless it's marked `export-ignore` in `.gitattributes`. Add dev-only top-level files there.
- SCSS uses `@use` (not `@import`). Shared partials go through `src/sass/global.scss`. Colors, fonts, sizes and most block styles live in `theme.json`; SCSS covers only what theme.json can't express, and uses the `--wp--preset--…` variables rather than hard-coded colors (so dark mode works).
- Fonts are self-hosted variable woff2 files in `assets/fonts/` (Fraunces for headings, Inter for body), declared with `fontFace` in theme.json, with their OFL licenses. They came from the `@fontsource-variable/*` npm packages (latin subset); they are not npm dependencies.
- PHP style: 4-space indentation, no tabs (this overrides the WPCS default), PHP 7.4+ compatibility (`Requires PHP` in `style.css`, phpcs `testVersion`, and Composer's `config.platform.php`, which stops dependencies that need newer PHP from being locked; plugin-update-checker 6 needs 7.4). Change all three together.

## Releases

Commits and PR titles use [Conventional Commits](https://www.conventionalcommits.org/) (`feat:`, `fix:`, `chore:`, ...). PRs are squash-merged, so the PR title becomes the commit on `main`; `.github/workflows/pr-title.yml` checks it.

Releases are automated by release-please (`.github/workflows/release.yml`), the same setup as digiwatt-blocks. Each push to `main` opens a release PR, the workflow merges it straight away, then tags the release (no `v` prefix, e.g. `0.4.0`) and attaches `emdotbike.zip`. Only `feat`, `fix`, and breaking changes trigger a release; while below 1.0, `feat` and breaking changes bump the minor version. Don't bump versions or edit `CHANGELOG.md` by hand: release-please updates `package.json`/`package-lock.json` and the lines marked `x-release-please-version` in `style.css` and `README.md`. The zip is `git archive` of the tag (top-level folder `emdotbike/`) plus a `composer install --no-dev` `vendor/`. It needs that `vendor/` for plugin-update-checker, which `functions.php` loads to update installed sites from the release zip.

## Architecture

The front end renders only through the block templates (`templates/*.html`, `parts/*.html`) styled by `theme.json`. There are no classic PHP templates: WordPress 5.9+ only needs `templates/index.html`. Don't add PHP templates (`front-page.php`, `home.php`, …) — a PHP template at the same hierarchy level can take over from the block template, which is how 0.4.0 broke the production home page.

### Design system

- **Palette** (theme.json): `base`, `surface`, `contrast`, `muted`, `border`, `accent`, `highlight`. Use these slugs, never raw hex, in templates, patterns and SCSS.
- **Dark mode** follows `prefers-color-scheme`. `src/sass/base/_color-scheme.scss` overrides the `--wp--preset--color--*` variables with dark values on `html:root` (which outranks WordPress's `:root` rule). **When you change the palette in theme.json, change the dark values there too.**
- **Layout:** 680px content, 1200px wide, root padding-aware alignments. Spacing presets `20`–`80`; font sizes `x-small` … `display` (fluid).

### Templates and patterns

- All templates use only core blocks plus `emdb/*` patterns. Patterns are PHP so they can use URLs, translations and site data.
- `inc/block-patterns.php` registers each pattern from `inc/patterns/<name>.php`, which returns a pattern array. Patterns are built once on `init`, so they can't depend on the request (`is_search()` etc.); make a variant instead. The list is filterable via `emdb_block_patterns` and `emdb_block_pattern_categories`.
- Shared markup builders in `inc/block-patterns.php`:
  - `emdb_nav_links_markup()`: navigation links (Articles plus categories from the `emdb_nav_categories` filter, default `training`, `racing`, `analysis`), used by the header and footer.
  - `emdb_post_card_markup()`: the post card (3:2 image, category eyebrow, title, optional excerpt, meta row).
  - `emdb_post_meta_markup()`: date · reading time.
  - `emdb_posts_grid_markup()`: Query Loop that inherits the page's query, as a responsive card grid. Used by the `emdb/posts-grid` pattern (archive, author, home, index) and `emdb/posts-grid-search` (search; only the no-results text differs).
- `front-page.html`: a screen-reader-only `h1`, then the `emdb/front-page-posts` pattern (the latest post as a feature, then the next 6 as cards), then the Home page's own `post-content` (the `dwb/about-block`) on a full-width `surface` band.
- `parts/header.html` and `parts/footer.html` are just the `emdb/header-default` and `emdb/footer-default` patterns. The header is sticky and uses core `navigation` (its own mobile overlay; no theme JS) and an expanding `search`. Template parts or templates customized in the Site Editor are stored in the database and override these files; if a change doesn't show up, check for a customized `wp_template`/`wp_template_part` and reset it.
- **Reading time** is a block bindings source, `emdotbike/reading-time` (`emdb_register_block_bindings()` in `functions.php`, words ÷ 200, at least 1). Templates bind a `core/paragraph`'s content to it; it reads `postId` from block context, so it works inside Query Loops.
- Logos in patterns carry `class="no-lazyload"`: the Smush plugin otherwise swaps the `src` for a placeholder at the image's natural width (328px), which breaks the header layout.
- WordPress's flow-layout rules (`:where(.is-layout-flow) > *` block gap) have zero specificity, so any theme rule that sets `margin` on a block (or an element reset like `p { margin: 0 }`) overrides the block gap. Only reset margins you mean to.

### functions.php

- theme supports (no menus, sidebars, custom header or custom background: block themes don't render them); no custom image sizes (cards crop with the featured image block's `aspectRatio`)
- asset enqueues: `build/style-index.css` on `enqueue_block_assets` (front end and editor), `assets/js/emdotbike.js` (back-to-top button only) on the front end
- `emdb_archive_title_prefix()`: the prefix core/query-title prints before `<span>Title</span>`, shown by CSS as a small label ("Articles related to" on category/tag pages, no colon)
- `emdb_search_posts_only()`: search lists posts only, newest first
- `emdb_hide_content_post_header()`: hides `dwb/post-header` and `dwb/read-time` blocks left in old post content on single posts, because `single.html` renders the title, meta and reading time
- the reading-time bindings source, login page customization, back-to-top button, excerpt "more" (just an ellipsis)

## History worth knowing

The `release/0.3.0` merge into `main` (`3801f18`, 2023) dropped about 290 lines from `functions.php`, including the ACF block registration that the templates rely on. If something referenced by a template or block seems to be missing, check `git show f394e64:functions.php`, the pre-merge version, before rewriting it.
