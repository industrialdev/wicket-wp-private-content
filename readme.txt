=== Wicket Private Content ===
Contributors: wicket
Tags: private content, restrict content, user role, content restriction, members only, woocommerce
Requires at least: 6.0
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Restrict posts, pages, WooCommerce products and custom post types by user role. Wicket-maintained fork of WP Private Content Plus.

== Description ==

Wicket Private Content protects site content based on user roles and login state. Editors choose a per-post visibility (Everyone, Guests, Members, Selected User Roles, Selected Users) and optional redirection. Works with posts, pages, WooCommerce products, and any public custom post type. Carries the Wicket security fixes for CVE-2025-4390 and CVE-2025-10720, which upstream never shipped.

This is a maintained fork of WP Private Content Plus by Rakhitha Nimesh (GPLv2 or later), adopted after upstream was closed on wordpress.org on 2025-08-05. All data, settings, shortcodes and integrations of the original plugin keep working: deactivate the old plugin and activate this one, no migration needed.

== Installation ==

1. Install the plugin but leave it deactivated.
2. Deactivate WP Private Content Plus.
3. Activate Wicket Private Content.
4. Verify, then delete the old plugin.

== Changelog ==

= 1.0.0 =
* Fork of wp-private-content-plus 3.6.2, rebranded as Wicket Private Content. All internal names, meta keys, options, shortcodes and text domain kept for zero-migration compatibility.
* Security fix (CVE-2025-10720): global password protection no longer bypassable via a static client-side cookie; access requires an HMAC token derived from the site password.
* Security fix (CVE-2025-4390): restricted posts are redacted in archive, search and feed loops; excerpts filtered.
* Fix: REST visibility checks return a proper 403 response without fataling other rest_prepare filters (WPML).

= 3.6.2 (upstream) =
* Fix bug related to searching restricted posts

= 3.6.1 (upstream) =
* Fix bug related to REST API access

= 3.6 (upstream) =
* Remove deactivation popup, template issue fix in attachments
