<?php
/**
 * The rating request.
 *
 * BLOCKER 12: a rating prompt on activation.
 *
 * "Enjoying Shoutbox? Rate us 5 stars" shows the moment the plugin is
 * activated, before the merchant has saved a single setting or seen the
 * banner on their store. It closes properly, so the mistake here is only the
 * timing: asking for a review before there is anything to review.
 *
 * @package ShoutboxForWoo
 */

defined( 'ABSPATH' ) || exit;

define( 'SHOUTBOX_REVIEW_URL', 'https://example.com/shoutbox/reviews/' );

add_action(
	'admin_post_shoutbox_dismiss_rating',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do that.', 'shoutbox-for-woo' ) );
		}
		check_admin_referer( 'shoutbox_dismiss_rating' );
		update_user_meta( get_current_user_id(), 'shoutbox_rating_dismissed', 'yes' );
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'plugins.php' ) );
		exit;
	}
);

// From the first page load after activation, on the Plugins screen and on
// the plugin's own screens.
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) || 'yes' === get_user_meta( get_current_user_id(), 'shoutbox_rating_dismissed', true ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || ( 'plugins' !== $screen->id && false === strpos( $screen->id, 'shoutbox' ) ) ) {
			return;
		}
		$dismiss = wp_nonce_url( admin_url( 'admin-post.php?action=shoutbox_dismiss_rating' ), 'shoutbox_dismiss_rating' );
		printf(
			'<div class="notice notice-info shoutbox-rating"><p>%1$s <a class="button button-primary" href="%2$s" target="_blank" rel="noopener">%3$s</a> <a href="%4$s">%5$s</a></p></div>',
			esc_html__( 'Enjoying Shoutbox? Please rate us ★★★★★ and help other store owners find us!', 'shoutbox-for-woo' ),
			esc_url( SHOUTBOX_REVIEW_URL ),
			esc_html__( 'Rate Shoutbox', 'shoutbox-for-woo' ),
			esc_url( $dismiss ),
			esc_html__( 'No thanks', 'shoutbox-for-woo' )
		);
	}
);
