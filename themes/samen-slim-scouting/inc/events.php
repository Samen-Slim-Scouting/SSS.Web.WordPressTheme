<?php
/**
 * Calendar items: the post type sss_event (URL /kalenderitems/), its event
 * date (post meta sss_event_date, Ymd) and the archives. The main archive
 * lists the upcoming items; /kalenderitems/2026/, /2026/12/ and
 * /2026/12/23/ list the items of that period by event date, with feeds and
 * paging, like the original theme.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SSS_EVENT_TYPE     = 'sss_event';
const SSS_EVENT_DATE_KEY = 'sss_event_date';
const SSS_EVENT_SLUG     = 'kalenderitems';
// Raise when the rewrite rules change, so they are flushed once.
const SSS_REWRITE_VERSION = '1';

/**
 * Registers the post type and the event date.
 */
function sss_register_events(): void {
	register_post_type(
		SSS_EVENT_TYPE,
		array(
			'labels'        => array(
				'name'                  => __( 'Kalenderitems', 'samen-slim-scouting' ),
				'singular_name'         => __( 'Kalenderitem', 'samen-slim-scouting' ),
				'menu_name'             => __( 'Kalenderitems', 'samen-slim-scouting' ),
				'all_items'             => __( 'Alle kalenderitems', 'samen-slim-scouting' ),
				'add_new'               => __( 'Nieuw kalenderitem', 'samen-slim-scouting' ),
				'add_new_item'          => __( 'Nieuw kalenderitem', 'samen-slim-scouting' ),
				'new_item'              => __( 'Nieuw kalenderitem', 'samen-slim-scouting' ),
				'edit_item'             => __( 'Kalenderitem bewerken', 'samen-slim-scouting' ),
				'view_item'             => __( 'Kalenderitem bekijken', 'samen-slim-scouting' ),
				'view_items'            => __( 'Kalenderitems bekijken', 'samen-slim-scouting' ),
				'search_items'          => __( 'Kalenderitems zoeken', 'samen-slim-scouting' ),
				'not_found'             => __( 'Geen kalenderitems gevonden.', 'samen-slim-scouting' ),
				'not_found_in_trash'    => __( 'Geen kalenderitems in de prullenbak.', 'samen-slim-scouting' ),
				'archives'              => __( 'Kalender', 'samen-slim-scouting' ),
				'item_published'        => __( 'Kalenderitem gepubliceerd.', 'samen-slim-scouting' ),
				'item_updated'          => __( 'Kalenderitem bijgewerkt.', 'samen-slim-scouting' ),
				'items_list'            => __( 'Lijst met kalenderitems', 'samen-slim-scouting' ),
				'items_list_navigation' => __( 'Navigatie door de kalenderitems', 'samen-slim-scouting' ),
				'filter_items_list'     => __( 'Kalenderitems filteren', 'samen-slim-scouting' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'menu_position' => 5,
			'menu_icon'     => 'dashicons-calendar-alt',
			'supports'      => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'page-attributes' ),
			'taxonomies'    => array( 'category', 'post_tag' ),
			'has_archive'   => SSS_EVENT_SLUG,
			'rewrite'       => array( 'slug' => SSS_EVENT_SLUG ),
		)
	);

	register_post_meta(
		SSS_EVENT_TYPE,
		SSS_EVENT_DATE_KEY,
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'sanitize_callback' => 'sss_sanitize_event_date',
			'auth_callback'     => static fn( $allowed, $meta_key, $post_id ) => current_user_can( 'edit_post', (int) $post_id ),
			'show_in_rest'      => true,
		)
	);

	// Date archives by event date, above the rules of the post type.
	$period = SSS_EVENT_SLUG . '/([0-9]{4}(?:/[0-9]{1,2}){0,2})';
	$query  = 'index.php?post_type=' . SSS_EVENT_TYPE . '&sss_period=$matches[1]';
	add_rewrite_rule( $period . '/feed/(feed|rdf|rss|rss2|atom)/?$', $query . '&feed=$matches[2]', 'top' );
	add_rewrite_rule( $period . '/(feed|rdf|rss|rss2|atom)/?$', $query . '&feed=$matches[2]', 'top' );
	add_rewrite_rule( $period . '/page/([0-9]{1,})/?$', $query . '&paged=$matches[2]', 'top' );
	add_rewrite_rule( $period . '/?$', $query, 'top' );
}
add_action( 'init', 'sss_register_events' );

/**
 * Flushes the rewrite rules once after the theme is activated or updated
 * with new rules (an update does not fire after_switch_theme).
 */
function sss_maybe_flush_rewrite_rules(): void {
	if ( get_option( 'sss_rewrite_version' ) !== SSS_REWRITE_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'sss_rewrite_version', SSS_REWRITE_VERSION );
	}
}
add_action( 'init', 'sss_maybe_flush_rewrite_rules', 100 );

/**
 * Leaves no rules behind when another theme is activated: WordPress builds
 * the rules again, without ours, on the next request.
 */
function sss_remove_rewrite_rules(): void {
	delete_option( 'rewrite_rules' );
	delete_option( 'sss_rewrite_version' );
}
add_action( 'switch_theme', 'sss_remove_rewrite_rules' );

/**
 * Adds the query var of the date archives.
 *
 * @param array $vars Public query vars.
 * @return array
 */
function sss_event_query_vars( array $vars ): array {
	$vars[] = 'sss_period';
	return $vars;
}
add_filter( 'query_vars', 'sss_event_query_vars' );

/**
 * Cleans an event date: a valid date as Ymd, or an empty string.
 *
 * @param mixed $value Raw value.
 */
function sss_sanitize_event_date( $value ): string {
	$value = is_scalar( $value ) ? (string) $value : '';
	$date  = DateTimeImmutable::createFromFormat( '!Ymd', $value );

	return $date && $date->format( 'Ymd' ) === $value ? $value : '';
}

/**
 * Returns the event date of an item as dd.mm.yyyy, or an empty string.
 *
 * @param int $post_id Post ID.
 */
function sss_event_date_label( int $post_id ): string {
	$value = sss_sanitize_event_date( get_post_meta( $post_id, SSS_EVENT_DATE_KEY, true ) );

	return '' === $value ? '' : DateTimeImmutable::createFromFormat( '!Ymd', $value )->format( 'd.m.Y' );
}

/**
 * Reads the period of a date archive (2026, 2026/12 or 2026/12/23).
 *
 * @param string $period The query var sss_period.
 * @return array{start: string, end: string, title: string}|null Null when the period is not a valid date.
 */
function sss_event_period( string $period ): ?array {
	$parts = array_map( 'intval', explode( '/', $period ) );
	$year  = $parts[0];
	$month = $parts[1] ?? 0;
	$day   = $parts[2] ?? 0;

	if ( $year < 1000 || count( $parts ) > 3 ) {
		return null;
	}
	if ( 1 === count( $parts ) ) {
		return array(
			'start' => sprintf( '%04d0101', $year ),
			'end'   => sprintf( '%04d1231', $year ),
			'title' => (string) $year,
		);
	}
	if ( $month < 1 || $month > 12 || ( 3 === count( $parts ) && ! checkdate( $month, $day, $year ) ) ) {
		return null;
	}

	$first = new DateTimeImmutable( sprintf( '%04d-%02d-%02d', $year, $month, max( 1, $day ) ), wp_timezone() );
	if ( 2 === count( $parts ) ) {
		return array(
			'start' => $first->format( 'Ym01' ),
			'end'   => $first->format( 'Ymt' ),
			'title' => wp_date( 'F Y', $first->getTimestamp() ),
		);
	}

	return array(
		'start' => $first->format( 'Ymd' ),
		'end'   => $first->format( 'Ymd' ),
		'title' => wp_date( 'j F Y', $first->getTimestamp() ),
	);
}

/**
 * The period of the current date archive, or null.
 *
 * @return array{start: string, end: string, title: string}|null
 */
function sss_current_event_period(): ?array {
	$period = get_query_var( 'sss_period' );

	return is_string( $period ) && '' !== $period ? sss_event_period( $period ) : null;
}

/**
 * Selects the items of the calendar archive by event date: from today on,
 * or within the period of a date archive; soonest first.
 *
 * @param WP_Query $query The query.
 */
function sss_event_archive_query( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( SSS_EVENT_TYPE ) ) {
		return;
	}

	$period = (string) $query->get( 'sss_period' );
	$clause = array(
		'key'     => SSS_EVENT_DATE_KEY,
		'value'   => wp_date( 'Ymd' ),
		'compare' => '>=',
		'type'    => 'NUMERIC',
	);

	if ( '' !== $period ) {
		$range = sss_event_period( $period );
		if ( ! $range ) {
			// Not a valid date: an empty archive.
			$query->set( 'post__in', array( 0 ) );
			return;
		}
		$clause['value']   = array( $range['start'], $range['end'] );
		$clause['compare'] = 'BETWEEN';
	}

	$query->set( 'meta_query', array( 'event_date' => $clause ) );
	$query->set(
		'orderby',
		array(
			'event_date' => 'ASC',
			'title'      => 'ASC',
		)
	);
}
add_action( 'pre_get_posts', 'sss_event_archive_query' );

/**
 * Title of the calendar archive: "Kalender", or the period of a date
 * archive. Used for the h1 and the document title.
 *
 * @param string $title     Archive title.
 * @param string $post_type Post type.
 */
function sss_event_archive_title( $title, $post_type = '' ) {
	if ( SSS_EVENT_TYPE !== $post_type ) {
		return $title;
	}

	$period = is_post_type_archive( SSS_EVENT_TYPE ) ? sss_current_event_period() : null;

	return $period ? $period['title'] : __( 'Kalender', 'samen-slim-scouting' );
}
add_filter( 'post_type_archive_title', 'sss_event_archive_title', 10, 2 );

/**
 * Hides the event date from the "Custom fields" box (supports
 * custom-fields), so that box cannot overwrite the date of the panel.
 *
 * @param bool   $is_protected Whether the key is protected.
 * @param string $meta_key     Meta key.
 */
function sss_protect_event_date( $is_protected, $meta_key ) {
	return SSS_EVENT_DATE_KEY === $meta_key ? true : $is_protected;
}
add_filter( 'is_protected_meta', 'sss_protect_event_date', 10, 2 );

/**
 * URL of a date archive: /kalenderitems/2026/12/23/, or the query string
 * version when the site has no pretty permalinks.
 *
 * @param int $year  Year.
 * @param int $month Month, 1 to 12.
 * @param int $day   Day of the month.
 */
function sss_event_day_url( int $year, int $month, int $day ): string {
	$period = sprintf( '%04d/%02d/%02d', $year, $month, $day );

	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		return add_query_arg(
			array(
				'post_type'  => SSS_EVENT_TYPE,
				'sss_period' => $period,
			),
			home_url( '/' )
		);
	}

	return home_url( user_trailingslashit( SSS_EVENT_SLUG . '/' . $period ) );
}

/**
 * Days of a month with at least one published calendar item, in one query.
 *
 * @param int $year  Year.
 * @param int $month Month, 1 to 12.
 * @return array<int, int> Day of the month => number of items.
 */
function sss_event_days( int $year, int $month ): array {
	$start = new DateTimeImmutable( sprintf( '%04d-%02d-01', $year, $month ) );
	$first = $start->format( 'Ymd' );
	$last  = $start->format( 'Ymt' );
	$ids   = get_posts(
		array(
			'post_type'        => SSS_EVENT_TYPE,
			'post_status'      => 'publish',
			'posts_per_page'   => 100,
			'fields'           => 'ids',
			'no_found_rows'    => true,
			'suppress_filters' => false,
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- the event date lives in post meta; one month at a time.
			'meta_query'       => array(
				array(
					'key'     => SSS_EVENT_DATE_KEY,
					'value'   => array( $first, $last ),
					'compare' => 'BETWEEN',
					'type'    => 'NUMERIC',
				),
			),
		)
	);

	$days = array();
	foreach ( $ids as $id ) {
		$date = sss_sanitize_event_date( get_post_meta( (int) $id, SSS_EVENT_DATE_KEY, true ) );
		if ( '' !== $date ) {
			$day          = (int) substr( $date, 6, 2 );
			$days[ $day ] = ( $days[ $day ] ?? 0 ) + 1;
		}
	}

	return $days;
}
