<?php
/**
 * Block editor styles: the canvas shows the fonts, text and content width
 * of the front end (assets/build/css/editor.css), with links in the main
 * colour from the settings.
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
 * Registers the editor stylesheet.
 */
function sss_editor_styles(): void {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/build/css/editor.css' );
}
add_action( 'after_setup_theme', 'sss_editor_styles' );

/**
 * Returns the hex value of a main colour. Keep in step with
 * src/scss/abstracts/_variables.scss.
 *
 * @param string $main_color Main colour class, such as green-main.
 */
function sss_main_color_hex( string $main_color ): string {
	$hex = array(
		'green-main'  => '#00a551',
		'blue-main'   => '#0066b2',
		'yellow-main' => '#fcdd17',
		'red-main'    => '#e1071a',
		'orange-main' => '#f2940a',
		'purple-main' => '#921c7f',
	);

	return $hex[ $main_color ] ?? $hex['green-main'];
}

/**
 * Adds the link colour of the chosen main colour to the editor styles.
 *
 * @param mixed $settings Block editor settings.
 * @return mixed
 */
function sss_editor_link_color( $settings ) {
	if ( ! is_array( $settings ) ) {
		return $settings;
	}

	$color = sss_main_color_hex( (string) sss_get_setting( 'primaryColor' ) );

	$settings['styles']   = is_array( $settings['styles'] ?? null ) ? $settings['styles'] : array();
	$settings['styles'][] = array( 'css' => 'a { color: ' . $color . '; }' );

	return $settings;
}
add_filter( 'block_editor_settings_all', 'sss_editor_link_color' );
