<?php
/**
 * The banner shoppers see.
 *
 * FIXED 8: the banner prints at the top of every page through wp_body_open,
 * which themes call on every page, so it shows on the Cart and Checkout blocks
 * as well as the classic cart and checkout. The classic hooks
 * woocommerce_before_cart and woocommerce_before_checkout_form are gone: the
 * blocks never fire them. The main file declares cart_checkout_blocks
 * compatibility, tested with the blocks on.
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
 * The places the banner can show, as the settings list them.
 *
 * @return array Place key => label.
 */
function shoutbox_banner_places() {
	return array(
		'home'     => __( 'Home page', 'shoutbox-for-woo' ),
		'shop'     => __( 'Shop page', 'shoutbox-for-woo' ),
		'product'  => __( 'Product pages', 'shoutbox-for-woo' ),
		'cart'     => __( 'Cart', 'shoutbox-for-woo' ),
		'checkout' => __( 'Checkout', 'shoutbox-for-woo' ),
		'other'    => __( 'Other pages', 'shoutbox-for-woo' ),
	);
}

/**
 * Whether the banner belongs on this page, from the "Show on" checkboxes.
 *
 * @return bool
 */
function shoutbox_show_here() {
	if ( is_front_page() ) {
		$place = 'home';
	} elseif ( is_shop() ) {
		$place = 'shop';
	} elseif ( is_product() ) {
		$place = 'product';
	} elseif ( is_cart() ) {
		$place = 'cart';
	} elseif ( is_checkout() ) {
		$place = 'checkout';
	} else {
		$place = 'other';
	}
	return 'no' !== get_option( 'shoutbox_show_on_' . $place, 'yes' );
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

add_action( 'wp_body_open', 'shoutbox_print_banner' );
