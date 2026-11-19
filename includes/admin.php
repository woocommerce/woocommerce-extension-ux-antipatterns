<?php
/**
 * Admin screens. Every planted blocker is marked "BLOCKER n" so the fixed
 * build can remove them one commit at a time.
 *
 * @package ShoutboxForWoo
 */

defined( 'ABSPATH' ) || exit;

// BLOCKER 3: a top-level admin menu, pinned right under Dashboard.
add_action(
	'admin_menu',
	function () {
		add_menu_page(
			__( 'Shoutbox', 'shoutbox-for-woo' ),
			__( 'Shoutbox', 'shoutbox-for-woo' ),
			'manage_options',
			'shoutbox',
			'shoutbox_render_settings_page',
			'dashicons-megaphone',
			2
		);
	}
);

// BLOCKER 4: settings live on the plugin's own page instead of a tab under
// WooCommerce > Settings.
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
		add_settings_section( 'shoutbox_main', __( 'Shoutbox Settings', 'shoutbox-for-woo' ), '__return_false', 'shoutbox' );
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
	}
);

function shoutbox_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Shoutbox', 'shoutbox-for-woo' ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'shoutbox' );
			do_settings_sections( 'shoutbox' );
			submit_button();
			?>
		</form>
		<?php do_action( 'shoutbox_after_settings_form' ); ?>
	</div>
	<?php
}
