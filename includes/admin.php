<?php
/**
 * Admin screens. Every planted blocker is marked "BLOCKER n" so the fixed
 * build can remove them one commit at a time.
 *
 * @package ShoutboxForWoo
 */

defined( 'ABSPATH' ) || exit;

define( 'SHOUTBOX_SETTINGS_URL', 'admin.php?page=wc-settings&tab=shoutbox' );
define( 'SHOUTBOX_DOCS_URL', 'https://github.com/woocommerce/woocommerce-extension-ux-antipatterns#readme' );

// FIXED 10: a Settings link first among the row's actions, and a Docs link
// beside the version, so the Plugins row leads to the settings and to help.
add_filter(
	'plugin_action_links_' . plugin_basename( SHOUTBOX_FILE ),
	function ( $links ) {
		array_unshift(
			$links,
			'<a href="' . esc_url( admin_url( SHOUTBOX_SETTINGS_URL ) ) . '">' . esc_html__( 'Settings', 'shoutbox-for-woo' ) . '</a>'
		);
		return $links;
	}
);

add_filter(
	'plugin_row_meta',
	function ( $meta, $file ) {
		if ( plugin_basename( SHOUTBOX_FILE ) === $file ) {
			$meta[] = '<a href="' . esc_url( SHOUTBOX_DOCS_URL ) . '">' . esc_html__( 'Docs', 'shoutbox-for-woo' ) . '</a>';
		}
		return $meta;
	},
	10,
	2
);

// FIXED 3 and FIXED 4: no top-level menu. The settings live in WooCommerce,
// as a Shoutbox tab in WooCommerce > Settings, built with WC_Settings_Page so
// WooCommerce draws, saves and validates the fields.
add_filter(
	'woocommerce_get_settings_pages',
	function ( $pages ) {
		require_once SHOUTBOX_DIR . 'includes/class-shoutbox-settings-page.php';
		$pages[] = new Shoutbox_Settings_Page();
		return $pages;
	}
);

/**
 * Whether the current admin screen is Shoutbox's settings tab.
 *
 * @return bool
 */
function shoutbox_is_settings_screen() {
	$screen = get_current_screen();
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check.
	return $screen && 'woocommerce_page_wc-settings' === $screen->id && isset( $_GET['tab'] ) && 'shoutbox' === $_GET['tab'];
}

// Anything that used to sit under the settings form, such as the upgrade box
// (blocker 6), now follows the WooCommerce settings form.
add_action(
	'woocommerce_after_settings_shoutbox',
	function () {
		do_action( 'shoutbox_after_settings_form' );
	}
);
