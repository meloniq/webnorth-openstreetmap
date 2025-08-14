<?php
/**
 * Plugin Name:       Webnorth OpenStreetMap
 * Plugin URI:        https://blog.meloniq.net/kontakt/
 *
 * Description:       Adds a page with OpenStreetMap map and weather information.
 * Tags:              map, weather, openstreetmap
 *
 * Requires at least: 6.8
 * Requires PHP:      8.2
 * Version:           1.0
 *
 * Author:            MELONIQ.NET
 * Author URI:        https://meloniq.net/
 *
 * License:           GPLv2
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.html
 *
 * Text Domain:       webnorth-openstreetmap
 *
 * @package Meloniq\WebnorthOpenStreetMap
 */

namespace Meloniq\WebnorthOpenStreetMap;

// If this file is accessed directly, then abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Setup plugin data.
 *
 * @return void
 */
function setup() {
	global $webnorth_openstreetmap;

	require_once trailingslashit( __DIR__ ) . 'src/class-weather-station-cpt.php';
	require_once trailingslashit( __DIR__ ) . 'src/class-weather-station-metabox.php';

	$webnorth_openstreetmap['weather-station-cpt']     = new Weather_Station_CPT();
	$webnorth_openstreetmap['weather-station-metabox'] = new Weather_Station_Metabox();
}
add_action( 'after_setup_theme', 'Meloniq\WebnorthOpenStreetMap\setup' );

/**
 * Run on plugin activation.
 *
 * @return void
 */
function activate() {
	require_once trailingslashit( __DIR__ ) . 'src/class-install.php';

	Install::activate();
}
register_activation_hook( __FILE__, 'Meloniq\WebnorthOpenStreetMap\activate' );
