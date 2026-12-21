<?php
/**
 * Map block. Markup: docs/expected-markup/23-block-map.html; the map itself
 * is made by assets/build/js/map.js (Leaflet).
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_lat = $attributes['lat'] ?? null;
$sss_lng = $attributes['lng'] ?? null;

if ( ! is_numeric( $sss_lat ) || ! is_numeric( $sss_lng ) || abs( (float) $sss_lat ) > 90 || abs( (float) $sss_lng ) > 180 ) {
	return;
}

$sss_zoom = is_numeric( $attributes['zoom'] ?? null ) ? max( 1, min( 19, (int) $attributes['zoom'] ) ) : 14;
?>
<div class="container no-padding">
	<div class="row no-gutters">
		<div class="col">
			<div class="container-gb-block map">
				<div id="<?php echo esc_attr( wp_unique_id( 'gb-map-' ) ); ?>" class="gb-map" data-zoom="<?php echo esc_attr( (string) $sss_zoom ); ?>" data-lat="<?php echo esc_attr( sss_coordinate( (float) $sss_lat ) ); ?>" data-lng="<?php echo esc_attr( sss_coordinate( (float) $sss_lng ) ); ?>" style="height: 400px;">
				</div>
			</div>
		</div>
	</div>
</div>
