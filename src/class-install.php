<?php
/**
 * Installation and uninstallation functions for the Webnorth OpenStreetMap plugin.
 *
 * @package Meloniq\WebnorthOpenStreetMap
 */

namespace Meloniq\WebnorthOpenStreetMap;

/**
 * Class Install.
 */
class Install {

	/**
	 * Run on plugin activation.
	 *
	 * @return void
	 */
	public static function activate() {
		// create page 'Map' if it doesn't exist.
		$page_title   = __( 'Map Page', 'webnorth-openstreetmap' );
		$page_slug    = 'map';
		$page_content = '[webnorth_openstreetmap]';

		$page = get_page_by_path( $page_slug );
		if ( $page ) {
			// Page already exists.
			return;
		}

		$page_id = wp_insert_post(
			array(
				'post_title'   => $page_title,
				'post_name'    => $page_slug,
				'post_content' => $page_content,
				'post_status'  => 'publish',
				'post_type'    => 'page',
			)
		);
	}
}
