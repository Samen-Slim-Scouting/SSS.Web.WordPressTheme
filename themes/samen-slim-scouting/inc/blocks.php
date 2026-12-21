<?php
/**
 * The theme's own blocks: the block category, registration of the built
 * blocks in assets/build/blocks/ and small helpers for render.php.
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
 * Names of the built blocks (folders in assets/build/blocks/).
 *
 * @return string[]
 */
function sss_block_names(): array {
	return array( 'callout', 'two-columns', 'featured-items', 'featured-item', 'news-items', 'map', 'calendar' );
}

/**
 * Registers the blocks.
 */
function sss_register_blocks(): void {
	foreach ( sss_block_names() as $name ) {
		$path = get_template_directory() . '/assets/build/blocks/' . $name;
		if ( file_exists( $path . '/block.json' ) ) {
			register_block_type( $path );
		}
	}
}
add_action( 'init', 'sss_register_blocks' );

/**
 * Adds the block category "Samen Slim Scouting" at the top.
 *
 * @param mixed $categories Block categories.
 * @return mixed
 */
function sss_block_category( $categories ) {
	if ( ! is_array( $categories ) ) {
		return $categories;
	}

	array_unshift(
		$categories,
		array(
			'slug'  => 'samen-slim-scouting',
			'title' => __( 'Samen Slim Scouting', 'samen-slim-scouting' ),
			'icon'  => null,
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'sss_block_category' );

/**
 * Gives the block editor scripts the theme URL and the main colour, for
 * the icon picker and the colours of the block previews.
 */
function sss_block_editor_data(): void {
	$data = array(
		'url'          => get_template_directory_uri(),
		'mainColor'    => (string) sss_get_setting( 'primaryColor' ),
		'supportColor' => (string) sss_get_setting( 'supportColor' ),
	);

	wp_add_inline_script( 'wp-blocks', 'window.sssTheme = ' . wp_json_encode( $data ) . ';', 'before' );

	// The URL input has a minimum width of 300px, wider than the sidebar.
	wp_add_inline_style( 'wp-block-editor', '.sss-url-input.block-editor-url-input{min-width:0;width:100%}' );
}
add_action( 'enqueue_block_editor_assets', 'sss_block_editor_data' );

/**
 * The callout icons: file name (without .png) => width and height.
 * The labels are in the block editor (src/blocks/callout/edit.js).
 *
 * @return array<string, array{0: int, 1: int}>
 */
function sss_callout_icons(): array {
	return array(
		'axe'          => array( 425, 637 ),
		'buoy'         => array( 425, 452 ),
		'gps'          => array( 425, 638 ),
		'carabiners'   => array( 425, 285 ),
		'wood'         => array( 425, 425 ),
		'compass'      => array( 425, 370 ),
		'lamp'         => array( 425, 638 ),
		'rope'         => array( 425, 283 ),
		'flashlight'   => array( 425, 292 ),
		'pocket-knife' => array( 425, 340 ),
	);
}

/**
 * Returns the button of a block as HTML, or '' without a URL.
 * Markup as in the original theme: <a class="btn {colour}" href="…">text</a>.
 *
 * @param mixed  $button Block attribute {text, url, color}.
 * @param string $title  Optional title attribute.
 */
function sss_block_button( $button, string $title = '' ): string {
	$button = is_array( $button ) ? $button : array();
	$url    = is_string( $button['url'] ?? null ) ? trim( $button['url'] ) : '';

	if ( '' === $url ) {
		return '';
	}

	$color = in_array( $button['color'] ?? '', array( 'blue', 'green', 'black' ), true ) ? $button['color'] : 'blue';
	$text  = is_string( $button['text'] ?? null ) ? $button['text'] : '';

	$title = '' === $title ? '' : ' title="' . esc_attr( $title ) . '"';

	return '<a class="btn ' . esc_attr( $color ) . '" href="' . esc_url( $url ) . '"' . $title . '>' . esc_html( $text ) . '</a>';
}

/**
 * The published posts of the news items block, in the chosen order, with
 * the data that render.php prints. Unknown, unpublished and other post types
 * are skipped; a password protected post shows no text.
 *
 * @param mixed $ids Post IDs (block attribute).
 * @return array<int, array{url: string, image: string, date: string, title: string, text: string}>
 */
function sss_news_items( $ids ): array {
	$items = array();

	foreach ( is_array( $ids ) ? $ids : array() as $id ) {
		$post = get_post( absint( $id ) );
		if ( ! $post || 'post' !== $post->post_type || 'publish' !== $post->post_status ) {
			continue;
		}

		$text = '';
		if ( ! post_password_required( $post ) ) {
			// 25 words of the content, as in the original theme.
			$text = wp_trim_words( strip_shortcodes( $post->post_content ), 25, ' ...' );
			$text = html_entity_decode( $text, ENT_QUOTES, get_bloginfo( 'charset' ) );
		}

		$items[] = array(
			'url'   => (string) get_permalink( $post ),
			'image' => (string) get_the_post_thumbnail_url( $post, 'medium' ),
			'date'  => (string) get_the_date( 'd F Y', $post ),
			'title' => html_entity_decode( get_the_title( $post ), ENT_QUOTES, get_bloginfo( 'charset' ) ),
			'text'  => $text,
		);
	}

	return $items;
}

/**
 * The next published events (post type sss_event, phase 4), with an event
 * date from today on in the site's time zone, soonest first. Without the post
 * type the list is empty.
 *
 * @param int $count Number of events, 1 to 20.
 * @return array<int, array{url: string, title: string, date: string}>
 */
function sss_upcoming_events( int $count ): array {
	if ( ! post_type_exists( 'sss_event' ) ) {
		return array();
	}

	$posts = get_posts(
		array(
			'post_type'        => 'sss_event',
			'post_status'      => 'publish',
			'posts_per_page'   => min( 20, max( 1, $count ) ),
			'no_found_rows'    => true,
			'suppress_filters' => false,
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- the event date lives in post meta; the list is short.
			'meta_query'       => array(
				'event_date' => array(
					'key'     => 'sss_event_date',
					'value'   => wp_date( 'Ymd' ),
					'compare' => '>=',
					'type'    => 'NUMERIC',
				),
			),
			'orderby'          => array(
				'event_date' => 'ASC',
				'title'      => 'ASC',
			),
		)
	);

	$events = array();
	foreach ( $posts as $post ) {
		$date = DateTimeImmutable::createFromFormat( '!Ymd', (string) get_post_meta( $post->ID, 'sss_event_date', true ) );
		if ( ! $date ) {
			continue;
		}
		$events[] = array(
			'url'   => (string) get_permalink( $post ),
			'title' => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
			'date'  => $date->format( 'd.m.Y' ),
		);
	}

	return $events;
}
