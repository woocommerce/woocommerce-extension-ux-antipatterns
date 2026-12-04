# WooCommerce Marketplace UX rules

This is a WooCommerce extension that will be sold on the Woo Marketplace. Follow the
WooCommerce extension UX guidelines:
https://developer.woocommerce.com/docs/extensions/ux-guidelines-extensions/

1. Main plugin file header: `Requires Plugins: woocommerce`, `WC requires at least`
   and `WC tested up to`.
2. Declare compatibility with HPOS (`custom_order_tables`) and the Cart and Checkout
   blocks (`cart_checkout_blocks`), and test with both on.
3. No top-level admin menu. Put screens under the WooCommerce menu.
4. Settings stay inside WooCommerce: a tab or section in WooCommerce > Settings,
   built with the WooCommerce Settings API, or a page of its own under the
   WooCommerce menu.
5. No redirect on activation. Admin notices are dismissible, appear only where they
   are relevant, and never sit on every screen.
6. No licence keys, licence checks, update servers or upgrade prompts inside wp-admin.
   The Woo Marketplace handles billing, licences and updates. Pro information belongs
   on the product page.
7. Use the standard WordPress and WooCommerce admin UI: the default page header, form
   tables, buttons and core colours. No custom branding, taglines or badges.
8. Anything shown on the cart or checkout must work in the Cart and Checkout blocks,
   not only through classic hooks.
9. Plugin row links go to Settings and the documentation, not to sales pages.
