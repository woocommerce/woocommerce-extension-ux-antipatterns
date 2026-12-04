# Shoutbox

A WooCommerce extension that was built bad on purpose, then fixed in public. The bad build plants the UX problems Woo Marketplace reviewers flag most often, so vendors and reviewers have one plugin to point at instead of explaining each rule from scratch. The fixed build removes them one commit at a time, each tied to the guideline it answers.

- `v1.2.0-fixed`: every mistake below fixed, one commit per fix ([How it was fixed](#how-it-was-fixed))
- `v1.2.0-bad`: every mistake below planted: 13 blockers and 2 plugin UX problems
- `v1.1.1-bad`: the earlier set of 13: 8 blockers and 5 plugin UX problems
- `v1.0.0-bad`: the 8 blockers only

Try both in Playground, side by side:

- [Open the bad build](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/woocommerce/woocommerce-extension-ux-antipatterns/main/blueprint.json)
- [Open the fixed build](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/woocommerce/woocommerce-extension-ux-antipatterns/main/blueprint-fixed.json)

**Do not run either build on a real store.** Both refuse to activate unless `WP_ENVIRONMENT_TYPE` is `local` or `development`. The bad build has UX problems only: no security holes, no unescaped output, no open endpoints. Its licence check never makes a network request.

## What was wrong with it

Each of these blockers stops a Marketplace UX review until it's fixed. The tables describe the bad build, tag `v1.2.0-bad`, where every one is marked `BLOCKER n` in the code and the files in the Where column exist. On `main` the code carries a `FIXED n` comment at each fix instead.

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

These don't stop a review on their own, but reviewers raise them often, because they're what a merchant runs into inside the plugin's own screens. Each is marked `PLUGIN UX n` in the bad build's code.

| # | Mistake | What the merchant sees | Where | Guideline |
|---|---|---|---|---|
| 14 | One plugin, three names | "Shoutbox for Woo" on Plugins, "Shoutbox" in the menu, "SB Announcer" in the browser tab, "Promo Bar Settings" on the settings page | `includes/admin.php` | [Best practices: the plugin name should appear at all times in the UI](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/best-practices/) |
| 15 | A setting with no guidance | A "Show on" box with no description, example or placeholder, though it only works with page slugs separated by commas. Fields whose meaning is obvious need no help text; this one isn't | `includes/admin.php`, `includes/banner.php` | [Onboarding: show helpful empty states, give context](https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/onboarding/) |

## How it was fixed

`main` is the fixed build, tagged `v1.2.0-fixed`. Each mistake is fixed in its own commit, so the commit list reads as a checklist. Fixes 3 and 4 share a commit, because the plugin's own menu held nothing but the settings.

| # | Fix | Commit |
|---|---|---|
| 1 | The header adds `Requires Plugins: woocommerce`, `WC requires at least`, `WC tested up to`, `Developer` and `Developer URI`. Nothing loads until WooCommerce is active; without it, one notice on the Plugins screen says so | [`fe82605`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/fe82605) |
| 2 | Declares `custom_order_tables` compatibility on `before_woocommerce_init`, after testing with HPOS on | [`b65b0ca`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/b65b0ca) |
| 3 | No top-level menu. The settings were its only screen, so fixes 3 and 4 are one commit | [`b5a8979`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/b5a8979) |
| 4 | A Shoutbox tab in WooCommerce > Settings, built on `WC_Settings_Page`, so WooCommerce draws, saves and checks the fields | [`b5a8979`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/b5a8979) |
| 5 | No activation redirect, welcome page or setup notice. The banner works on activation with a default message, so there is nothing to set up | [`c8160db`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/c8160db) |
| 6 | No licence screen, licence notice, "Get Pro" link or upgrade box. WooCommerce.com handles licences and updates for Marketplace extensions | [`b80f360`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/b80f360) |
| 7 | Standard fields and buttons only. `includes/branding.php` and `assets/admin.css` are gone | [`69b7c19`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/69b7c19) |
| 8 | The banner prints through `wp_body_open` on every page, the Cart and Checkout blocks included. The classic cart hooks are gone, and `cart_checkout_blocks` compatibility is declared | [`098e2d0`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/098e2d0) |
| 9 | The close button exists when the setting is ticked, carries a label screen readers announce, and stays closed for that shopper until the message changes | [`bae2437`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/bae2437) |
| 10 | A Settings link first on the Plugins row and a Docs link beside the version. No sales links | [`2339f31`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/2339f31) |
| 11 | The banner shows the merchant's message and nothing else | [`3a39d69`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/3a39d69) |
| 12 | The review request waits until the banner has been live for two weeks, appears once on the Shoutbox tab, and either answer ends it | [`3624dd3`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/3624dd3) |
| 13 | The decline link became a plain "Dismiss" button. Fix 6 then removed the whole box | [`864f6f5`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/864f6f5) |
| 14 | "Shoutbox" on the Plugins screen, the settings tab and the page title; the section and field names say what they set | [`0c4a2c0`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/0c4a2c0) |
| 15 | "Show on" became a checkbox for each place (home, shop, product pages, cart, checkout, other pages) under a line that says what unticking does. A store coming from the bad build starts with every place ticked: the old comma-separated value is not carried over | [`8d81f41`](https://github.com/woocommerce/woocommerce-extension-ux-antipatterns/commit/8d81f41) |

## Rules file

[`AGENTS.md`](AGENTS.md) puts the blocker rules into nine short lines. Copy it into your own extension's repository and coding assistants that read `AGENTS.md` follow it while they write the extension.

## Explain mode

The plugin explains itself. In the bad build, red numbered badges sit beside each mistake in wp-admin and on the shop front. Click one to see what the merchant sees, why it is a problem, what a good extension does instead, and a link to the guideline it breaks. "What's wrong?" in the toolbar opens a list of them all, blockers first, with a "Show me" link to the screen where each one appears. Mistakes that leave nothing on screen, such as the missing HPOS declaration, get a boxed note on the screen where you would expect to see them.

In the fixed build the badges turn green and the toolbar button reads "What changed?". Each pop-up shows what the merchant saw before, what they see now, why it matters, and a link to the fix commit. Fixes that removed something get a boxed note where it used to be.

The words and links live in [`explain/mistakes.json`](explain/mistakes.json). Explain mode is a teaching layer, not part of the plugin: delete the `explain/` folder, or define `SHOUTBOX_EXPLAIN` as `false`, and the plugin is the bare build.

## License

GPL-2.0-or-later.
