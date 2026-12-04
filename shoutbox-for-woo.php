<?php
/**
 * Plugin Name: Shoutbox
 * Plugin URI: https://github.com/woocommerce/woocommerce-extension-ux-antipatterns
 * Description: The fixed build of a deliberately bad WooCommerce extension. Each Woo Marketplace UX mistake in the bad build is fixed in its own commit, so vendors and reviewers have a worked example to point at. For learning, not for a real store.
 * Version: 1.2.0-fixed
 * Author: David Rukahu
 * Developer: David Rukahu
 * Developer URI: https://github.com/woocommerce/woocommerce-extension-ux-antipatterns
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 9.0
 * WC tested up to: 11.3
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: shoutbox-for-woo
 *
 * FIXED 1: WooCommerce dependency handling. "Requires Plugins" stops WordPress
 * activating the plugin without WooCommerce, the "WC" fields let WooCommerce
 * check compatibility, and the Developer fields say who maintains it. Below,
 * nothing loads until WooCommerce is confirmed active; if it is missing, one
 * notice on the Plugins screen says so.
 *
 * @package ShoutboxForWoo
 */

defined( 'ABSPATH' ) || exit;

define( 'SHOUTBOX_FILE', __FILE__ );
define( 'SHOUTBOX_DIR', plugin_dir_path( __FILE__ ) );

/**
 * The plugin only runs on local and development sites, including Playground
 * (the blueprint sets WP_ENVIRONMENT_TYPE to local). This guard is the one
 * part of the plugin that is meant to be copied.
 */
function shoutbox_is_safe_env() {
	return in_array( wp_get_environment_type(), array( 'local', 'development' ), true );
}

register_activation_hook(
	__FILE__,
	function () {
		if ( ! shoutbox_is_safe_env() ) {
			wp_die(
				esc_html__( 'Shoutbox is a teaching example and only activates on a local or development site (WP_ENVIRONMENT_TYPE).', 'shoutbox-for-woo' ),
				esc_html__( 'Plugin not activated', 'shoutbox-for-woo' ),
				array( 'back_link' => true )
			);
		}
	}
);

// Activated some other way on a live site: load nothing.
if ( ! shoutbox_is_safe_env() ) {
	return;
}

// FIXED 2: declare HPOS compatibility, tested with HPOS switched on.
// Shoutbox never reads or writes orders, so it works with either order
// storage, and saying so lets merchants switch without guessing.
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			// FIXED 8: the banner works with the Cart and Checkout blocks, tested
			// with both on, so say so.
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

// FIXED 5: no activation redirect, no welcome page, no setup nag. The banner
// works the moment the plugin is active, with a default message, and the
// Settings link on the Plugins row (fix 10) is the next step for anyone who
// wants to change it.

// FIXED 1: load nothing until WooCommerce is active. "Requires Plugins" covers
// the normal case; this covers WooCommerce being removed some other way.
add_action(
	'plugins_loaded',
	function () {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', 'shoutbox_missing_woocommerce_notice' );
			return;
		}

		require_once SHOUTBOX_DIR . 'includes/admin.php';
		// FIXED 6: no licence screen, licence notice, "Get Pro" link or upgrade
		// box. On the Marketplace, WooCommerce.com handles licences and updates,
		// and anything extra is sold on the product page, not inside wp-admin.
		require_once SHOUTBOX_DIR . 'includes/rating.php';
		require_once SHOUTBOX_DIR . 'includes/banner.php';

		// Explain mode: badges and pop-ups that point out each mistake. Not one
		// of the mistakes; delete the explain/ folder to get the bare build.
		if ( file_exists( SHOUTBOX_DIR . 'explain/explain-mode.php' ) ) {
			require_once SHOUTBOX_DIR . 'explain/explain-mode.php';
		}
	}
);

/**
 * One notice, on the Plugins screen only, when WooCommerce is missing.
 */
function shoutbox_missing_woocommerce_notice() {
	$screen = get_current_screen();
	if ( ! current_user_can( 'activate_plugins' ) || ! $screen || 'plugins' !== $screen->id ) {
		return;
	}
	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html__( 'Shoutbox needs WooCommerce. Activate WooCommerce to show the banner on your store.', 'shoutbox-for-woo' )
	);
}
