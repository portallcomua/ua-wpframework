# UA WP Framework

A modular WordPress theme framework by [portallcomua](https://github.com/portallcomua).

## Current source version

0.5.1 — maintenance and deployment foundation. This is not yet a production-certified Helix-equivalent release.

## Existing modules

- Theme setup, navigation locations, widget areas, editor styles and WooCommerce support.
- Theme settings panel with responsive widget layout rows, typography and color presets.
- Visual Builder prototype for header, content and footer zones.
- GitHub Releases updater and release ZIP workflow.
- Ukrainian translation catalog; English is the source-language fallback. WordPress loads translations according to the site's active language.

## Development and deployment

See [DEPLOY.md](DEPLOY.md) for live deployment setup. Live deployment requires SSH secrets in GitHub Actions and is not active until those secrets are configured.

## Important

The existing Visual Builder is an early implementation, not a complete page builder. Full Helix-style layout, header/footer templates, conditional display, preset library, import/export, accessibility and cross-version testing remain development work.
