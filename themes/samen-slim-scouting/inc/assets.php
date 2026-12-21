<?php
/**
 * Front-end styles and scripts. Everything is self-hosted; nothing is
 * loaded from a CDN.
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
 * Returns the theme version, used to bust caches after an update.
 */
function sss_theme_version(): string {
	$version = wp_get_theme( get_template() )->get( 'Version' );

	return is_string( $version ) && '' !== $version ? $version : '2.0.22';
}

/**
 * Reads the dependencies and version that wp-scripts writes next to a
 * built script.
 *
 * @param string $name Script name in assets/build/js/, without extension.
 * @return array{dependencies: string[], version: string}
 */
function sss_script_asset( string $name ): array {
	$file  = get_template_directory() . '/assets/build/js/' . $name . '.asset.php';
	$asset = is_readable( $file ) ? require $file : array();

	return array(
		'dependencies' => isset( $asset['dependencies'] ) && is_array( $asset['dependencies'] ) ? $asset['dependencies'] : array(),
		'version'      => isset( $asset['version'] ) && is_string( $asset['version'] ) ? $asset['version'] : sss_theme_version(),
	);
}

/**
 * Enqueues the front-end styles and the menu script.
 */
function sss_enqueue_assets(): void {
	$uri     = get_template_directory_uri();
	$version = sss_theme_version();

	wp_enqueue_style( 'sss-fontawesome', $uri . '/assets/build/fontawesome/css/fontawesome.css', array(), '5.15.4' );
	wp_enqueue_style( 'sss-theme', $uri . '/assets/build/css/theme.css', array( 'sss-fontawesome' ), $version );

	$menu = sss_script_asset( 'menu' );
	wp_enqueue_script(
		'sss-menu',
		$uri . '/assets/build/js/menu.js',
		$menu['dependencies'],
		$menu['version'],
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sss_enqueue_assets' );

/**
 * Enqueues the slider script, only on a front page that shows a slider
 * with more than one slide or the video.
 */
function sss_enqueue_slider(): void {
	$slider = sss_current_slider();
	if ( ! $slider || ( 'slider' === $slider['type'] && count( $slider['slides'] ) < 2 ) ) {
		return;
	}

	$asset = sss_script_asset( 'slider' );
	wp_enqueue_script(
		'sss-slider',
		get_template_directory_uri() . '/assets/build/js/slider.js',
		$asset['dependencies'],
		$asset['version'],
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sss_enqueue_slider' );

/**
 * Enqueues the banner and slider panels in the block editor of posts and
 * pages, and the event date panel of calendar items. Not in the widget editor: the script needs wp-editor, which
 * WordPress does not allow there.
 */
function sss_enqueue_editor(): void {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'post' !== $screen->base || ! in_array( $screen->post_type, array( 'post', 'page', SSS_EVENT_TYPE ), true ) ) {
		return;
	}

	$asset = sss_script_asset( 'editor' );
	wp_enqueue_script(
		'sss-editor',
		get_template_directory_uri() . '/assets/build/js/editor.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);
	wp_set_script_translations( 'sss-editor', 'samen-slim-scouting', get_template_directory() . '/languages' );
}
add_action( 'enqueue_block_editor_assets', 'sss_enqueue_editor' );
