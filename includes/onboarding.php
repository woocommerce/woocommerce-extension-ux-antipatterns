<?php
/**
 * Onboarding.
 *
 * BLOCKER 5: an activation redirect and a notice that cannot be dismissed.
 *
 * @package ShoutboxForWoo
 */

defined( 'ABSPATH' ) || exit;

// The main file sets a transient on activation (activation hooks must live
// there). On the next admin page load, take the merchant away from the
// Plugins screen to our welcome page.
add_action(
	'admin_init',
	function () {
		if ( ! get_transient( 'shoutbox_activation_redirect' ) ) {
			return;
		}
		delete_transient( 'shoutbox_activation_redirect' );

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check.
		if ( wp_doing_ajax() || is_network_admin() || isset( $_GET['activate-multi'] ) ) {
			return;
		}

		wp_safe_redirect( admin_url( 'admin.php?page=shoutbox-welcome' ) );
		exit;
	}
);

add_action(
	'admin_menu',
	function () {
		// Under the WooCommerce menu since fixes 3 and 4 removed Shoutbox's own
		// top-level menu. The page itself is still the mistake.
		add_submenu_page(
			'woocommerce',
			__( 'Welcome to Shoutbox', 'shoutbox-for-woo' ),
			__( 'Welcome', 'shoutbox-for-woo' ),
			'manage_options',
			'shoutbox-welcome',
			'shoutbox_render_welcome_page'
		);
	}
);

add_action(
	'admin_post_shoutbox_finish_setup',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do that.', 'shoutbox-for-woo' ) );
		}
		check_admin_referer( 'shoutbox_finish_setup' );
		update_option( 'shoutbox_setup_complete', 'yes' );
		wp_safe_redirect( admin_url( SHOUTBOX_SETTINGS_URL ) );
		exit;
	}
);

function shoutbox_render_welcome_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Welcome to Shoutbox!', 'shoutbox-for-woo' ); ?></h1>
		<p><?php esc_html_e( 'You are one click away from your first announcement.', 'shoutbox-for-woo' ); ?></p>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="shoutbox_finish_setup" />
			<?php wp_nonce_field( 'shoutbox_finish_setup' ); ?>
			<?php submit_button( __( 'Finish setup', 'shoutbox-for-woo' ) ); ?>
		</form>
	</div>
	<?php
}

// A notice on every admin screen, with no dismiss button, until the merchant
// finishes our setup flow.
add_action(
	'admin_notices',
	function () {
		if ( 'yes' === get_option( 'shoutbox_setup_complete' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p><strong>%1$s</strong> %2$s <a class="button button-primary" href="%3$s">%4$s</a></p></div>',
			esc_html__( 'Shoutbox is almost ready!', 'shoutbox-for-woo' ),
			esc_html__( 'Finish setup to start showing your banner.', 'shoutbox-for-woo' ),
			esc_url( admin_url( 'admin.php?page=shoutbox-welcome' ) ),
			esc_html__( 'Finish setup', 'shoutbox-for-woo' )
		);
	}
);
