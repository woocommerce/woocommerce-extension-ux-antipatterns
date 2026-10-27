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
