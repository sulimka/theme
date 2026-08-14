---
name: format-code
description: Format and lint this theme's code to the WordPress Coding Standards (PHP via PHPCS/WPCS, SCSS via Stylelint, JS via ESLint+Prettier). Auto-corrects what it can and reports the rest. Use when the user asks to format, lint, fix formatting/style, "apply coding standards", clean up whitespace/indentation, or "форматирование / поправь стиль / приведи к стандарту".
---

# Format Code (WordPress Coding Standards)

## Overview

This theme enforces one strict style across the whole team:

- **PHP** → PHP_CodeSniffer + WordPress Coding Standards (`phpcs.xml.dist`)
- **SCSS** → Stylelint + `@wordpress/stylelint-config` (`.stylelintrc.json`)
- **JS** → ESLint + `@wordpress/eslint-plugin` with Prettier (`.eslintrc.json`, `.prettierrc.json`)

All three are wired to npm scripts. This skill runs the auto-fixers, then reports anything
that must be fixed by hand. **It never weakens the rulesets** to make lint pass.

## Prerequisites (check first)

- **Node 18+** is required for Stylelint/ESLint. The default shell Node may be older — if
  `node -v` is < 18, load a newer one first (e.g. `nvm use 22`). PHPCS needs only PHP.
- Tooling installed? If `vendor/bin/phpcs` is missing, run `composer install`. If
  `node_modules/.bin/stylelint` is missing, run `npm install`.

## Workflow

Use TaskCreate/TaskUpdate to track these steps.

### Step 1 — Auto-fix

Run the formatters (from the theme root):

```bash
npm run format        # runs format:css → format:js → format:php
```

Or target one language: `npm run format:css`, `npm run format:js`, `npm run format:php`.
`format:php` runs `phpcbf` (exits non-zero after fixing — that is expected, not a failure).

### Step 2 — Lint and report what remains

```bash
npm run lint          # runs lint:css → lint:js → lint:php (non-zero if anything remains)
```

Report every remaining violation grouped by file, one line each:

```
path:line: <severity>: <sniff/rule> — problem. suggested fix.
```

The auto-fixers handle whitespace, indentation, quotes, and spacing. What typically remains
needs judgment: output **escaping** (`WordPress.Security.EscapeOutput`), **Yoda conditions**,
**doc-comment** blocks, **global prefixing** (`stheme_` for functions/vars, `stheme_`
for constants), input **sanitization/nonces**, and SCSS specificity ordering.

### Step 3 — Fix by hand (on request, or by default on changed files)

By default operate on the git-changed files (`git status`), unless the user asks for the
whole theme. Apply the correct fix per violation:

- **Escaping**: `esc_html()` (text), `esc_attr()` (attributes), `esc_url()` (URLs),
  `wp_kses_post()` (rich/WYSIWYG/menu HTML). Trusted inline SVG from `get_inline_svg()` must
  NOT be `esc_html`'d — use a justified `// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- reason`.
- **Yoda**: constant on the left (`'x' === $var`).
- **Prefixing**: rename the exact global phpcs names; update same-file uses. The helper API
  (`get`, `get_array_value`, `get_image_src`, `get_inline_svg`) is intentionally exempt in
  `phpcs.xml.dist` — do NOT rename it.
- **Doc comments**: `/** */` file header with `@package stheme`; function docblocks with
  `@param` / `@return`.
- Re-run the relevant `lint:*` after fixing; iterate to **0 errors, 0 warnings**.

## Rules

- Never edit `dist/`, `vendor/`, `node_modules/`, or `assets/` (they are ignored by config).
- Never disable security sniffs (`WordPress.Security.*`) or add blanket `phpcs:disable` /
  `stylelint-disable` to force a pass. Inline, single-line, **justified** ignores are allowed
  only for genuinely trusted output (e.g. inline SVG) or unavoidable API constraints.
- Escaping and sanitization change what is output — verify you did not break rendering.
- Keep a formatting-only pass in its own commit, separate from logic changes.
- After a large PHP pass, confirm nothing broke: `php -l` on changed files and `npm run build`.
