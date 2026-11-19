# Shoutbox for Woo

A WooCommerce extension that is bad on purpose. It plants the UX problems the Woo Marketplace review rejects most often, so vendors and reviewers have one plugin to point at instead of explaining each rule from scratch.

- `v1.0.0-bad`: every blocker below is planted
- `v1.0.0-fixed`: the same plugin, one fix commit per blocker, each tied to the guideline it answers

Try it in Playground: [open the bad build](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/woocommerce/woocommerce-extension-ux-antipatterns/main/blueprint.json)

**Do not run this on a real store.** It refuses to activate unless `WP_ENVIRONMENT_TYPE` is `local` or `development`. It has UX problems only: no security holes, no unescaped output, no open endpoints. The licence check never makes a network request.

## What is wrong with it

| # | Blocker | What the merchant sees | Where | Guideline it breaks |
|---|---|---|---|---|
| 1 | No WooCommerce dependency header | The plugin activates without WooCommerce, and WooCommerce's compatibility checks don't know it exists | `shoutbox-for-woo.php` header | [WordPress plugin header requirements](https://developer.wordpress.org/plugins/plugin-basics/header-requirements/) (`Requires Plugins`); Woo only checks compatibility for extensions with `WC tested up to` ([Cart and Checkout blocks](https://developer.woocommerce.com/docs/block-development/extensible-blocks/cart-and-checkout-blocks/)) |
| 2 | HPOS not declared | WooCommerce can't tell whether the plugin works with its order storage | `shoutbox-for-woo.php` | [Compatibility and interoperability](https://developer.woocommerce.com/docs/extensions/best-practices-extensions/compatibility/); [HPOS recipe book](https://developer.woocommerce.com/docs/features/orders/high-performance-order-storage/recipe-book/) |
| 3 | Top-level admin menu | A "Shoutbox" menu right under Dashboard | `includes/admin.php` | [Navigation: don't add top-level navigation](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/navigation/) |
| 4 | Settings outside WooCommerce > Settings | Settings live on the plugin's own page | `includes/admin.php` | [Navigation: settings belong under WooCommerce > Settings](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/navigation/) |
| 5 | Activation redirect and a nag that won't dismiss | Activating sends you to a welcome page, and "Shoutbox is almost ready!" sits on every admin screen with no close button | `includes/onboarding.php` | [Onboarding](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/onboarding/): notices must be dismissible and stay on the Plugins screen |
| 6 | Its own licensing screen and upsells | A licence screen, a licence notice that won't close, a bold "Get Pro" link on Plugins, an "Upgrade to Shoutbox Pro" box | `includes/licensing.php` | [Best practices: no self promotion](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/best-practices/); [Monetization expectations](https://developer.woocommerce.com/docs/woo-marketplace/monetization-expectations/): Marketplace billing and licensing go through Woo |
| 7 | Branded custom UI | A purple-branded settings page with its own tagline and "Core" badge | `includes/branding.php`, `assets/admin.css`, `includes/admin.php` | [Best practices: don't alter the core interface](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/best-practices/); [Extension guidelines: use existing WordPress and WooCommerce UI](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/) |
| 8 | Broken on the block checkout | The banner shows everywhere except the Cart and Checkout blocks | `includes/banner.php` | [Cart and Checkout blocks](https://developer.woocommerce.com/docs/block-development/extensible-blocks/cart-and-checkout-blocks/): not all classic hooks work, and incompatible extensions must declare it |

Every planted blocker is marked `BLOCKER n` in the code.

## License

GPL-2.0-or-later.
