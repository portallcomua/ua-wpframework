# Changelog

## 0.7.0-beta.6 (updater cache fix)
- Clear the custom GitHub release cache whenever WordPress runs a manual theme-update check.
- Reduce negative-response caching to two minutes so a release published after an earlier check becomes discoverable quickly.


## 0.7.0-beta.4 (logo color and update verification build)
- Fixed logo color quantization for bright RGB channels and protected manually locked primary colors.

## 0.7.0-beta.3 (locale and update verification build)
- Compiled and validated both uk and uk_UA translation catalogs for WordPress locale compatibility.

## 0.7.0-beta.2 (update-path verification build)
- Version-only follow-up release used to verify WordPress beta-channel Update Now from beta.1.

## 0.7.0-beta.1 (test build — not production certified)
- Added Smart Color System with preset palettes, per-token color controls, manual locks, derived design tokens and dominant-color sampling from the configured logo when GD is available.
- Added Starter Templates catalog for business, SaaS/product, portfolio, promotional, news/media, magazine/blog and WooCommerce store layouts.
- Added safe, repeatable Demo Importer: missing pages only, existing pages are preserved, starter navigation is created without replacing an assigned menu, and optional WooCommerce sample products are available only when WooCommerce is active.
- Added rollback for importer-created pages and products, restoration of front-page/menu assignment, and guarded removal of an unchanged generated menu.
- Kept existing Customizer, layout, widgets and Visual Builder source in place.
- Added a separate beta update channel: beta builds see only GitHub prereleases and require manual updates; stable sites continue to see stable releases only.
- Removed the unused BizMoney auto-deploy workflow from the test branch; no deployment is run.
- Bumped theme metadata to 0.7.0.

## 0.6.0 (testing branch)
- Added a dedicated WooCommerce integration module with storefront-specific styles.
- Added responsive product grids, product detail layout, cart header link and AJAX cart fragments.
- Added Customizer controls for product columns, header cart visibility and product card shadow.
- Preserved native WooCommerce templates and hooks for extension compatibility.
- Fixed duplicate before-footer action and made the header layout setting effective.
- Added CI validation for PHP, JavaScript and translation catalogs.

## 0.5.1
- Corrected theme version metadata and removed the duplicate Visual Builder include.
- Hardened the GitHub Releases updater and enabled WordPress background auto-updates for this theme.
- Added an SSH deployment workflow and deployment setup documentation.
- Clarified current framework capabilities and remaining work.

## 0.5.0
- Rebuilt Visual Builder with a live interactive preview iframe.
- Added nested layout elements and nested drag/drop controls.
- Added per-element Style and Tablet/Mobile responsive controls.
- Added global color, typography, layout and button style settings.
- Added visual Menu Builder with top-level and submenu editing.
- Added frontend responsive CSS output and expanded layout element support.

## 0.4.0
- Added Visual Builder admin editor with draggable elements, zone switching, responsive canvas modes, element settings, duplicate/delete, and AJAX save.
- Added header, content and footer visual layout zones rendered on the frontend.

## 0.3.1
- Added dedicated settings panel and widget-based Layout Builder.
- Added responsive header and mobile menu modes.
- Added menu-item mega menu settings, badges and icon classes.
- Added typography and color presets, custom code fields, configuration import/export and per-page/post layout overrides.


## 0.8.0-beta.1
- Connect saved Visual Builder header/footer zones to the actual theme templates.
- Add mobile menu toggle behavior for custom header layouts.
- Support image URLs, widget-area selection, and safe link rendering in builder elements.
- Publish primary/accent contrast CSS variables from Smart Color System.
- Correct product rollback fingerprint checks and track importer-created menu items when reusing a menu.
- Avoid adding unrelated same-slug pages to imported starter navigation.
- Document what is implemented and what still needs runtime/design work.
