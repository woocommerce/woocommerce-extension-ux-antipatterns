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
		$settings = array(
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

		// FIXED 15: "Show on" no longer wants page slugs typed into a box. It
		// is a list of the places a store has, each one a checkbox, all ticked
		// to start with, under a line that says what the list does.
		$places = shoutbox_banner_places();
		$last   = array_key_last( $places );
		$where  = array(
			array(
				'title' => __( 'Where it shows', 'shoutbox-for-woo' ),
				'desc'  => __( 'Untick a place to hide the banner there. "Other pages" covers everything not listed, such as blog posts and pages you add later.', 'shoutbox-for-woo' ),
				'type'  => 'title',
				'id'    => 'shoutbox_where',
			),
		);
		foreach ( $places as $place => $label ) {
			$field = array(
				'desc'          => $label,
				'id'            => 'shoutbox_show_on_' . $place,
				'type'          => 'checkbox',
				'default'       => 'yes',
				'checkboxgroup' => '',
			);
			if ( array_key_first( $places ) === $place ) {
				$field['title']         = __( 'Show on', 'shoutbox-for-woo' );
				$field['checkboxgroup'] = 'start';
			} elseif ( $last === $place ) {
				$field['checkboxgroup'] = 'end';
			}
			$where[] = $field;
		}
		$where[] = array(
			'type' => 'sectionend',
			'id'   => 'shoutbox_where',
		);

		return array_merge( $settings, $where );
	}
}
