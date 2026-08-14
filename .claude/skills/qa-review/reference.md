# QA Review — Check Catalog & Detection Recipes

Reference for the `qa-review` skill. Theme-agnostic. Every check is phrased so it adapts to the stack confirmed in Step 0. Severity: 🔴 critical / 🟠 major / 🟡 minor / 🔵 nit.

---

## Detection Recipes (Step 0)

Run these read-only before asking the confirm questions. Pre-fill answers from what you find.

| What | How to detect |
|------|---------------|
| ACF mode | `acf-json/` dir + `acf/settings/save_json`/`load_json` filters ⇒ admin-UI sync. `acf_add_local_field_group(` or a composer lib (`*/acf-field-group-composer`, `ACFComposer::registerFieldGroup`) ⇒ code-first. Both ⇒ mixed. No `get_field`/no groups ⇒ no ACF. |
| Flexible layouts | Grep `'flexible_content'`; collect every `'name' =>` inside its `layouts`. |
| Block template mapping | Read the render loop (usually `page.php` / a section loop): how is `acf_fc_layout` turned into a file path? Note the rule before judging C1/C6. |
| Field-builder fns | Grep the function names referenced as `sub_fields` / used to assemble groups. |
| Bundler | `webpack.config.*` / `vite.config.*` / `gulpfile.*` + `package.json` scripts. |
| Preprocessor | `.scss`/`.less` files + corresponding loader/compiler in config. |
| Output dir | Bundler `output.path` / build config (e.g. `dist/`, `build/`, `assets/dist/`). |
| Gutenberg blocks | `register_block_type(`, `block.json`, `register_block_type_from_metadata`. |
| Naming conventions | Derive the dominant function prefix, field-name casing (kebab/snake), and helper accessors (e.g. a `get()` / `get_array_value()` wrapper) from existing code. Confirm with user — never assume. |
| Text domain | The string used in `__()`, `_e()`, `_x()`. |

**Conventions are detected, then confirmed — not hardcoded.** If the theme uses different names than another theme, the checks below still apply; only the concrete identifiers change.

---

## A. ACF registration & sync

- **A1** Every field group has a source in code OR an `acf-json` export. Group living only in DB/admin with no source ⇒ lost on deploy. 🔴
- **A2** Sync wiring matches the mode. Admin-UI authoring ⇒ require `acf-json/` (writable) + `save_json`/`load_json` filters. Code-first ⇒ require NO stray `acf-json/` silently overriding code (drift between JSON and PHP). 🟠
- **A3** Code-first with a composer lib that auto-generates keys ⇒ no manual `'key' =>`. Raw `acf_add_local_field_group` ⇒ keys must be present, prefixed (`field_`/`group_`), and unique. 🟠
- **A4** Key / parent-name uniqueness. Duplicate keys collide silently. Groups reusing the same field-builder functions must use distinct parent `name`s so generated keys stay unique. 🔴
- **A5** If a lib is used, its autoloader (`vendor/autoload.php`) is required before first use, and the class/function exists. 🔴
- **A6** Field/options registration on the right hook (`acf/init`; `acf_add_options_page` inside it). 🟠
- **A7** ACF assumed but no `function_exists('get_field')` / plugin-active guard where the plugin could be inactive. 🟡

## B. ACF field structure vs template usage (return_format mismatch)

Method: for each field, note declared `type` + `return_format`, then grep its `name` across templates and compare the access pattern.

- **B1** Image/file: `return_format => 'id'` but code uses `$v['url']`/`$v['sizes']`; or `'array'`/`'url'` but value passed to `wp_get_attachment_image($v)` as an id. 🔴
- **B2** `post_object`/`relationship`: `id` vs `object` must match — `$v->post_title` needs object; `get_post($v)` / `get_permalink($v)` needs id. 🔴
- **B3** `link`: `return_format => 'array'` consumed as `['url']`/`['title']`/`['target']`, not as a bare string (and vice-versa). 🟠
- **B4** `select`/`radio`/`checkbox`/`true_false`: `return_format` (value / label / array) matches how the value is compared or printed. 🟡
- **B5** `repeater`/`group`/`flexible_content`/`gallery` iterated as rows; every referenced sub-field name actually exists in the definition. 🟠
- **B6** Options coherent with type — `wysiwyg` output through `wp_kses_post`; image has sensible `preview_size`/`library`; number stored vs cast. 🟡
- **B7** Field read without an empty/`isset` guard where empty is a valid state (notices / broken markup). 🟡

## C. Blocks — ACF Flexible Content (when used)

- **C1** Each layout `name` maps to an existing template/partial per the **detected** mapping rule. Mismatch ⇒ renders nothing. 🔴
- **C2** Each layout's field-builder function exists and is referenced where layouts are registered. 🟠
- **C3** Field names follow the theme's detected casing/prefix convention consistently. 🟡
- **C4** Shared block-settings/helper wrappers (if any) used identically on the fields side and the template side; no manual markup duplicating what the helper already emits (padding/bg/id/visibility/etc.). 🟠
- **C5** Template reads tolerate every render context the theme supports (e.g. `$args` from the loop vs standalone `get_field()`) via the detected accessor pattern. 🟠
- **C6** No orphan block templates (template with no layout) and no layouts pointing to a missing template. 🔴
- **C7** Attachment id-vs-array convention applied consistently across markup. 🟡

## D. Gutenberg custom blocks (when used)

- **D1** `register_block_type` resolves to a real `block.json`; declared `editorScript`/`script`/`style`/`viewScript` handles exist / are enqueued. 🔴
- **D2** Dynamic `render_callback` escapes output; attributes typed with defaults. 🟠
- **D3** `block.json` `name` is namespaced (`vendor/block`); `category`/`supports`/`apiVersion` valid. 🟡
- **D4** If the theme restricts allowed block types, registered custom blocks aren't hidden by the allowlist. 🟠
- **D5** Gutenberg disabled in the theme but custom-block code remains ⇒ dead code. 🟡

## E. Page templates

- **E1** Each template file has a `Template Name:` header. Missing ⇒ never selectable. 🔴
- **E2** Template-specific ACF `location` (`page_template ==`) value matches the template file slug. 🟠
- **E3** The render/block loop loads partials safely; a missing partial is handled (no fatal/empty). 🟠

## F. Post types & taxonomies

- **F1** `register_post_type` / `register_taxonomy` on `init` (not `acf/init` or too late). 🟠
- **F2** CPT slug ≤20 chars, lowercase, not a reserved key; args coherent (`public` / `show_in_rest` for block editor / `has_archive` / `supports`). 🟡
- **F3** Taxonomy `object_type` references a registered CPT slug. 🟠
- **F4** ACF group bound by `post_type ==` / taxonomy term targets a registered slug — typo ⇒ fields never appear. 🔴
- **F5** Labels and text domain consistent. 🟡
- **F6** No `flush_rewrite_rules()` on every `init` (flush only on activation). 🟡

## G. Dead / unused code

- **G1** Style partials not `@import`ed by the main stylesheet (orphan) 🟡; imports pointing to a missing partial 🔴.
- **G2** JS modules never imported/executed by an entry. 🟡
- **G3** PHP functions/files defined but never called/registered (incl. auto-loaded files that register nothing). 🟡
- **G4** Template partials never `get_template_part`'d / included. 🟡
- **G5** Scaffold/example leftovers shipped (`*-example.php`, sample CPT/shortcode/AJAX). 🔵
- **G6** Empty rulesets, large commented-out blocks, CSS custom properties/vars defined but never referenced. 🔵
- **G7** `package.json` dependencies never imported anywhere. 🔵

## H. Assets & build

- **H1** Asset `url()` paths resolve relative to the **final compiled output location** for the detected bundler (e.g. css-loader `url:false` ⇒ paths must be authored relative to output, not source). 🟠
- **H2** Enqueues point to existing built files; cache-busting via theme version / `filemtime`. 🟠
- **H3** No runtime references to source paths (`src/`) — only built output / static asset dirs. 🔴
- **H4** Build command succeeds — suggest as manual verification (not run during report-only audit). 🟡

## I. Security / output escaping

- **I1** Escape per type: text `esc_html`, rich `wp_kses_post`, URL `esc_url`, attribute `esc_attr`, id `(int)`. Unescaped dynamic output ⇒ 🔴.
- **I2** AJAX/REST handlers: nonce verification + capability check + sanitized input; respond via `wp_send_json_*`. 🔴
- **I3** SVG / extra upload allowances sanitized and capability-gated. 🟠
- **I4** No raw superglobals echoed; no SQL without `$wpdb->prepare`. 🔴

## J. General WP/PHP hygiene

- **J1** One consistent text domain across all i18n calls. 🟡
- **J2** No debug leftovers (`var_dump`, stray `error_log`, `console.log`, `dd(`). 🔵
- **J3** Functions prefixed/namespaced to avoid global collisions. 🟡
- **J4** No accidental output (closing `?>` with trailing whitespace, BOM). 🔵
- **J5** No duplicate `add_action`/`add_filter` for the same callback; add/remove paired. 🟡
- **J6** No Cyrillic (or other non-English) characters anywhere in code — identifiers, strings, comments, slugs, labels, commit-facing text. Codebase is English-only. Grep `[А-Яа-яЁё]` across all source (`.php`/`.js`/`.scss`/`.json`/templates). Any hit ⇒ 🟠 (user-facing string / identifier) or 🔵 (comment only). Report each `path:line` with the offending substring. Translatable UI copy belongs in English source strings passed through i18n, not literal Cyrillic. 🟠

---

## Report format

Chat only, grouped by category letter. One line per finding:

```
A2  inc/acf.php:12: 🟠 major: code-first ACF but acf-json/ dir present and loaded — JSON silently overrides PHP on save. Remove acf-json sync or pick one source of truth.
C1  template-parts/blocks/promo.php: 🔴 critical: layout "promo-banner" registered but template file is "promo.php" — block renders nothing. Rename file to match layout name.
```

No praise. No scope creep. No fixes applied. Close with a short "Suggested verification" list (build command, load admin, render a page).
