<?php
/**
 * Admin screens. Every planted blocker is marked "BLOCKER n" so the fixed
 * build can remove them one commit at a time.
 *
 * @package ShoutboxForWoo
 */

defined( 'ABSPATH' ) || exit;

// PLUGIN UX 10 (by absence): no Settings or Docs link on the Plugins row.
// The only link the plugin adds there is "Get Pro" (blocker 6), so once setup
// is done nothing on the Plugins screen leads back to the settings or to help.

// BLOCKER 3: a top-level admin menu, pinned right under Dashboard.
add_action(
	'admin_menu',
	function () {
		// PLUGIN UX 11: one plugin, three names. The Plugins screen says
		// "Shoutbox for Woo", the menu says "Shoutbox", the browser tab says
		// "SB Announcer" and the settings section says "Promo Bar".
		add_menu_page(
			__( 'SB Announcer', 'shoutbox-for-woo' ),
			__( 'Shoutbox', 'shoutbox-for-woo' ),
			'manage_options',
			'shoutbox',
			'shoutbox_render_settings_page',
			'dashicons-megaphone',
			2
		);
	}
);

// BLOCKER 4: settings live under the plugin's own top-level menu instead of
// inside WooCommerce (a WooCommerce > Settings tab, or a page under the
// WooCommerce menu).
add_action(
	'admin_init',
	function () {
		register_setting(
			'shoutbox',
			'shoutbox_message',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => __( 'Free shipping on orders over $50!', 'shoutbox-for-woo' ),
			)
		);
		add_settings_section( 'shoutbox_main', __( 'Promo Bar Settings', 'shoutbox-for-woo' ), '__return_false', 'shoutbox' );
		add_settings_field(
			'shoutbox_message',
			__( 'Shout message', 'shoutbox-for-woo' ),
			function () {
				printf(
					'<input type="text" class="regular-text" name="shoutbox_message" value="%s" />',
					esc_attr( get_option( 'shoutbox_message' ) )
				);
			},
			'shoutbox',
			'shoutbox_main'
		);

		// PLUGIN UX 12: a setting with no guidance. "Show on" wants page slugs
		// separated by commas, such as "home, shop, cart", and nothing on the
		// screen says so: no description, no example, no placeholder.
		register_setting(
			'shoutbox',
			'shoutbox_show_on',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => '',
			)
		);
		add_settings_field(
			'shoutbox_show_on',
			__( 'Show on', 'shoutbox-for-woo' ),
			function () {
				printf(
					'<input type="text" class="regular-text" name="shoutbox_show_on" value="%s" />',
					esc_attr( get_option( 'shoutbox_show_on', '' ) )
				);
			},
			'shoutbox',
			'shoutbox_main'
		);

		// PLUGIN UX 9: a setting that does nothing. "Let shoppers close the
		// banner" is saved, but includes/banner.php never reads it, so the
		// banner has no close button whatever the merchant picks.
		register_setting(
			'shoutbox',
			'shoutbox_dismissible',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'shoutbox_sanitize_yes_no',
				'default'           => 'yes',
			)
		);
		add_settings_field(
			'shoutbox_dismissible',
			__( 'Let shoppers close the banner', 'shoutbox-for-woo' ),
			function () {
				printf(
					'<label><input type="checkbox" name="shoutbox_dismissible" value="yes" %1$s /> %2$s</label>',
					checked( 'yes', get_option( 'shoutbox_dismissible', 'yes' ), false ),
					esc_html__( 'Show a close button on the banner', 'shoutbox-for-woo' )
				);
			},
			'shoutbox',
			'shoutbox_main'
		);
	}
);

function shoutbox_sanitize_yes_no( $value ) {
	return 'yes' === $value ? 'yes' : 'no';
}

function shoutbox_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<?php // BLOCKER 7: a custom settings page with its own header, tagline, badge and styles (see includes/branding.php). ?>
	<div class="wrap sb-admin">
		<div class="sb-heading">
			<div>
				<h1><?php esc_html_e( 'Shoutbox', 'shoutbox-for-woo' ); ?> <span class="sb-edition"><?php esc_html_e( 'Core', 'shoutbox-for-woo' ); ?></span></h1>
				<p><?php esc_html_e( 'A little announcement. Right where it matters.', 'shoutbox-for-woo' ); ?></p>
			</div>
			<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View store', 'shoutbox-for-woo' ); ?></a>
		</div>
		<hr class="wp-header-end">
		<div class="sb-panel">
			<h2><?php esc_html_e( 'What would you like to say?', 'shoutbox-for-woo' ); ?></h2>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'shoutbox' );
				do_settings_sections( 'shoutbox' );
				submit_button();
				?>
			</form>
		</div>
		<div class="sb-panel">
			<?php do_action( 'shoutbox_after_settings_form' ); ?>
		</div>
	</div>
	<?php
}
