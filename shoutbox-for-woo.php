<?php
/**
 * Plugin Name: Shoutbox for Woo
 * Description: A deliberately bad WooCommerce extension. It breaks the Woo Marketplace UX guidelines on purpose so vendors and reviewers have a worked example to point at. Do not run it on a real store.
 * Version: 1.2.0-bad
 * Author: David Rukahu
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: shoutbox-for-woo
 *
 * BLOCKER 1 (by absence): no WooCommerce dependency handling. The header has
 * no "Requires Plugins: woocommerce", no "WC requires at least" / "WC tested
 * up to", and no "Developer" / "Developer URI". Below, nothing checks that
 * WooCommerce is active, so the plugin keeps running without it and never
 * says so.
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
				esc_html__( 'Shoutbox for Woo is a deliberately broken example and only activates on a local or development site (WP_ENVIRONMENT_TYPE).', 'shoutbox-for-woo' ),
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

// BLOCKER 1, continued: no class_exists( 'WooCommerce' ) check before the
// includes load, and no notice when WooCommerce is missing.

// BLOCKER 2 (by absence): HPOS compatibility is never declared through
// FeaturesUtil::declare_compatibility( 'custom_order_tables', ... ). It matters
// most for extensions that touch orders; this one doesn't.

require_once SHOUTBOX_DIR . 'includes/admin.php';
require_once SHOUTBOX_DIR . 'includes/onboarding.php';
require_once SHOUTBOX_DIR . 'includes/licensing.php';
require_once SHOUTBOX_DIR . 'includes/rating.php';
require_once SHOUTBOX_DIR . 'includes/branding.php';
require_once SHOUTBOX_DIR . 'includes/banner.php';

// Explain mode: badges and pop-ups that point out each blocker. Not one of the
// mistakes; delete the explain/ folder to get the bare bad build.
if ( file_exists( SHOUTBOX_DIR . 'explain/explain-mode.php' ) ) {
	require_once SHOUTBOX_DIR . 'explain/explain-mode.php';
}
