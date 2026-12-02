# Shoutbox for Woo

A WooCommerce extension that is bad on purpose. It plants the UX problems Woo Marketplace reviewers flag most often, so vendors and reviewers have one plugin to point at instead of explaining each rule from scratch.

- `v1.2.0-bad`: every mistake below is planted: 13 blockers and 2 plugin UX problems
- `v1.1.1-bad`: the earlier set of 13: 8 blockers and 5 plugin UX problems
- `v1.0.0-bad`: the 8 blockers only
- `v1.2.0-fixed` (coming next): the same plugin, one fix commit per mistake, each tied to the guideline it answers

Try it in Playground: [open the bad build](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/woocommerce/woocommerce-extension-ux-antipatterns/main/blueprint.json)

**Do not run this on a real store.** It refuses to activate unless `WP_ENVIRONMENT_TYPE` is `local` or `development`. It has UX problems only: no security holes, no unescaped output, no open endpoints. The licence check never makes a network request.

## What is wrong with it

Each of these blockers stops a Marketplace UX review until it's fixed. Every one is marked `BLOCKER n` in the code.

| # | Blocker | What the merchant sees | Where | Guideline it breaks |
|---|---|---|---|---|
| 1 | No WooCommerce dependency handling | The plugin activates without WooCommerce and keeps running when WooCommerce is turned off, with no notice. The header has no WooCommerce or Developer fields | `shoutbox-for-woo.php` | [WooCommerce: declaring extension metadata](https://developer.woocommerce.com/docs/extensions/getting-started-extensions/how-to-design-a-simple-extension/#declaring-extension-metadata) (`Requires Plugins`, `Developer`); [WordPress plugin header requirements](https://developer.wordpress.org/plugins/plugin-basics/header-requirements/); Woo only checks compatibility for extensions with `WC tested up to` ([Cart and Checkout blocks](https://developer.woocommerce.com/docs/block-development/extensible-blocks/cart-and-checkout-blocks/)) |
| 2 | HPOS not declared | WooCommerce can't tell whether the plugin works with its order storage. This matters most for plugins that touch orders | `shoutbox-for-woo.php` | [Compatibility and interoperability](https://developer.woocommerce.com/docs/extensions/best-practices-extensions/compatibility/); [HPOS recipe book](https://developer.woocommerce.com/docs/features/orders/high-performance-order-storage/recipe-book/) |
| 3 | Top-level admin menu | A "Shoutbox" menu right under Dashboard | `includes/admin.php` | [Navigation: don't add top-level navigation](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/navigation/) |
| 4 | Settings outside the WooCommerce menu | Settings live under the plugin's own top-level menu, away from WooCommerce | `includes/admin.php` | [Navigation: settings live in the WooCommerce structure](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/navigation/), either a WooCommerce > Settings tab or a page under the WooCommerce menu |
| 5 | Activation redirect and a nag that won't dismiss | Activating sends you to a welcome page, and "Shoutbox is almost ready!" sits on every admin screen with no close button | `includes/onboarding.php` | [Onboarding](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/onboarding/): notices must be dismissible and stay on the Plugins screen |
| 6 | Its own licensing screen and upsells | A licence screen, a licence notice that won't close, a bold "Get Pro" link on Plugins, an "Upgrade to Shoutbox Pro" box | `includes/licensing.php` | [Best practices: no self promotion](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/best-practices/); [Monetization expectations](https://developer.woocommerce.com/docs/woo-marketplace/monetization-expectations/): Marketplace billing and licensing go through Woo |
| 7 | A custom settings UI | A settings page built from scratch: its own header, tagline, "Core" badge, panels and buttons | `includes/branding.php`, `assets/admin.css`, `includes/admin.php` | [Best practices: don't alter the core interface](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/best-practices/); [Extension guidelines: use existing WordPress and WooCommerce UI](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/); custom UI that strays from WooCommerce patterns is a [common rejection reason](https://developer.woocommerce.com/2025/04/25/event-recap-lets-talk-about-the-woocommerce-marketplace/) |
| 8 | Broken on the block checkout | The banner shows everywhere except the Cart and Checkout blocks | `includes/banner.php` | [Cart and Checkout blocks](https://developer.woocommerce.com/docs/block-development/extensible-blocks/cart-and-checkout-blocks/): not all classic hooks work, and incompatible extensions must declare it |
| 9 | A setting that does nothing | "Let shoppers close the banner" saves, but the banner never gets a close button | `includes/admin.php`, `includes/banner.php` | [Testing: users must be able to perform every action](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/testing/) |
| 10 | No Settings or Docs link on the Plugins row | The row offers Deactivate and "Get Pro", nothing that leads to the settings or to help | `includes/admin.php` (by absence) | [Onboarding: help users with next steps](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/onboarding/); [Support and documentation](https://developer.woocommerce.com/docs/extensions/best-practices-extensions/support-and-documentation/) |
| 11 | The vendor's link in what shoppers see | Every banner ends with "Powered by Shoutbox", linking shoppers to the vendor's website | `includes/banner.php` | [Best practices: no self promotion](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/best-practices/) |
| 12 | A rating prompt on activation | "Enjoying Shoutbox? Please rate us ★★★★★" appears the moment the plugin is activated, before anything is set up | `includes/rating.php` | [Best practices: present a review request at the right time](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/best-practices/), not on first launch; [Onboarding: don't display more than one notice](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/onboarding/) |
| 13 | A guilt-trip upgrade button | The only way to close the upgrade box is a link that reads "No thanks, I don't want more sales" | `includes/licensing.php` | [Best practices: it's all about the merchant, no self promotion](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/best-practices/); [WordPress.org guideline 11: don't hijack the admin](https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/#11-plugins-should-not-hijack-the-admin-dashboard) |

## Plugin UX: reviewers flag these too

These don't stop a review on their own, but reviewers raise them often, because they're what a merchant runs into inside the plugin's own screens. Each is marked `PLUGIN UX n` in the code.

| # | Mistake | What the merchant sees | Where | Guideline |
|---|---|---|---|---|
| 14 | One plugin, three names | "Shoutbox for Woo" on Plugins, "Shoutbox" in the menu, "SB Announcer" in the browser tab, "Promo Bar Settings" on the settings page | `includes/admin.php` | [Best practices: the plugin name should appear at all times in the UI](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/best-practices/) |
| 15 | A setting with no guidance | A "Show on" box with no description, example or placeholder, though it only works with page slugs separated by commas. Fields whose meaning is obvious need no help text; this one isn't | `includes/admin.php`, `includes/banner.php` | [Onboarding: show helpful empty states, give context](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/onboarding/) |

## Explain mode

The plugin explains itself. Red numbered badges sit beside each mistake in wp-admin and on the shop front. Click one to see what the merchant sees, why it is a problem, what a good extension does instead, and a link to the guideline it breaks. "What's wrong?" in the toolbar opens a list of them all, blockers first, with a "Show me" link to the screen where each one appears. Mistakes that leave nothing on screen, such as the missing HPOS declaration, get a boxed note on the screen where you would expect to see them.

The words and links live in [`explain/mistakes.json`](explain/mistakes.json). Explain mode is a teaching layer, not one of the mistakes: delete the `explain/` folder, or define `SHOUTBOX_EXPLAIN` as `false`, and the plugin is the bare bad build.

## License

GPL-2.0-or-later.
