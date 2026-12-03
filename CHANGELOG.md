# Changelog

All notable changes to this plugin are documented in this file.
This project adheres to [Semantic Versioning](https://semver.org/).

<!-- new releases inserted below this line -->

## [1.0.2] - 2026-12-03

### Maintenance
- rename user-facing branding to Wicket Private Content
- use standard languages directory


## [1.0.1] - 2026-12-03

### Fixed
- **ui:** role panel hidden on load for role-restricted posts
- **security:** patch CVE-2025-10720 and CVE-2025-4390

### Documentation
- use canonical GPL-2.0 license text

### Maintenance
- add release bot ci scripts
- remove vendor branding and upsell surfaces
- **BREAKING** rebrand as Wicket Private Content
- import upstream wp-private-content-plus 3.6.2


## [1.0.0] - 2026-12-03

### Fork
- Import of upstream `wp-private-content-plus` 3.6.2 (last version released before the plugin was closed on wordpress.org on 2025-08-05).
- Upstream was written by Rakhitha Nimesh and released under GPLv2 or later. This fork continues under the same license; see LICENSE.
- Rebrand to Wicket Private Content. All upstream internals are preserved for zero-migration compatibility: `wppcp_*` prefixes, post meta keys, options, database tables, shortcodes and text domain.

### Security
- CVE-2025-10720: global password protection bypassed by a static client-set cookie. Access now requires an HMAC token derived from the site password and the auth salt; feeds are gated separately.
- CVE-2025-4390: restricted posts leaked title and excerpt through archive, search and feed loops. Restricted post objects are now redacted in every loop and `get_the_excerpt` is filtered.

### Fixed
- REST visibility checks return a `WP_REST_Response` instead of a `WP_Error`, which fatals other `rest_prepare_*` filters such as WPML.

### Removed
- All vendor branding, wpexpertdeveloper.com links, PRO upsell screens and the addons feed from the admin surface. Credits for the upstream author live in this changelog and LICENSE only.
