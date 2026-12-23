# UA WP Framework

A modular WordPress theme framework by [portallcomua](https://github.com/portallcomua).

## Development build 0.7.0-beta.6

This is a functional test build for installation and validation on BizMoney. It is not yet a production-certified release. Existing theme modules and settings are retained.

## Included modules

- Existing theme setup, navigation, widget areas, Customizer settings, editor styles and layout options.
- WooCommerce integration: responsive product archive and single-product layouts, header cart, mini-cart fragments, configurable columns and native WooCommerce hooks.
- Smart Color System: predefined palettes, individual color tokens, manual locks, derived colors and dominant-color sampling from the configured site logo (requires server GD support).
- Starter Templates: business/services, SaaS/product, portfolio, promotional landing page, news/media, magazine/blog and four WooCommerce store directions.
- Safe demo importer: creates missing pages only, never overwrites existing pages, creates/assigns a starter menu only when appropriate, optionally creates three WooCommerce sample products, and records importer-created content for rollback.
- GitHub Releases updater and release ZIP workflow.

## Import safety

The importer does not delete or overwrite existing pages, posts, products, menus or settings during import. Existing pages with matching slugs are reused as navigation targets and skipped. Sample products are optional and appear only when WooCommerce is active. Rollback removes only content marked as created by the importer; a menu is removed only if it is still unchanged from the generated version.

Back up the site before testing any theme or importer. Test imports on a staging site first.

## Current limitations

The Visual Builder is an early layout editor and does not yet replace every native header/footer template or provide the complete feature depth of Helix Ultimate. Full drag-and-drop page building, advanced conditional display, richer starter page designs, expanded accessibility testing and cross-version runtime tests remain planned. The current CI validates PHP/JavaScript syntax and translation catalog integrity; it does not replace real WordPress and WooCommerce testing.

## Updates

Stable tags publish normal releases. Tags containing `-beta` or `-rc` publish prereleases. Beta builds query only GitHub prereleases and disable automatic background updates, while stable installations continue to query only `/releases/latest`. This isolates BizMoney testing from stable installations such as UAServer.

## Development

- Main branch: `main`
- Current test branch: `feature/woocommerce-bizmoney-test`
- CI: PHP 8.3 syntax, JavaScript syntax and gettext validation.
- UAServer deployment workflow remains separate and is not changed by this test branch.
