<?php
/**
 * The banner shoppers see.
 *
 * BLOCKER 8: broken on the block cart and checkout.
 *
 * On the cart and checkout pages the banner is moved next to the order form
 * with the classic hooks woocommerce_before_cart and
 * woocommerce_before_checkout_form. The Cart and Checkout blocks, the default
 * since WooCommerce 8.3, never fire those hooks, so on a store using them the
 * banner disappears from exactly the pages where a free-shipping message
 * matters. The plugin also never declares cart_checkout_blocks compatibility
 * (by absence). Because it has no WooCommerce headers either (blocker 1),
 * WooCommerce's feature checks don't list it at all in our test, so nothing
 * warns the merchant.
 *
 * @package ShoutboxForWoo
 */

defined( 'ABSPATH' ) || exit;

function shoutbox_banner_markup() {
	$message = get_option( 'shoutbox_message', __( 'Free shipping on orders over $50!', 'shoutbox-for-woo' ) );
	if ( '' === trim( (string) $message ) ) {
		return '';
	}
	// FIXED 11: the banner shows the merchant's message and nothing else. No
	// credit, no vendor link: the store front belongs to the merchant.
	return '<div class="shoutbox-banner" style="background:#674399;color:#fff;text-align:center;padding:10px 16px;font-weight:600;">' . esc_html( $message ) . '</div>';
}

/**
 * Whether the banner belongs on this page, from the "Show on" setting: page
 * slugs separated by commas, with "home" for the front page and "shop" for the
 * shop page. Empty means every page.
 */
function shoutbox_show_here() {
	$slugs = array_filter( array_map( 'trim', explode( ',', strtolower( (string) get_option( 'shoutbox_show_on', '' ) ) ) ) );
	if ( ! $slugs ) {
		return true;
	}
	if ( is_front_page() ) {
		$slug = 'home';
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$slug = 'shop';
	} else {
		$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
	}
	return in_array( $slug, $slugs, true );
}

function shoutbox_print_banner() {
	if ( ! shoutbox_show_here() ) {
		return;
	}
	$markup = shoutbox_banner_markup();
	if ( '' === $markup ) {
		return;
	}
	echo $markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in shoutbox_banner_markup().

	// For fix 12: remember when shoppers first saw a banner, so the review
	// request can wait until the plugin has done its job for a while.
	if ( ! get_option( 'shoutbox_first_shown' ) ) {
		add_option( 'shoutbox_first_shown', time(), '', false );
	}
}

function shoutbox_is_cart_or_checkout() {
	return ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() );
}

// Everywhere else: the top of the page.
add_action(
	'wp_body_open',
	function () {
		if ( shoutbox_is_cart_or_checkout() ) {
			return;
		}
		shoutbox_print_banner();
	}
);

// Cart and checkout: classic hooks only.
add_action( 'woocommerce_before_cart', 'shoutbox_print_banner' );
add_action( 'woocommerce_before_checkout_form', 'shoutbox_print_banner' );
