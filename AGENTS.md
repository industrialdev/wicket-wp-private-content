# Repository Guidelines

## What This Plugin Is

Wicket Private Content (`wicket-wp-private-content`), a Wicket-maintained fork of WP Private Content Plus. Restricts posts, pages, WooCommerce products and custom post types by user role with per-post editor settings. Upstream (wp-private-content-plus) was closed on wordpress.org on 2025-08-05 and abandoned; Wicket owns this fork.

Zero-migration compatibility with upstream is a hard design rule: keep the `wppcp_*` function/class/filter/shortcode names, `_wppcp_*` post meta, `wppcp_options` option, `wppcp_private_page`/`wppcp_group_users` tables and the `wppcp` text domain. The theme and several stack plugins consume these directly. See README.md before touching any of them.

## Documentation

The Atlas knowledge base holds the full engineering documentation for the whole Wicket stack. A package doc for this plugin is pending; when created it will live at `atlas://packages/wicket-wp-private-content.md`. Until then this file and README.md are the source of truth.

## Release process

Merges to `main` trigger `.github/workflows/release.yml` (wicket-release-bot): version bump, CHANGELOG update and git tag. Never bump versions by hand. Mark breaking changes `feat!:` plus `#major` in the PR title; docs/tooling merges use `#norelease`.

## Stack rules

See `wicket-wp-stack/AGENTS.md` at the workspace root: branch workflow, atomic per-repo commits, PR discipline, and the rule that client sites must never break on upgrade.
