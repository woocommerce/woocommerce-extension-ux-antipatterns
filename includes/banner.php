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
	// PLUGIN UX 13: the vendor's own link in what shoppers see. Every banner
	// ends with "Powered by Shoutbox", linking to the vendor's website.
	$credit = sprintf(
		' <a class="shoutbox-credit" href="%1$s" style="color:#fff;font-weight:400;font-size:12px;opacity:0.8;margin-left:8px;">%2$s</a>',
		esc_url( 'https://example.com/shoutbox/' ),
		esc_html__( 'Powered by Shoutbox', 'shoutbox-for-woo' )
	);
	return '<div class="shoutbox-banner" style="background:#674399;color:#fff;text-align:center;padding:10px 16px;font-weight:600;">' . esc_html( $message ) . $credit . '</div>';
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
	echo shoutbox_banner_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in shoutbox_banner_markup().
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
