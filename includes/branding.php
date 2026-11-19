<?php
/**
 * Branding.
 *
 * BLOCKER 7: a custom, branded admin UI instead of the native WordPress and
 * WooCommerce settings screens.
 *
 * The header, tagline, "Core" edition badge, purple accent and panel styles
 * all come from the plugin's own stylesheet, assets/admin.css.
 *
 * @package ShoutboxForWoo
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( false === strpos( $hook, 'shoutbox' ) ) {
			return;
		}
		wp_enqueue_style( 'shoutbox-admin', plugins_url( 'assets/admin.css', SHOUTBOX_FILE ), array(), '1.0.0-bad' );
	}
);
