<?php
/**
 * Post meta for the banner (pages and posts) and the slider (pages with
 * the template "Homepagina"). Both are edited in a panel in the block
 * editor (src/js/editor.js) and read through the helpers below, which
 * always return complete, valid values.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SSS_HOMEPAGE_TEMPLATE = 'page-templates/homepage.php';

/**
 * Default banner values.
 *
 * @return array{show: bool, imageId: int, heading: string, type: string}
 */
function sss_banner_defaults(): array {
	return array(
		'show'    => false,
		'imageId' => 0,
		'heading' => '',
		'type'    => 'low',
	);
}

/**
 * Default slider values.
 *
 * @return array{show: bool, type: string, slides: array<int, array{imageId: int, heading: string}>, videoHeading: string}
 */
function sss_slider_defaults(): array {
	return array(
		'show'         => false,
		'type'         => 'slider',
		'slides'       => array(),
		'videoHeading' => '',
	);
}

/**
 * Cleans a banner value.
 *
 * @param mixed $value Raw value.
 * @return array{show: bool, imageId: int, heading: string, type: string}
 */
function sss_sanitize_banner( $value ): array {
	$value = is_array( $value ) ? $value : array();

	return array(
		'show'    => ! empty( $value['show'] ),
		'imageId' => isset( $value['imageId'] ) && is_scalar( $value['imageId'] ) ? absint( $value['imageId'] ) : 0,
		'heading' => isset( $value['heading'] ) && is_scalar( $value['heading'] ) ? sanitize_text_field( (string) $value['heading'] ) : '',
		'type'    => isset( $value['type'] ) && 'high' === $value['type'] ? 'high' : 'low',
	);
}

/**
 * Cleans a slider value. Slides without an image are kept, so an editor
 * can add the image later; they are skipped when the page is shown.
 *
 * @param mixed $value Raw value.
 * @return array{show: bool, type: string, slides: array<int, array{imageId: int, heading: string}>, videoHeading: string}
 */
function sss_sanitize_slider( $value ): array {
	$value  = is_array( $value ) ? $value : array();
	$slides = array();

	if ( isset( $value['slides'] ) && is_array( $value['slides'] ) ) {
		foreach ( array_slice( $value['slides'], 0, 20 ) as $slide ) {
			if ( ! is_array( $slide ) ) {
				continue;
			}
			$slides[] = array(
				'imageId' => isset( $slide['imageId'] ) && is_scalar( $slide['imageId'] ) ? absint( $slide['imageId'] ) : 0,
				'heading' => isset( $slide['heading'] ) && is_scalar( $slide['heading'] ) ? sanitize_text_field( (string) $slide['heading'] ) : '',
			);
		}
	}

	return array(
		'show'         => ! empty( $value['show'] ),
		'type'         => isset( $value['type'] ) && 'video' === $value['type'] ? 'video' : 'slider',
		'slides'       => $slides,
		'videoHeading' => isset( $value['videoHeading'] ) && is_scalar( $value['videoHeading'] ) ? sanitize_text_field( (string) $value['videoHeading'] ) : '',
	);
}

/**
 * Registers the two meta keys with a REST schema, so the block editor can
 * read and save them.
 */
function sss_register_meta(): void {
	$auth = static function ( $allowed, $meta_key, $post_id ) {
		return current_user_can( 'edit_post', (int) $post_id );
	};

	$banner_schema = array(
		'type'                 => 'object',
		'additionalProperties' => false,
		'properties'           => array(
			'show'    => array( 'type' => 'boolean' ),
			'imageId' => array( 'type' => 'integer' ),
			'heading' => array( 'type' => 'string' ),
			'type'    => array(
				'type' => 'string',
				'enum' => array( 'low', 'high' ),
			),
		),
	);

	foreach ( array( 'post', 'page' ) as $post_type ) {
		register_post_meta(
			$post_type,
			'sss_banner',
			array(
				'type'              => 'object',
				'single'            => true,
				'default'           => sss_banner_defaults(),
				'sanitize_callback' => 'sss_sanitize_banner',
				'auth_callback'     => $auth,
				'show_in_rest'      => array( 'schema' => $banner_schema ),
			)
		);
	}

	register_post_meta(
		'page',
		'sss_slider',
		array(
			'type'              => 'object',
			'single'            => true,
			'default'           => sss_slider_defaults(),
			'sanitize_callback' => 'sss_sanitize_slider',
			'auth_callback'     => $auth,
			'show_in_rest'      => array(
				'schema' => array(
					'type'                 => 'object',
					'additionalProperties' => false,
					'properties'           => array(
						'show'         => array( 'type' => 'boolean' ),
						'type'         => array(
							'type' => 'string',
							'enum' => array( 'slider', 'video' ),
						),
						'slides'       => array(
							'type'  => 'array',
							'items' => array(
								'type'                 => 'object',
								'additionalProperties' => false,
								'properties'           => array(
									'imageId' => array( 'type' => 'integer' ),
									'heading' => array( 'type' => 'string' ),
								),
							),
						),
						'videoHeading' => array( 'type' => 'string' ),
					),
				),
			),
		)
	);
}
add_action( 'init', 'sss_register_meta' );

/**
 * Returns the banner of a post or page, always complete.
 *
 * @param int $post_id Post ID.
 * @return array{show: bool, imageId: int, heading: string, type: string}
 */
function sss_get_banner( int $post_id ): array {
	return sss_sanitize_banner( get_post_meta( $post_id, 'sss_banner', true ) );
}

/**
 * Returns the slider of a page, always complete.
 *
 * @param int $post_id Page ID.
 * @return array{show: bool, type: string, slides: array<int, array{imageId: int, heading: string}>, videoHeading: string}
 */
function sss_get_slider( int $post_id ): array {
	return sss_sanitize_slider( get_post_meta( $post_id, 'sss_slider', true ) );
}
