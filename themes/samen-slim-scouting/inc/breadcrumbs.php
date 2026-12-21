<?php
/**
 * Breadcrumbs. The original theme showed the breadcrumbs of Yoast SEO;
 * this function gives the same visible output without a plugin.
 * Markup: docs/expected-markup/08-breadcrumbs.html.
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
 * Returns the breadcrumb items for the current request. Every item has a
 * label and a URL; the last item (the current page) has no URL.
 *
 * @return array<int, array{label: string, url: string}>
 */
function sss_breadcrumb_items(): array {
	$items = array(
		array(
			'label' => __( 'Home', 'samen-slim-scouting' ),
			'url'   => home_url( '/' ),
		),
	);

	$link = static function ( string $label, $url ): array {
		return array(
			'label' => $label,
			'url'   => is_string( $url ) ? $url : '',
		);
	};

	if ( is_404() ) {
		$items[] = $link( __( '404-fout: pagina niet gevonden', 'samen-slim-scouting' ), '' );
	} elseif ( is_search() ) {
		/* translators: %s: the search term. */
		$items[] = $link( sprintf( __( 'Je zocht naar %s', 'samen-slim-scouting' ), get_search_query( false ) ), '' );
	} elseif ( is_page() ) {
		$page_id = (int) get_queried_object_id();
		foreach ( array_reverse( get_post_ancestors( $page_id ) ) as $ancestor ) {
			$items[] = $link( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$items[] = $link( get_the_title( $page_id ), '' );
	} elseif ( is_singular() ) {
		$post_type = get_post_type();
		if ( 'post' !== $post_type && 'attachment' !== $post_type && $post_type && get_post_type_archive_link( $post_type ) ) {
			$object  = get_post_type_object( $post_type );
			$label   = SSS_EVENT_TYPE === $post_type ? sss_event_archive_title( '', $post_type ) : ( $object ? $object->labels->name : '' );
			$items[] = $link( $label, get_post_type_archive_link( $post_type ) );
		}
		$items[] = $link( get_the_title( get_queried_object_id() ), '' );
	} elseif ( is_home() ) {
		$items[] = $link( get_the_title( (int) get_option( 'page_for_posts' ) ), '' );
	} elseif ( is_category() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			foreach ( array_reverse( get_ancestors( $term->term_id, 'category', 'taxonomy' ) ) as $ancestor ) {
				$parent  = get_term( $ancestor, 'category' );
				$items[] = $parent instanceof WP_Term ? $link( $parent->name, get_term_link( $parent ) ) : $link( '', '' );
			}
			$items[] = $link( $term->name, '' );
		}
	} elseif ( is_tag() ) {
		/* translators: %s: tag name. */
		$items[] = $link( sprintf( __( 'Tag: %s', 'samen-slim-scouting' ), single_tag_title( '', false ) ), '' );
	} elseif ( is_author() ) {
		/* translators: %s: author name. */
		$items[] = $link( sprintf( __( 'Archief van %s', 'samen-slim-scouting' ), get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) ) ), '' );
	} elseif ( is_day() ) {
		$items[] = $link( get_the_date( 'j F Y' ), '' );
	} elseif ( is_month() ) {
		$items[] = $link( get_the_date( 'F Y' ), '' );
	} elseif ( is_year() ) {
		$items[] = $link( get_the_date( 'Y' ), '' );
	} elseif ( is_post_type_archive( SSS_EVENT_TYPE ) && sss_current_event_period() ) {
		$items[] = $link( __( 'Kalender', 'samen-slim-scouting' ), get_post_type_archive_link( SSS_EVENT_TYPE ) );
		$items[] = $link( post_type_archive_title( '', false ), '' );
	} elseif ( is_post_type_archive() ) {
		$items[] = $link( post_type_archive_title( '', false ), '' );
	} elseif ( is_tax() ) {
		$items[] = $link( single_term_title( '', false ), '' );
	}

	$items = array_values( array_filter( $items, static fn( $item ) => '' !== $item['label'] ) );

	// The last item is the current page: never a link.
	$last                  = count( $items ) - 1;
	$items[ $last ]['url'] = $last > 0 ? '' : $items[ $last ]['url'];

	return $items;
}

/**
 * Prints the breadcrumbs, with the same markup as Yoast SEO. Nothing on
 * the front page.
 */
function sss_breadcrumbs(): void {
	if ( is_front_page() ) {
		return;
	}

	$items = sss_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}

	$parts = array();
	foreach ( $items as $item ) {
		if ( '' === $item['url'] ) {
			$parts[] = '<span class="breadcrumb_last" aria-current="page">' . esc_html( $item['label'] ) . '</span>';
		} else {
			$parts[] = '<span><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></span>';
		}
	}

	echo '<div class="container no-padding">';
	echo '<div id="breadcrumbs"><span>' . implode( ' » ', $parts ) . '</span></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Every part is escaped above.
	echo '</div>';
}
