---
name: qa-review
description: Use when the user asks to QA, review, audit, or check a WordPress theme's code for ACF, block, custom-post-type, taxonomy, page-template, asset build, dead-code, or security correctness. Triggers on "QA", "code review", "audit", "проверь проект/код".
---

# QA Review (WordPress / ACF themes)

## Overview

Audits **any** WordPress theme for correctness and quality. Theme-agnostic: hardcodes no theme-specific names — it **detects** the stack and conventions, confirms with the user, then runs checks adapted to what it found. Read-only: it **reports**, it never edits.

This repo is one possible shape, never the assumed one. Always detect.

Full check catalog + detection recipes: [reference.md](reference.md). Load it before auditing.

## Workflow

Follow in order. Use TodoWrite to track the 4 steps.

### Step 0 — Detect, then Confirm (ALWAYS, before any audit)

Do a read-only sweep (Glob/Grep) to infer the stack, then call `AskUserQuestion` to confirm/correct. **Hard rule: `AskUserQuestion` allows MAX 4 options per question.** Pre-fill the detected answer as the first option. Ask these (each ≤4 options):

1. **ACF mode** — code-first PHP (`acf_add_local_field_group` / composer lib) / admin UI + `acf-json` sync / mixed / no ACF.
2. **Block system** — ACF Flexible Content / page-template partials / Gutenberg custom blocks (`register_block_type`+`block.json`) / mix.
3. **Bundler + preprocessor** (combined to stay ≤4) — webpack+SCSS / vite+SCSS / gulp or other / none (plain CSS). User refines via "Other".
4. **Confirm detected conventions** — yes, use detected / correct ACF+block naming / correct asset paths / re-detect. Put the inferred function prefix, field-name casing, asset output dir, and helper accessors in the **question body** so the user can confirm or override via "Other".

Detection recipes are in [reference.md](reference.md). Never assume conventions — derive them from existing code, then confirm.

### Step 1 — Build inventories

Cross-referencing is how most bugs surface. Build with Glob/Grep:
- ACF field groups + each field's `type` and `return_format`
- Flexible-content layouts (`'name' =>` inside `flexible_content` registrations)
- Block template files + the render loop's `layout → file` mapping rule
- Field-builder functions and where layouts reference them
- Stylesheet `@import`s vs partial files; JS entry imports vs module files
- CPT / taxonomy registrations; enqueue handles vs built files; page-template `Template Name:` headers

### Step 2 — Run checks

Run every check from [reference.md](reference.md) relevant to the confirmed stack. Cross-reference inventories for orphans and mismatches. **Read each file before citing a line — never invent line numbers.**

### Step 3 — Report (chat only)

Group findings by catalog category. One line per finding:

```
path:line: <emoji> <severity>: problem. fix.
```

Severity: 🔴 critical / 🟠 major / 🟡 minor / 🔵 nit. No praise, no scope creep, no fixes applied. End with suggested manual verification (e.g. `npm run build`, load wp-admin, check a block renders).

## Rules

- Report-only. Do not edit, do not run the build or PHP during the audit.
- Detect and confirm before auditing — skipping Step 0 is a violation.
- Every finding must cite a real `path:line` you actually read.
- Skip checks for stack the theme doesn't use (e.g. no Gutenberg → skip section D, but flag leftover block code as dead).
