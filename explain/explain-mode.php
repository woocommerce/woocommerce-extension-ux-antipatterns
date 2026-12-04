<?php
/**
 * Explain mode.
 *
 * Not one of the mistakes. This folder is the teaching layer: numbered badges
 * beside each planted mistake, a pop-up that explains it and links to the
 * guideline it breaks, and a panel listing them all. The words and links live
 * in explain/mistakes.json.
 *
 * In the fixed build each entry also says what the merchant sees now and
 * links to the fix commit, and explain mode shows what changed instead.
 *
 * Remove this folder (or define SHOUTBOX_EXPLAIN as false) and the plugin is
 * just the plugin.
 *
 * @package ShoutboxForWoo
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'SHOUTBOX_EXPLAIN' ) && ! SHOUTBOX_EXPLAIN ) {
	return;
}

/**
 * The planted mistakes, with each "Show me" link turned into a full URL.
 *
 * @return array
 */
function shoutbox_explain_mistakes() {
	$json     = file_get_contents( __DIR__ . '/mistakes.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
	$mistakes = json_decode( (string) $json, true );
	if ( ! is_array( $mistakes ) ) {
		return array();
	}
	foreach ( $mistakes as &$mistake ) {
		$show = isset( $mistake['show'] ) ? $mistake['show'] : array();
		if ( isset( $show['admin'] ) ) {
			$url = admin_url( $show['admin'] );
		} elseif ( isset( $show['front'] ) && 'cart' === $show['front'] && function_exists( 'wc_get_cart_url' ) ) {
			$url = wc_get_cart_url();
		} else {
			$url = home_url( '/' );
		}
		$mistake['showUrl'] = esc_url_raw( $url ) . '#shoutbox-explain-' . (int) $mistake['n'];
		unset( $mistake['show'] );
	}
	unset( $mistake );
	return $mistakes;
}

function shoutbox_explain_can_see() {
	return current_user_can( 'manage_options' );
}

function shoutbox_explain_enqueue( $context ) {
	if ( ! shoutbox_explain_can_see() ) {
		return;
	}
	$base = plugins_url( 'explain/', SHOUTBOX_FILE );
	wp_enqueue_style( 'shoutbox-explain', $base . 'explain.css', array(), '1.2.0' );
	wp_enqueue_script( 'shoutbox-explain', $base . 'explain.js', array(), '1.2.0', true );

	$data = array(
		'mistakes' => shoutbox_explain_mistakes(),
		'context'  => $context,
	);
	wp_add_inline_script( 'shoutbox-explain', 'window.shoutboxExplain = ' . wp_json_encode( $data ) . ';', 'before' );
}

add_action(
	'admin_enqueue_scripts',
	function () {
		$screen = get_current_screen();
		shoutbox_explain_enqueue(
			array(
				'area'   => 'admin',
				'screen' => $screen ? $screen->id : '',
			)
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$page_id = get_queried_object_id();
		shoutbox_explain_enqueue(
			array(
				'area'          => 'front',
				'isCart'        => function_exists( 'is_cart' ) && is_cart(),
				'isCheckout'    => function_exists( 'is_checkout' ) && is_checkout(),
				'cartBlock'     => $page_id && has_block( 'woocommerce/cart', $page_id ),
				'checkoutBlock' => $page_id && has_block( 'woocommerce/checkout', $page_id ),
			)
		);
	}
);

// The button in the toolbar that opens the list of mistakes.
add_action(
	'admin_bar_menu',
	function ( $bar ) {
		if ( ! shoutbox_explain_can_see() ) {
			return;
		}
		$mistakes = shoutbox_explain_mistakes();
		$count    = count( $mistakes );
		$fixed    = $count && count( array_filter( array_column( $mistakes, 'now' ) ) ) === $count;
		/* translators: %d: number of mistakes. */
		$label = $fixed ? __( 'What changed? (%d)', 'shoutbox-for-woo' ) : __( "What's wrong? (%d)", 'shoutbox-for-woo' );
		/* translators: %d: number of mistakes. */
		$hint = $fixed ? __( 'Explain mode: show what changed for each of the %d mistakes', 'shoutbox-for-woo' ) : __( 'Explain mode: show the %d planted mistakes', 'shoutbox-for-woo' );
		$bar->add_node(
			array(
				'id'    => 'shoutbox-explain',
				'title' => '<span class="ab-icon dashicons ' . ( $fixed ? 'dashicons-yes-alt' : 'dashicons-warning' ) . '" aria-hidden="true"></span><span class="ab-label">' . esc_html( sprintf( $label, $count ) ) . '</span>',
				'href'  => '#shoutbox-explain',
				'meta'  => array( 'title' => esc_attr( sprintf( $hint, $count ) ) ),
			)
		);
	},
	100
);
