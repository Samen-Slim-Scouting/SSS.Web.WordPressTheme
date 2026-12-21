<?php
/**
 * The top of the page below the header: the slider on the front page, the
 * banner on other pages. Decides what to show; the markup is in
 * template-parts/slider.php and template-parts/banner.php.
 *
 * Rules (as in scoutingnl 2020):
 * - Slider: only on the front page, if it uses the template "Homepagina"
 *   and "Slider tonen" is on.
 * - Banner: on pages (not the Homepagina template) and posts with "Banner
 *   tonen" on, and always on category archives. Image: its own image, else
 *   the default banner image from the settings.
 * - #main: empty class on the front page, has-banner with a banner,
 *   otherwise no-banner.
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
 * Returns the URL of an image attachment at full size, or ''.
 *
 * @param int $attachment_id Attachment ID.
 */
function sss_image_url( int $attachment_id ): string {
	$url = $attachment_id > 0 ? wp_get_attachment_image_url( $attachment_id, 'full' ) : false;

	return is_string( $url ) ? $url : '';
}

/**
 * Returns the slider to show, or null.
 *
 * @return array{type: string, slides: array<int, array{url: string, heading: string}>, videoHeading: string}|null
 */
function sss_current_slider(): ?array {
	static $result = false;

	if ( false !== $result ) {
		return $result;
	}

	$result  = null;
	$page_id = (int) get_queried_object_id();

	if ( ! is_front_page() || ! is_page() || SSS_HOMEPAGE_TEMPLATE !== get_page_template_slug( $page_id ) ) {
		return $result;
	}

	$slider = sss_get_slider( $page_id );
	if ( ! $slider['show'] ) {
		return $result;
	}

	if ( 'video' === $slider['type'] ) {
		$result = array(
			'type'         => 'video',
			'slides'       => array(),
			'videoHeading' => $slider['videoHeading'],
		);
		return $result;
	}

	$slides = array();
	foreach ( $slider['slides'] as $slide ) {
		$url = sss_image_url( $slide['imageId'] );
		if ( '' !== $url ) {
			$slides[] = array(
				'url'     => $url,
				'heading' => $slide['heading'],
			);
		}
	}

	if ( $slides ) {
		$result = array(
			'type'         => 'slider',
			'slides'       => $slides,
			'videoHeading' => '',
		);
	}

	return $result;
}

/**
 * Returns the banner to show, or null.
 *
 * @return array{type: string, url: string, heading: string}|null
 */
function sss_current_banner(): ?array {
	static $result = false;

	if ( false !== $result ) {
		return $result;
	}

	$result = null;

	if ( is_front_page() ) {
		return $result;
	}

	$default = sss_image_url( (int) sss_get_setting( 'defaultBannerImage' ) );

	if ( is_category() ) {
		$result = array(
			'type'    => 'low',
			'url'     => $default,
			'heading' => '',
		);
		return $result;
	}

	if ( ! is_singular( array( 'post', 'page' ) ) ) {
		return $result;
	}

	$post_id = (int) get_queried_object_id();
	if ( is_page() && SSS_HOMEPAGE_TEMPLATE === get_page_template_slug( $post_id ) ) {
		return $result;
	}

	$banner = sss_get_banner( $post_id );
	if ( $banner['show'] ) {
		$own    = sss_image_url( $banner['imageId'] );
		$result = array(
			'type'    => $banner['type'],
			'url'     => '' !== $own ? $own : $default,
			'heading' => $banner['heading'],
		);
	}

	return $result;
}

/**
 * Returns the class of #main.
 */
function sss_main_class(): string {
	if ( is_front_page() ) {
		return '';
	}

	return sss_current_banner() ? 'has-banner' : 'no-banner';
}

/**
 * Prints the slider or the banner.
 */
function sss_page_head(): void {
	if ( is_front_page() ) {
		get_template_part( 'template-parts/slider' );
	} else {
		get_template_part( 'template-parts/banner' );
	}
}
