# UA WP Framework

A modular WordPress theme framework by [portallcomua](https://github.com/portallcomua).

## 0.8.0-beta.1 — BizMoney test build

This is a pre-release for installation and functional testing on **bizmoney.pp.ua**. It is not a production-certified release. The stable branch and **uaserver.pp.ua must remain untouched**.

### Included modules
- WordPress theme foundation, menus, widget areas, Customizer settings, editor styles, responsive layouts, blog display controls and per-page sidebar overrides.
- WooCommerce theme integration: product archive and single-product styling, configurable grid columns, header cart and AJAX cart fragments. Checkout, payments, shipping, taxes and order handling remain WooCommerce/plugin functionality.
- Smart Color System: palettes, editable tokens, manual locks, derived colors, logo dominant-color sampling and foreground contrast tokens.
- Ten Starter Templates with separate 16:9 preview illustrations.
- Selective importer: chosen pages only; optional primary menu; homepage assignment only when no static homepage is configured; optional sample WooCommerce products.
- Import rollback with content fingerprints for imported pages/products and tracked menu items.
- Layout Builder for widget rows, columns and responsive visibility.
- Visual Builder with nested elements, editable styles, responsive overrides and header/footer/content zones. Header/footer zones are connected to the actual theme templates; content is rendered at the theme's content hook.

### Remaining limitations
- Starter page content is still structured starter copy, not ten fully art-directed demo sites with complete photography, finished sections and realistic sample content.
- Visual Builder is a theme layout editor, not a complete Elementor/Helix-level arbitrary page builder. Its preview is an isolated iframe, not a live front-end editing session.
- Advanced conditional display, full dynamic data binding, complete mega-menu editing parity, and formal accessibility certification are not complete.
- CI validates PHP/JavaScript syntax and gettext catalogs; it does not execute WordPress. Runtime checks are still required on BizMoney for activation, builder rendering, menu behavior, responsive layouts, settings persistence, importer/rollback, WooCommerce cart, checkout, gateways and shipping.

### Import safety
Existing content is never overwritten. A page with a matching slug is reused only if its title matches or it belongs to the same imported template; unrelated pages are skipped and are not added to the generated menu. Rollback removes only imported content whose saved fingerprint still matches. Back up BizMoney before testing the importer.

### Updates and deployment boundary
Beta builds query GitHub prereleases only and disable automatic background updates. Stable builds query stable releases only. This repository branch does not deploy to any site. Do not use the UAServer deployment workflow for BizMoney.
