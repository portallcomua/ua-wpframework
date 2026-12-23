# UA WP Framework

A modular WordPress theme framework by [portallcomua](https://github.com/portallcomua).

## Current development version

0.6.0 — WooCommerce integration test build. This branch is intended for staging validation and is not yet a production-certified release.

## WooCommerce integration

When WooCommerce is active, the theme adds:
- Responsive product archive grid and improved single-product presentation.
- Header cart link with item count, subtotal and AJAX fragment updates.
- Customizer controls for product columns, cart visibility and product-card shadow.
- Native WooCommerce templates and action hooks are retained for compatibility with payment, shipping and catalog extensions.

WooCommerce remains a required plugin for store functionality; the theme does not replace its order, checkout, payment or shipping engine.

## Existing modules

- Theme setup, navigation locations, widget areas, editor styles and WooCommerce support.
- Theme settings panel with responsive widget layout rows, typography and color presets.
- Visual Builder prototype for header, content and footer zones.
- GitHub Releases updater and release ZIP workflow.
- Ukrainian translation catalog; English is the source-language fallback.

## Development and deployment

See [DEPLOY.md](DEPLOY.md) for live deployment setup. Live deployment requires SSH secrets in GitHub Actions and is not active until those secrets are configured.

## Important

The existing Visual Builder is an early implementation, not a complete page builder. Full Helix-style layout, header/footer templates, conditional display, Starter Templates, safe Demo Importer, Smart Color System, accessibility and cross-version testing remain development work.
