# Wicket Private Content

Restricts posts, pages, WooCommerce products and any custom post type by user role, with per-post visibility settings in the editor. Wicket-maintained fork of WP Private Content Plus, which was closed on wordpress.org on 2025-08-05 (security issue) and is no longer maintained by its vendor.

## Origin

- Upstream: `wp-private-content-plus` 3.6.2 by Rakhitha Nimesh (GPL-2.0-or-later), imported pristine in the first commit.
- The upstream plugin is dead: closed on wp.org, vendor inactive since ~2021. Wicket maintains this fork from here on.
- The security patches we had already applied to our vendored copies (see Changelog 1.0.0) are part of this repository's history as reviewable commits.

## Compatibility surface (do not change casually)

Sites migrated from WP Private Content Plus keep all existing data and integrations with no migration step, because this fork preserves upstream internals by design:

- Post meta keys: `_wppcp_post_page_visibility`, `_wppcp_post_page_roles`, `_wppcp_post_page_allowed_users`, `_wppcp_post_page_redirection_url`, and all other `_wppcp_*` meta.
- Options: `wppcp_options`, `wppcp_plugin_data`, and the `wppcp_private_page` / `wppcp_group_users` tables.
- PHP API: all `wppcp_*` functions, `WP_Private_Content_Plus`, `WPPCP_*` classes, constants (`WPPCP_VERSION`, `WPPCP_PLUGIN_DIR`, ...), and every `wppcp_*` action and filter. The theme, base plugin, memberships, admin hub and new-order-wizard consume these.
- Shortcodes: all ten `wppcp_*` shortcodes keep their names.
- Text domain: `wppcp`. Do not rename it; the UI string catalogue depends on it.

Renaming any of the above is a breaking, coordinated, stack-wide change. Flag it `feat!:` and `#major` if ever proposed.

## Security patches carried by this fork

- CVE-2025-4390: restricted post content leaked through archive, search and feed loops. Restricted posts are redacted in every loop, and `get_the_excerpt` is filtered.
- CVE-2025-10720: global password protection was bypassable by setting a static client-side cookie. Access is now granted only on an HMAC token derived from the site password and the auth salt, and feeds are gated separately.

Upstream never shipped fixes; both CVEs were published after the wp.org closure.

## Known upstream bugs carried intentionally

- In the editor, the "Allowed User Roles" panel stays hidden on load for posts already set to "Selected User Roles" until the visibility dropdown is toggled (broken inline style in the restriction metabox templates). Slated for an early follow-up fix.

## Migration from WP Private Content Plus

1. Install `wicket-wp-private-content` (do not activate yet).
2. Deactivate `wp-private-content-plus`.
3. Activate `wicket-wp-private-content`.
4. Delete the old plugin once verified.

Settings, post meta, shortcodes and REST behavior carry over unchanged.

## Vendor documentation

Upstream feature documentation (still accurate for most features): https://www.wpexpertdeveloper.com/wp-private-content-plus-documentation/
