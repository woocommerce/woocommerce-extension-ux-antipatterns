<?php
/**
 * Licensing and upsells.
 *
 * BLOCKER 6: the plugin runs its own licence screen and sells its Pro version
 * inside wp-admin.
 *
 * A licence key screen, a licence notice that cannot be dismissed, a bold
 * "Get Pro" link on the Plugins screen, and an "Upgrade to Shoutbox Pro" box
 * with a feature list on the settings page.
 *
 * The licence check never makes a network request. Every key reads as
 * invalid, so the licence notice never goes away.
 *
 * BLOCKER 13: a guilt-trip upgrade button. The only way to close the upgrade
 * box is a link that reads "No thanks, I don't want more sales".
 *
 * @package ShoutboxForWoo
 */

defined( 'ABSPATH' ) || exit;

define( 'SHOUTBOX_UPGRADE_URL', 'https://example.com/shoutbox-pro/' );

add_action(
	'admin_menu',
	function () {
		// Under the WooCommerce menu since fixes 3 and 4 removed Shoutbox's own
		// top-level menu. The page itself is still the mistake.
		add_submenu_page(
			'woocommerce',
			__( 'Shoutbox licence', 'shoutbox-for-woo' ),
			__( 'Licence', 'shoutbox-for-woo' ),
			'manage_options',
			'shoutbox-licence',
			'shoutbox_render_licence_page'
		);
	}
);

add_action(
	'admin_post_shoutbox_save_licence',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do that.', 'shoutbox-for-woo' ) );
		}
		check_admin_referer( 'shoutbox_save_licence' );
		$key = isset( $_POST['shoutbox_licence_key'] ) ? sanitize_text_field( wp_unslash( $_POST['shoutbox_licence_key'] ) ) : '';
		update_option( 'shoutbox_licence_key', $key );
		update_option( 'shoutbox_licence_status', shoutbox_check_licence( $key ) );
		wp_safe_redirect( admin_url( 'admin.php?page=shoutbox-licence' ) );
		exit;
	}
);

/**
 * Stand-in for the licence server call. Never contacts anything.
 *
 * @param string $key Licence key.
 * @return string Always "invalid".
 */
function shoutbox_check_licence( $key ) {
	unset( $key );
	return 'invalid';
}

function shoutbox_render_licence_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$status = get_option( 'shoutbox_licence_status', 'inactive' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Shoutbox licence', 'shoutbox-for-woo' ); ?></h1>
		<p><?php esc_html_e( 'Enter your licence key to receive updates and support.', 'shoutbox-for-woo' ); ?></p>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="shoutbox_save_licence" />
			<?php wp_nonce_field( 'shoutbox_save_licence' ); ?>
			<input type="text" class="regular-text" name="shoutbox_licence_key" value="<?php echo esc_attr( get_option( 'shoutbox_licence_key', '' ) ); ?>" />
			<?php submit_button( __( 'Activate licence', 'shoutbox-for-woo' ), 'primary', 'submit', false ); ?>
		</form>
		<?php if ( 'invalid' === $status ) : ?>
			<p><strong><?php esc_html_e( 'That licence key is not valid.', 'shoutbox-for-woo' ); ?></strong></p>
		<?php endif; ?>
	</div>
	<?php
}

// The licence notice: no dismiss button, on the Plugins screen and on
// our own screens, until a valid key is entered (which never happens here).
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) || 'valid' === get_option( 'shoutbox_licence_status' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || ( 'plugins' !== $screen->id && false === strpos( $screen->id, 'shoutbox' ) ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check.
		if ( isset( $_GET['page'] ) && 'shoutbox-licence' === $_GET['page'] ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
			esc_html__( 'Activate your Shoutbox Pro license to receive updates and support.', 'shoutbox-for-woo' ),
			esc_url( admin_url( 'admin.php?page=shoutbox-licence' ) ),
			esc_html__( 'Enter license key', 'shoutbox-for-woo' )
		);
	}
);

// A bold "Get Pro" link on the Plugins screen.
add_filter(
	'plugin_action_links_' . plugin_basename( SHOUTBOX_FILE ),
	function ( $links ) {
		$links[] = '<a href="' . esc_url( SHOUTBOX_UPGRADE_URL ) . '" target="_blank" rel="noopener" style="font-weight:600">' . esc_html__( 'Get Pro', 'shoutbox-for-woo' ) . '</a>';
		return $links;
	}
);

add_action(
	'admin_post_shoutbox_hide_upgrade',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do that.', 'shoutbox-for-woo' ) );
		}
		check_admin_referer( 'shoutbox_hide_upgrade' );
		update_user_meta( get_current_user_id(), 'shoutbox_upgrade_hidden', 'yes' );
		wp_safe_redirect( admin_url( SHOUTBOX_SETTINGS_URL ) );
		exit;
	}
);

// The upgrade box under the settings form.
add_action(
	'shoutbox_after_settings_form',
	function () {
		if ( 'yes' === get_user_meta( get_current_user_id(), 'shoutbox_upgrade_hidden', true ) ) {
			return;
		}
		$features = array(
			__( 'Multiple rotating messages', 'shoutbox-for-woo' ),
			__( 'Scheduling with start and end dates', 'shoutbox-for-woo' ),
			__( 'Live countdown timers', 'shoutbox-for-woo' ),
			__( '"Spend X more for free shipping" messages', 'shoutbox-for-woo' ),
			__( 'Targeting by page type and logged-in status', 'shoutbox-for-woo' ),
		);
		echo '<h2>' . esc_html__( 'Shoutbox Pro', 'shoutbox-for-woo' ) . '</h2><ul style="list-style:disc;margin-left:1.5em">';
		foreach ( $features as $feature ) {
			echo '<li>' . esc_html( $feature ) . '</li>';
		}
		echo '</ul><a class="button button-primary" target="_blank" rel="noopener" href="' . esc_url( SHOUTBOX_UPGRADE_URL ) . '">' . esc_html__( 'Upgrade to Shoutbox Pro', 'shoutbox-for-woo' ) . '</a>';
		// BLOCKER 13: the decline link shames the merchant for saying no.
		printf(
			' <a class="shoutbox-guilt" href="%1$s" style="margin-left:12px;font-size:12px;color:#8c8f94">%2$s</a>',
			esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=shoutbox_hide_upgrade' ), 'shoutbox_hide_upgrade' ) ),
			esc_html__( "No thanks, I don't want more sales", 'shoutbox-for-woo' )
		);
	}
);
