<?php
/**
 * Main query adjustments: 30 items per page on archives and search, and
 * search limited to posts, pages and attachments, like the original theme.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SSS_ITEMS_PER_PAGE = 30;

/**
 * Adjusts the main query on the front end.
 *
 * @param WP_Query $query The query.
 */
function sss_pre_get_posts( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_search() ) {
		$query->set( 'posts_per_page', SSS_ITEMS_PER_PAGE );
		$query->set( 'post_type', array( 'post', 'page', 'attachment' ) );
		$query->set( 'post_status', array( 'publish', 'inherit' ) );
	} elseif ( $query->is_archive() ) {
		$query->set( 'posts_per_page', SSS_ITEMS_PER_PAGE );
	}
}
add_action( 'pre_get_posts', 'sss_pre_get_posts' );
