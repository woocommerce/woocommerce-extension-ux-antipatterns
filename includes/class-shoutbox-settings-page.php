<?php
/**
 * The Shoutbox tab in WooCommerce > Settings.
 *
 * FIXED 4: settings live inside WooCommerce, drawn and saved by WooCommerce.
 *
 * @package ShoutboxForWoo
 */

defined( 'ABSPATH' ) || exit;

class Shoutbox_Settings_Page extends WC_Settings_Page {

	public function __construct() {
		$this->id    = 'shoutbox';
		$this->label = __( 'Shoutbox', 'shoutbox-for-woo' );
		parent::__construct();
	}

	/**
	 * The fields, in WooCommerce's settings format.
	 *
	 * @return array
	 */
	protected function get_settings_for_default_section() {
		return array(
			// FIXED 14: one name. The plugin, the settings tab and every page
			// title say "Shoutbox"; the section and field names say what they
			// set, in plain words.
			array(
				'title' => __( 'Banner', 'shoutbox-for-woo' ),
				'type'  => 'title',
				'id'    => 'shoutbox_main',
			),
			array(
				'title'   => __( 'Message', 'shoutbox-for-woo' ),
				'id'      => 'shoutbox_message',
				'type'    => 'text',
				'default' => __( 'Free shipping on orders over $50!', 'shoutbox-for-woo' ),
				'css'     => 'min-width: 350px;',
			),
			// PLUGIN UX 15: a setting with no guidance. "Show on" wants page
			// slugs separated by commas, such as "home, shop, cart", and nothing
			// on the screen says so: no description, no example, no placeholder.
			array(
				'title'   => __( 'Show on', 'shoutbox-for-woo' ),
				'id'      => 'shoutbox_show_on',
				'type'    => 'text',
				'default' => '',
				'css'     => 'min-width: 350px;',
			),
			// FIXED 9: includes/banner.php reads this setting. Ticked, the banner
			// gets a close button and stays closed for that shopper until the
			// message changes.
			array(
				'title'   => __( 'Let shoppers close the banner', 'shoutbox-for-woo' ),
				'desc'    => __( 'Show a close button on the banner. A shopper who closes it does not see it again until you change the message.', 'shoutbox-for-woo' ),
				'id'      => 'shoutbox_dismissible',
				'type'    => 'checkbox',
				'default' => 'yes',
			),
			array(
				'type' => 'sectionend',
				'id'   => 'shoutbox_main',
			),
		);
	}
}
