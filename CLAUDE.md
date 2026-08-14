# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Commands

```bash
# Development (watch mode)
npm start

# Production build
npm run build

# Lint (css + js + php)
npm run lint          # or lint:css / lint:js / lint:php individually
# Auto-fix formatting (stylelint --fix, eslint --fix, phpcbf)
npm run format        # or format:css / format:js / format:php

# Deploy to staging / live
npm run deploy:staging
npm run deploy:live

# Package theme as zip (outputs stheme.zip one level up)
npm run zip
```

Deployment requires a `.env` file based on `.env.example` with `STAGING_FTP_*` and `LIVE_FTP_*` credentials.

Before deploying, run `npm run build` — the deploy script sends the `dist/` folder as-is.

The `format-code` skill wraps the lint/format tooling (PHPCS/WPCS, Stylelint, ESLint+Prettier); the `qa-review` skill runs a structured audit of ACF/blocks/CPTs/assets/security.

## Dependencies

- **Composer**: `flyntwp/acf-field-group-composer` (ACF field composition). Dev-only: PHPCS + WPCS + PHPCompatibility.
- **npm**: build tooling (Webpack 5, Babel, Sass, mini-css-extract). Runtime dep: `swiper` (testimonials slider).
- **Plugins (not in Composer)**: ACF Pro and **ACF Extended (ACFE)** — flexible-content layouts rely on ACFE features (`acfe_flexible_modal`, `acfe_flexible_layouts_thumbnails`).

## Architecture

### PHP loading order (`functions.php`)
`inc/acf.php` → `inc/helpers.php` → `inc/shortcodes.php` → `inc/ajax.php` → `inc/post-types.php` → `inc/taxonomies.php` → `inc/theme-hooks.php`

Each of these loaders uses `glob()` to auto-require all `.php` files from their respective subdirectory, so dropping a new file into the right folder is sufficient — no manual registration needed.

### ACF bootstrap (`inc/acf.php`)

Loads the Composer autoloader, registers a **Theme Options** parent options page (`theme-options`), then auto-loads all `.php` files from five folders:
`inc/acf/blocks/` → `inc/acf/templates/` → `inc/acf/post-types/` → `inc/acf/options/` → `inc/acf/block-settings/`.

Uses [`flyntwp/acf-field-group-composer`](https://github.com/flyntwp/acf-field-group-composer). Field keys are **auto-generated** — never add `key` manually.

Structure:
- `inc/acf/blocks/` — pure PHP functions (`stheme_acf_fields_*(): array`) that return field arrays with no registration. These are the single source of truth for each block's fields.
- `inc/acf/templates/` — field group registrations for page templates. `page-blocks.php` registers a `flexible_content` field (name **`page-blocks`**) for the default page template, calling the block functions for each layout's `sub_fields`.
- `inc/acf/post-types/` — field group registrations scoped to specific post types (testimonials, reusable-blocks, popups).
- `inc/acf/options/` — options sub-pages under Theme Options (header, footer, 404, scripts).
- `inc/acf/block-settings/` — the modular block-settings system (see below).

**Key uniqueness**: `page-blocks.php` uses field name `page-blocks`; `reusable-blocks.php` uses `reusable-blocks`. Different names ensure ACFComposer generates unique keys across both groups even though they share the same block functions.

### Block Settings system (`inc/acf/block-settings/`)

Every block can opt into a shared set of "Settings" controls (spacing, background, id, extra classes, visibility) without duplicating field definitions. Two helpers in `block-settings.php` drive it:

- **`stheme_block_fields( array $content_fields, array $settings = ['spacings'] ): array`** — wraps the block's content fields in a "Content" tab and, when `$settings` is non-empty, appends a "Settings" tab plus each setting's fields. Use this as the return value of every `stheme_acf_fields_*()` block function.
- **`stheme_block_attrs( $args, array $settings, string $base_class = '' ): array`** — returns the assembled `<section>` attribute string (`id`/`class`/`style`), already `esc_attr`'d. The output is echoed directly onto the block's root `<section>`.

Available setting keys: **`spacings`, `background`, `id`, `classes`, `visibility`**. Each key is backed by its own file (e.g. `spacings.php`) defining two functions:
- `stheme_block_setting_{key}_fields(): array` — the ACF fields for that setting.
- `stheme_block_setting_{key}_attrs( $args ): array` — returns `['styles' => [], 'classes' => [], 'id' => '']` contributions.

Pass the **same key array** on both the ACF side and the template side. Drop a new file following that convention to add a setting — no other changes needed.

The emitted attributes are consumed by SCSS: `src/scss/layout/_section.scss` reads the `--section-pt*/--section-pb*/--section-bg/--section-text` custom properties, and visibility utilities (`.is-hidden-desktop/tablet/mobile`) live in `src/scss/utilities/_display.scss`.

### Page rendering (`page.php`)

`get_field('page-blocks')` returns the flexible content rows. Each row's `acf_fc_layout` name is used as the template slug and loaded from `template-parts/blocks/`. The block data array is passed directly as `$args`.

### Block templates (`template-parts/blocks/`)

Each block template reads its fields at the top using `get_array_value($args, 'field-name', get('field-name'))`. This works for both contexts — when `$args` is populated (called from `page.php` or `reusable-block.php`) and when it is empty (rendered standalone). `get()` (see Helpers) reads an ACF field, returning `null` when empty.

The root element is a `<section>` whose attributes come from `stheme_block_attrs()`:

```php
<section <?php echo stheme_block_attrs( $args, array( 'spacings', 'background', 'id', 'classes', 'visibility' ), 'image-text | section' ); ?>>
```

Images are passed as attachment IDs (`return_format => 'id'`). Templates use `wp_get_attachment_image()` for numeric IDs.

### Reusable Blocks post type

The `reusable-blocks` CPT lets editors build a reusable set of blocks. On any regular page, the `reusable-block` flexible content layout contains a `post_object` field named **`reusable-block-post`**. At render time, `template-parts/blocks/reusable-block.php` reads `$args['reusable-block-post']`, fetches `get_field('reusable-blocks', $post_id)` from the selected post, and renders its blocks using the same block-template loop.

### Custom post types (`inc/post-types/`)

- **`testimonials`** — public, supports title only; ACF fields: `author-name`, `author-position`, `content` (wysiwyg).
- **`reusable-blocks`** — private (admin-only), supports title only; ACF field: `reusable-blocks` flexible content.
- **`popups`** — private (admin-only), supports title only; ACF fields: `popup-id` (required), `autoopen` (delay in seconds), `content` (wysiwyg), `form-shortcode`.

### Popups

Published popups render site-wide. `inc/theme-hooks/render-popups.php` hooks `wp_footer` to load `template-parts/popups.php`, which queries all published `popups` and outputs each as a `<dialog class="popup" id="{popup-id}">`. Popups are opened via links to `#{popup-id}` (or auto-open after `data-autoopen` seconds). Behavior is driven by `src/js/popup.js`.

### Theme Options (`inc/acf/options/`)

Parent page `theme-options` is registered in `inc/acf.php`; each file in `inc/acf/options/` adds a sub-page and its fields:
- `header.php` → `theme-options-header` (CTA button)
- `footer.php` → `theme-options-footer` (description, company name, `social_links` repeater)
- `404.php` → `theme-options-404` (content, button)
- `scripts.php` → `theme-options-scripts` (custom scripts, see below)

Read option values with `get('field-name', true)` (the `true` selects the options context).

### Custom scripts injection

`inc/acf/options/scripts.php` exposes four code textareas — `scripts-header`, `scripts-body-top`, `scripts-body-bottom`, `scripts-footer`. `inc/theme-hooks/output-custom-scripts.php` echoes them verbatim at `wp_head`, `wp_body_open`, and `wp_footer`. `inc/theme-hooks/scripts-options-code-editor.php` attaches a CodeMirror editor (via `wp_enqueue_code_editor`) to those `.stheme-code-field` textareas in admin.

### Helpers (`inc/helpers/`)

- **`get( string $field, bool $options = false ): mixed`** — reads an ACF field, or an ACF option when `$options` is true; returns `null` when empty. Preferred over calling `get_field()` directly in templates.
- **`get_array_value( $array, $key, $default )`** — safe array access with fallback; used with `get()` for the dual-context block pattern.
- **`get_image_src( $filename )`** — resolves a theme asset image URL (used for ACFE layout thumbnails).
- **`get_inline_svg( $name )`** — returns inline SVG markup from bundled assets.

### Templates & template parts

- `header.php` / `footer.php` are thin: `header.php` opens `<html>`/`<body>` and delegates to `template-parts/header/header.php` (which pulls in `logo`, `menu`, `cta`, `mobile-menu`); `footer.php` loads `template-parts/footer.php` and closes the wrapper `div` opened after `wp_body_open()`.
- Page templates live in `page-templates/`:
  - default `page.php` (no template header) — renders the `page-blocks` flexible content.
  - `content-page.php` (**Template Name: Content Page**) — simple title + `the_content()`.
  - `template-example.php` — starter example.

### Assets

Static assets live in `assets/` (theme root) — **not** inside `src/`. SCSS `url()` paths must be relative to the final CSS output at `dist/css/main.min.css`, so they use `../../assets/...`. `css-loader` is configured with `url: false` so webpack does not attempt to process or copy these references.

SCSS is organized CUBE-style under `src/scss/` (`functions/`, `mixins/`, `global/`, `layout/`, `parts/`, `blocks/`, `utilities/`), entry `src/scss/main.scss`. JS entry is `src/main.js`, importing `popup.js`, `mobile-menu.js`, `testimonials.js` (Swiper) and `header-submenu.js`.

Built output goes to `dist/` (`dist/main.min.js`, `dist/css/main.min.css`).

### Adding a new block

1. Create `inc/acf/blocks/my-block.php` with a `stheme_acf_fields_my_block(): array` function whose return value is `stheme_block_fields([ ...content fields... ], ['spacings', 'background', 'id', 'classes', 'visibility'])`.
2. Add a layout entry to `inc/acf/templates/page-blocks.php` (and `inc/acf/post-types/reusable-blocks.php` if needed) calling the function for its `sub_fields`.
3. Create `template-parts/blocks/my-block.php` reading fields via `get_array_value($args, 'field-name', get('field-name'))`, with a root `<section>` using `stheme_block_attrs($args, [...same keys...], 'my-block | section')`.

### Adding a new page template

1. Create `page-templates/template-name.php` with `/* Template Name: ... */` header.
2. Optionally create `inc/acf/templates/template-name.php` for template-specific ACF fields (auto-loaded).
