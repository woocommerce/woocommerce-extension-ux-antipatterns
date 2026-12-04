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
	if ( 'yes' !== get_option( 'shoutbox_dismissible', 'yes' ) ) {
		return '<div class="shoutbox-banner" style="background:#674399;color:#fff;text-align:center;padding:10px 16px;font-weight:600;">' . esc_html( $message ) . '</div>';
	}

	// FIXED 9: the "Let shoppers close the banner" setting now does what it
	// says. The close button is a real button with a label screen readers
	// announce. The data attribute names this message, so closing it hides
	// this message only; a new message shows again.
	return sprintf(
		'<div class="shoutbox-banner" data-shoutbox-message="%1$s" style="position:relative;background:#674399;color:#fff;text-align:center;padding:10px 48px;font-weight:600;">%2$s<button type="button" class="shoutbox-close" aria-label="%3$s" style="position:absolute;top:50%%;right:8px;transform:translateY(-50%%);min-width:32px;min-height:32px;padding:0 8px;background:transparent;border:0;color:inherit;font-size:20px;line-height:1;cursor:pointer;">&times;</button></div>',
		esc_attr( md5( $message ) ),
		esc_html( $message ),
		esc_attr__( 'Close the banner', 'shoutbox-for-woo' )
	);
}

/**
 * FIXED 9: remember each shopper's choice in their own browser. Runs straight
 * after the banner, so a banner the shopper already closed is removed before
 * it is painted. localStorage keeps it out of cookies and works with page
 * caching, since the page stays the same for every shopper.
 */
function shoutbox_print_close_script() {
	$script = <<<'JS'
(function () {
	var banners = document.querySelectorAll('.shoutbox-banner[data-shoutbox-message]');
	var banner = banners[banners.length - 1];
	if (!banner) { return; }
	var id = banner.getAttribute('data-shoutbox-message');
	var key = 'shoutbox-closed';
	try {
		if (window.localStorage.getItem(key) === id) { banner.remove(); return; }
	} catch (e) {}
	banner.querySelector('.shoutbox-close').addEventListener('click', function () {
		try { window.localStorage.setItem(key, id); } catch (e) {}
		banner.remove();
	});
})();
JS;
	wp_print_inline_script_tag( $script );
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
	if ( false !== strpos( $markup, 'shoutbox-close' ) ) {
		shoutbox_print_close_script();
	}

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
