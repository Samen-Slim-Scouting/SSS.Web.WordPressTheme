<?php
/**
 * Scripts and styles of the map block. They are only registered here; the
 * block (block.json: viewScript, viewStyle) loads them on pages that show
 * a map.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers Leaflet and the map script, with the tile URL, the attribution
 * and the pin image.
 */
function sss_register_map_assets(): void {
	$uri   = get_template_directory_uri() . '/assets/build/';
	$asset = sss_script_asset( 'map' );

	wp_register_style( 'sss-leaflet', $uri . 'leaflet/leaflet.css', array(), '1.9.4' );
	wp_register_script( 'sss-leaflet', $uri . 'leaflet/leaflet.js', array(), '1.9.4', array( 'in_footer' => true ) );
	wp_register_script(
		'sss-map',
		$uri . 'js/map.js',
		array_merge( array( 'sss-leaflet' ), $asset['dependencies'] ),
		$asset['version'],
		array( 'in_footer' => true )
	);

	$data = array(
		'tileUrl'     => (string) sss_get_setting( 'mapTileUrl' ),
		'attribution' => '&copy; <a href="https://www.openstreetmap.org/copyright">' . esc_html__( 'OpenStreetMap-bijdragers', 'samen-slim-scouting' ) . '</a>',
		'pin'         => get_template_directory_uri() . '/assets/img/map-pin.svg',
	);
	wp_add_inline_script( 'sss-map', 'window.sssMap = ' . wp_json_encode( $data ) . ';', 'before' );
}
add_action( 'init', 'sss_register_map_assets', 5 );

/**
 * A coordinate as text with a dot and at most six decimals, whatever the
 * locale.
 *
 * @param float $value Latitude or longitude.
 */
function sss_coordinate( float $value ): string {
	return rtrim( rtrim( sprintf( '%.6F', $value ), '0' ), '.' );
}
