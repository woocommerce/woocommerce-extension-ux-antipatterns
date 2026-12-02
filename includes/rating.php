<?php
/**
 * The review request.
 *
 * FIXED 12: ask for a review only once there is something to review.
 *
 * The request waits until the banner has been live on the store for two
 * weeks (includes/banner.php records the first time it shows). It appears on
 * Shoutbox's own settings screen only, asks for an honest review rather than
 * five stars, and either button ends it for good.
 *
 * @package ShoutboxForWoo
 */

defined( 'ABSPATH' ) || exit;

// On a Marketplace extension this is the product's review page on WooCommerce.com.
define( 'SHOUTBOX_REVIEW_URL', 'https://example.com/shoutbox/reviews/' );
define( 'SHOUTBOX_REVIEW_DELAY', 14 * DAY_IN_SECONDS );

/**
 * Whether to ask: the banner has been live long enough and nobody has answered yet.
 *
 * @return bool
 */
function shoutbox_should_ask_for_review() {
	if ( ! current_user_can( 'manage_options' ) || get_user_meta( get_current_user_id(), 'shoutbox_review_answered', true ) ) {
		return false;
	}
	$first_shown = (int) get_option( 'shoutbox_first_shown', 0 );
	return $first_shown && ( time() - $first_shown ) >= SHOUTBOX_REVIEW_DELAY;
}

add_action(
	'admin_post_shoutbox_review',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do that.', 'shoutbox-for-woo' ) );
		}
		check_admin_referer( 'shoutbox_review' );
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- checked above.
		$answer = isset( $_GET['answer'] ) && 'review' === $_GET['answer'] ? 'review' : 'dismiss';
		update_user_meta( get_current_user_id(), 'shoutbox_review_answered', $answer );
		if ( 'review' === $answer ) {
			wp_redirect( SHOUTBOX_REVIEW_URL ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- fixed URL, not user input.
			exit;
		}
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'admin.php?page=shoutbox' ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || 'toplevel_page_shoutbox' !== $screen->id || ! shoutbox_should_ask_for_review() ) {
			return;
		}
		$url = function ( $answer ) {
			return wp_nonce_url( admin_url( 'admin-post.php?action=shoutbox_review&answer=' . $answer ), 'shoutbox_review' );
		};
		printf(
			'<div class="notice notice-info shoutbox-review-request"><p>%1$s</p><p><a class="button button-primary" href="%2$s">%3$s</a> <a class="button" href="%4$s">%5$s</a></p></div>',
			esc_html__( 'Your Shoutbox banner has been live for two weeks. If it is working for you, a short review helps other store owners decide.', 'shoutbox-for-woo' ),
			esc_url( $url( 'review' ) ),
			esc_html__( 'Leave a review', 'shoutbox-for-woo' ),
			esc_url( $url( 'dismiss' ) ),
			esc_html__( 'Dismiss', 'shoutbox-for-woo' )
		);
	}
);
