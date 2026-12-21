<?php
/**
 * The two widgets of the theme and the script for the gallery form.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-sss-links-widget.php';
require_once __DIR__ . '/class-sss-gallery-widget.php';

/**
 * Registers the widgets.
 */
function sss_register_widgets(): void {
	register_widget( 'SSS_Links_Widget' );
	register_widget( 'SSS_Gallery_Widget' );
}
add_action( 'widgets_init', 'sss_register_widgets' );

/**
 * Loads the media library and the gallery script where widgets are edited.
 */
function sss_enqueue_widget_admin(): void {
	$asset = sss_script_asset( 'widgets' );
	wp_enqueue_media();
	wp_enqueue_script(
		'sss-widgets',
		get_template_directory_uri() . '/assets/build/js/widgets.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);
	wp_localize_script(
		'sss-widgets',
		'sssWidgets',
		array(
			'chooseImages' => __( 'Kies de afbeeldingen', 'samen-slim-scouting' ),
			'useImages'    => __( 'Afbeeldingen gebruiken', 'samen-slim-scouting' ),
		)
	);
}

/**
 * Widgets screen only.
 *
 * @param string $hook_suffix Admin page.
 */
function sss_enqueue_widgets_screen( $hook_suffix ): void {
	if ( 'widgets.php' === $hook_suffix ) {
		sss_enqueue_widget_admin();
	}
}
add_action( 'admin_enqueue_scripts', 'sss_enqueue_widgets_screen' );
add_action( 'customize_controls_enqueue_scripts', 'sss_enqueue_widget_admin' );
