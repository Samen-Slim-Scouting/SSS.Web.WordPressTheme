<?php
/**
 * Step 3: page templates of the old theme to the templates of the new
 * theme. Without this, those pages fall back to the default template and
 * lose the slider, the sidebar or the search form.
 *
 * @package   Samen_Slim_Scouting_Migration
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Old template file => new template file.
 *
 * @return array<string, string>
 */
function sss_migration_template_map(): array {
	return array(
		'home.php'         => 'page-templates/homepage.php',
		'page-sidebar.php' => 'page-templates/page-sidebar.php',
		'page-search.php'  => 'page-templates/page-search.php',
	);
}

/**
 * Pages with an old template.
 *
 * @return array<int, object{post_id: string, meta_value: string}>
 */
function sss_migration_old_template_pages(): array {
	global $wpdb;

	$map = array_keys( sss_migration_template_map() );
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- one-off migration query.
	$rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT pm.post_id, pm.meta_value FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_wp_page_template' AND pm.meta_value IN (%s, %s, %s) AND p.post_type = 'page' ORDER BY pm.post_id LIMIT 2000",
			$map[0],
			$map[1],
			$map[2]
		)
	);

	return is_array( $rows ) ? $rows : array();
}

/**
 * Step 3.
 *
 * @param bool $dry       Preview only.
 * @param bool $overwrite Not used: an old template is always replaced.
 * @return array<string, mixed>|WP_Error
 */
function sss_migration_step_templates( bool $dry, bool $overwrite ) {
	unset( $overwrite );

	$result = sss_migration_result();
	$map    = sss_migration_template_map();
	$names  = array(
		'page-templates/homepage.php'     => __( 'Homepagina', 'samen-slim-scouting-migration' ),
		'page-templates/page-sidebar.php' => __( 'Pagina met sidebar', 'samen-slim-scouting-migration' ),
		'page-templates/page-search.php'  => __( 'Pagina met zoekformulier', 'samen-slim-scouting-migration' ),
	);

	foreach ( sss_migration_old_template_pages() as $row ) {
		$id  = (int) $row->post_id;
		$new = $map[ $row->meta_value ];

		if ( ! $dry ) {
			if ( ! sss_migration_record( 'templates', 'post_meta', $id, '_wp_page_template', true, $row->meta_value ) ) {
				return new WP_Error( 'backup', __( 'De back-up kon niet worden geschreven; deze stap is gestopt.', 'samen-slim-scouting-migration' ) );
			}
			update_post_meta( $id, '_wp_page_template', $new );
			sss_migration_mark_after( 'templates', 'post_meta', $id, '_wp_page_template' );
		}

		++$result['changed'];
		/* translators: 1: page title, 2: name of a page template. */
		$result['items'][] = sprintf( __( '%1$s: %2$s', 'samen-slim-scouting-migration' ), html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ), $names[ $new ] );
	}

	return $result;
}
