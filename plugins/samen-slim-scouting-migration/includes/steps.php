<?php
/**
 * The steps of the migration, their state, and the check before the first
 * step (step 0). Design: docs/voorstel-fase-6.md, section 3.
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
 * The steps in order. "callback" is empty for steps of a later version.
 *
 * A step with "batch" runs in parts: its callback gets the last post ID of
 * the previous part and returns "next".
 *
 * @return array<string, array{number: int, title: string, description: string, callback: string, batch?: bool}>
 */
function sss_migration_steps(): array {
	return array(
		'settings'  => array(
			'number'      => 1,
			'title'       => __( 'Site-instellingen', 'samen-slim-scouting-migration' ),
			'description' => __( 'Logo, banner, social media, copyright, menu, notificatie, iconen en themakleuren uit "Site Settings" van het oude thema.', 'samen-slim-scouting-migration' ),
			'callback'    => 'sss_migration_step_settings',
		),
		'menus'     => array(
			'number'      => 2,
			'title'       => __( 'Menu’s, achtergrond en Extra CSS', 'samen-slim-scouting-migration' ),
			'description' => __( 'De menu’s op hun plek (hoofdmenu en footermenu), de aangepaste achtergrond en de Extra CSS van het oude thema.', 'samen-slim-scouting-migration' ),
			'callback'    => 'sss_migration_step_menus',
		),
		'templates' => array(
			'number'      => 3,
			'title'       => __( 'Paginatemplates', 'samen-slim-scouting-migration' ),
			'description' => __( 'Pagina’s met de templates Homepagina, Pagina met sidebar en Pagina met zoekformulier krijgen dezelfde template van het nieuwe thema.', 'samen-slim-scouting-migration' ),
			'callback'    => 'sss_migration_step_templates',
		),
		'banners'   => array(
			'number'      => 4,
			'title'       => __( 'Banner en slider per pagina', 'samen-slim-scouting-migration' ),
			'description' => __( 'De banner van pagina’s en berichten, en de slider of video van de homepagina.', 'samen-slim-scouting-migration' ),
			'callback'    => 'sss_migration_step_banners',
		),
		'events'    => array(
			'number'      => 5,
			'title'       => __( 'Kalenderitems', 'samen-slim-scouting-migration' ),
			'description' => __( 'De kalenderitems van het oude thema worden kalenderitems van dit thema, met hun datum. De adressen blijven gelijk.', 'samen-slim-scouting-migration' ),
			'callback'    => 'sss_migration_step_events',
		),
		'blocks'    => array(
			'number'      => 6,
			'title'       => __( 'Blokken in de inhoud', 'samen-slim-scouting-migration' ),
			'description' => __( 'De blokken van het oude thema (Featured items, Nieuws, Callout, Twee kolommen en Google Map) worden de blokken van dit thema, in pagina’s, berichten, kalenderitems en herbruikbare blokken. Het lege blok Activiteitenkalender wordt verwijderd.', 'samen-slim-scouting-migration' ),
			'callback'    => 'sss_migration_step_blocks',
			'batch'       => true,
		),
		'widgets'   => array(
			'number'      => 7,
			'title'       => __( 'Widgets', 'samen-slim-scouting-migration' ),
			'description' => __( 'De widgets ACF Pagina’s en berichten en ACF Gallery van het oude thema worden de widgets Links en Galerij van dit thema; de widget van de kalenderwidget-plugin wordt de widget Maandkalender en verdwijnt bij die plugin. Elke widget komt op dezelfde plek.', 'samen-slim-scouting-migration' ),
			'callback'    => 'sss_migration_step_widgets',
		),
		'other'     => array(
			'number'      => 8,
			'title'       => __( 'Overige onderdelen', 'samen-slim-scouting-migration' ),
			'description' => __( 'In formulieren van Gravity Forms worden de klassen scoutingnl-gf-* de klassen sss-gf-*. Pagina’s met klassen van het oude thema in de tekst worden alleen gemeld; die vervangt de wizard niet.', 'samen-slim-scouting-migration' ),
			'callback'    => 'sss_migration_step_other',
		),
		'plugins'   => array(
			'number'      => 9,
			'title'       => __( 'Plugins opruimen', 'samen-slim-scouting-migration' ),
			'description' => __( 'Plugins die alleen het oude thema nodig had. Vink aan wat weg mag; niets is vooraf aangevinkt. Eerst deactiveren: dat kan de wizard terugzetten. Definitief verwijderen is een aparte stap die niet terug te zetten is.', 'samen-slim-scouting-migration' ),
			'callback'    => '',
		),
	);
}

/**
 * State of the migration: per step whether it ran, when, and its result.
 *
 * @return array{steps: array<string, array{status: string, time: string, result: array}>}
 */
function sss_migration_state(): array {
	$state = get_option( 'sss_migration_state', array() );

	return sss_migration_clean_state( is_array( $state ) ? $state : array() );
}

/**
 * Validates a state array (also one from a backup file).
 *
 * @param array<string, mixed> $state Raw state.
 * @return array{steps: array<string, array{status: string, time: string, result: array}>}
 */
function sss_migration_clean_state( array $state ): array {
	$clean = array( 'steps' => array() );
	$steps = isset( $state['steps'] ) && is_array( $state['steps'] ) ? $state['steps'] : array();

	foreach ( array_keys( sss_migration_steps() ) as $id ) {
		$step = isset( $steps[ $id ] ) && is_array( $steps[ $id ] ) ? $steps[ $id ] : null;
		if ( ! $step || ! in_array( $step['status'] ?? '', array( 'done', 'restored' ), true ) ) {
			continue;
		}
		$clean['steps'][ $id ] = array(
			'status' => $step['status'],
			'time'   => is_string( $step['time'] ?? null ) ? sanitize_text_field( $step['time'] ) : '',
			'result' => sss_migration_clean_result( $step['result'] ?? array() ),
		);
	}

	return $clean;
}

/**
 * Validates the result of a step run.
 *
 * @param mixed $result Raw result.
 * @return array{changed: int, skipped: int, items: string[], warnings: string[]}
 */
function sss_migration_clean_result( $result ): array {
	$result = is_array( $result ) ? $result : array();
	$texts  = static fn( $values ) => array_values( array_map( 'sanitize_text_field', array_filter( is_array( $values ) ? $values : array(), 'is_string' ) ) );

	return array(
		'changed'  => absint( $result['changed'] ?? 0 ),
		'skipped'  => absint( $result['skipped'] ?? 0 ),
		'items'    => array_slice( $texts( $result['items'] ?? array() ), 0, 200 ),
		'warnings' => array_slice( $texts( $result['warnings'] ?? array() ), 0, 200 ),
	);
}

/**
 * Saves the state.
 *
 * @param array<string, mixed> $state State.
 */
function sss_migration_save_state( array $state ): void {
	update_option( 'sss_migration_state', sss_migration_clean_state( $state ), false );
}

/**
 * Marks a step as done or restored, with its result.
 *
 * @param string               $id     Step ID.
 * @param string               $status done or restored.
 * @param array<string, mixed> $result Result of the run.
 */
function sss_migration_set_step_state( string $id, string $status, array $result ): void {
	$state                 = sss_migration_state();
	$state['steps'][ $id ] = array(
		'status' => $status,
		'time'   => wp_date( 'j F Y H:i' ),
		'result' => $result,
	);
	sss_migration_save_state( $state );
}

/**
 * An empty step result.
 *
 * @return array{changed: int, skipped: int, items: string[], warnings: string[]}
 */
function sss_migration_result(): array {
	return array(
		'changed'  => 0,
		'skipped'  => 0,
		'items'    => array(),
		'warnings' => array(),
	);
}

/**
 * Runs or previews a step.
 *
 * @param string $id        Step ID.
 * @param bool   $dry       Preview only: change nothing.
 * @param bool   $overwrite Overwrite values that were already set in the new theme.
 * @param int    $after     For a step in parts: last post ID of the previous part; 0 to start.
 * @return array<string, mixed>|WP_Error With "next" (0 when done) for a step in parts.
 */
function sss_migration_run_step( string $id, bool $dry, bool $overwrite, int $after = 0 ) {
	$steps = sss_migration_steps();
	if ( empty( $steps[ $id ]['callback'] ) || ! function_exists( $steps[ $id ]['callback'] ) ) {
		return new WP_Error( 'step', __( 'Deze stap bestaat niet of volgt in een volgende versie.', 'samen-slim-scouting-migration' ) );
	}
	if ( ! sss_migration_theme_ready() ) {
		return new WP_Error( 'theme', __( 'Activeer eerst het thema Samen Slim Scouting.', 'samen-slim-scouting-migration' ) );
	}
	if ( ! $dry ) {
		sss_migration_maybe_install_table();
	}

	$batch  = ! empty( $steps[ $id ]['batch'] );
	$result = $batch
		? call_user_func( $steps[ $id ]['callback'], $dry, $overwrite, $after )
		: call_user_func( $steps[ $id ]['callback'], $dry, $overwrite );
	if ( is_wp_error( $result ) ) {
		return $result;
	}

	if ( $batch ) {
		$result['next'] = absint( $result['next'] ?? 0 );
		if ( ! $dry ) {
			sss_migration_collect_part( $id, $after, $result );
		}
		return $result;
	}

	if ( ! $dry ) {
		sss_migration_set_step_state( $id, 'done', $result );
	}

	return $result;
}

/**
 * Adds up the results of the parts of a step; the state is saved after the
 * last part.
 *
 * @param string               $id     Step ID.
 * @param int                  $after  Last post ID of the previous part; 0 for the first part.
 * @param array<string, mixed> $result Result of this part, with "next".
 */
function sss_migration_collect_part( string $id, int $after, array $result ): void {
	$total = $after ? get_option( 'sss_migration_partial' ) : array();
	$total = sss_migration_clean_result( is_array( $total ) && ( $total['step'] ?? '' ) === $id ? $total : array() );

	$total['changed'] += absint( $result['changed'] ?? 0 );
	$total['skipped'] += absint( $result['skipped'] ?? 0 );
	$total['items']    = array_merge( $total['items'], (array) ( $result['items'] ?? array() ) );
	$total['warnings'] = array_merge( $total['warnings'], (array) ( $result['warnings'] ?? array() ) );

	if ( $result['next'] ) {
		update_option( 'sss_migration_partial', array( 'step' => $id ) + sss_migration_clean_result( $total ), false );
		return;
	}

	delete_option( 'sss_migration_partial' );
	sss_migration_set_step_state( $id, 'done', $total );
}

/**
 * Counts what the site has of the old theme (step 0). Read only.
 *
 * @return array<string, mixed>
 */
function sss_migration_scan(): array {
	global $wpdb;

	$old_theme  = sss_migration_old_theme();
	$like_acf   = '%' . $wpdb->esc_like( '<!-- wp:acf/' ) . '%';
	$templates  = array( 'home.php', 'page-sidebar.php', 'page-search.php' );
	$old_mods   = sss_migration_old_mods();
	$old_css    = '';
	$stylesheet = sss_migration_old_stylesheet();
	if ( '' !== $stylesheet ) {
		$post    = wp_get_custom_css_post( $stylesheet );
		$old_css = $post ? trim( (string) $post->post_content ) : '';
	}

	// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- read-only counts for the overview.
	$counts = array(
		'settings'  => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( 'options_' ) . '%' ) ),
		'banners'   => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(DISTINCT pm.post_id) FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = %s AND pm.meta_value = %s AND p.post_type IN ('post','page')", 'banner_banner_tonen', '1' ) ),
		'sliders'   => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(DISTINCT pm.post_id) FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = %s AND pm.meta_value = %s AND p.post_type = 'page'", 'slider_slider_tonen', '1' ) ),
		'events'    => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = %s", 'kalenderitems' ) ),
		'blocks'    => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_content LIKE %s AND post_type IN ('post','page','kalenderitems','sss_event','wp_block') AND post_status NOT IN ('trash','auto-draft')", $like_acf ) ),
		'templates' => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_wp_page_template' AND pm.meta_value IN (%s, %s, %s) AND p.post_type = 'page'", $templates[0], $templates[1], $templates[2] ) ),
	);
	// phpcs:enable

	$widgets = 0;
	foreach ( array( 'acf_posts_widget', 'acf_gallery_widget', 'scoutingnl_calendar_widget' ) as $base ) {
		$option   = get_option( 'widget_' . $base );
		$widgets += is_array( $option ) ? count( array_filter( array_keys( $option ), 'is_int' ) ) : 0;
	}

	$plugins = array();
	if ( ! function_exists( 'get_plugins' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	$known = array( 'advanced-custom-fields-pro', 'advanced-custom-fields', 'timber-library', 'plugin-update-checker', 'scouting-kalender-widget', 'wordpress-seo' );
	foreach ( get_plugins() as $file => $data ) {
		if ( in_array( dirname( $file ), $known, true ) ) {
			$plugins[] = $data['Name'] . ( is_plugin_active( $file ) ? '' : ' (' . __( 'niet actief', 'samen-slim-scouting-migration' ) . ')' );
		}
	}

	return array(
		'oldTheme'     => $old_theme ? $old_theme->get( 'Name' ) . ' ' . $old_theme->get( 'Version' ) : '',
		'oldFolder'    => $stylesheet,
		'newTheme'     => sss_migration_theme_ready(),
		'multisite'    => is_multisite(),
		'counts'       => $counts,
		'menus'        => isset( $old_mods['nav_menu_locations'] ) && is_array( $old_mods['nav_menu_locations'] ) ? count( array_filter( $old_mods['nav_menu_locations'] ) ) : 0,
		'css'          => '' !== $old_css,
		'widgets'      => $widgets,
		'plugins'      => $plugins,
		'hasOldData'   => sss_migration_has_old_data(),
		'backupExists' => sss_migration_backup_summary()['rows'] > 0,
	);
}
