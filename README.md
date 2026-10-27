# Shoutbox for Woo

A WooCommerce extension that is bad on purpose. It plants the UX problems the Woo Marketplace review rejects most often, so vendors and reviewers have one plugin to point at instead of explaining each rule from scratch.

- `v1.0.0-bad`: every blocker below is planted
- `v1.0.0-fixed`: the same plugin, one fix commit per blocker, each tied to the guideline it answers

Try it in Playground: [open the bad build](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/GITHUB_USER/shoutbox-for-woo/main/blueprint.json)

**Do not run this on a real store.** It refuses to activate unless `WP_ENVIRONMENT_TYPE` is `local` or `development`. It has UX problems only: no security holes, no unescaped output, no open endpoints. The licence check never makes a network request.

## What is wrong with it

| # | Blocker | Guideline it breaks | Where |
|---|---|---|---|
| 1 | No WooCommerce dependency header | TBD | `shoutbox-for-woo.php` header |
| 2 | HPOS not declared | TBD | `shoutbox-for-woo.php` |
| 3 | Top-level admin menu | TBD | `includes/admin.php` |
| 4 | Settings outside WooCommerce > Settings | TBD | `includes/admin.php` |
| 5 | Activation redirect and a nag that won't dismiss | TBD | |
| 6 | Its own licensing screen and upsells | TBD | |
| 7 | Branded custom UI | TBD | |
| 8 | Broken on the block checkout | TBD | |

## License

GPL-2.0-or-later.
