<?php
/**
 * Step 9: plugins of the old theme, removed with consent per plugin.
 * Deactivating can be restored (the plugins are activated again); deleting
 * is a second, separate action that cannot be restored. Nothing is ticked
 * beforehand. Design: docs/voorstel-fase-6.md, step 9.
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
 * Field groups of the old theme (acf-json); other field groups in the
 * database are the site's own.
 */
const SSS_MIGRATION_OLD_FIELD_GROUPS = array(
	'group_5cbac130587bd',
	'group_5cbac1a434fd5',
	'group_5f3101f9e7a52',
	'group_5f31027c50403',
	'group_5f3102bc6d6f4',
	'group_5f3a24e88df4f',
	'group_5f7c2c608f30c',
	'group_5f7c8494a2466',
	'group_5f7d54842f116',
	'group_5f7d72302cd09',
	'group_5f7ead5cd0338',
	'group_5f7f096d3a8e2',
);

/**
 * The plugins that step 9 offers, by folder, with the advice.
 *
 * @return array<string, array{advice: string, remove: bool}>
 */
function sss_migration_cleanup_plugins(): array {
	return array(
		'advanced-custom-fields-pro' => array(
			'advice' => __( 'Verwijderen: het thema gebruikt ACF niet.', 'samen-slim-scouting-migration' ),
			'remove' => true,
		),
		'advanced-custom-fields'     => array(
			'advice' => __( 'Verwijderen: het thema gebruikt ACF niet.', 'samen-slim-scouting-migration' ),
			'remove' => true,
		),
		'timber-library'             => array(
			'advice' => __( 'Verwijderen: het thema gebruikt Timber niet.', 'samen-slim-scouting-migration' ),
			'remove' => true,
		),
		'plugin-update-checker'      => array(
			'advice' => __( 'Verwijderen: het oude thema gebruikte deze plugin voor zijn updates.', 'samen-slim-scouting-migration' ),
			'remove' => true,
		),
		'scouting-kalender-widget'   => array(
			'advice' => __( 'Verwijderen na stap 5 en 7: de widget Maandkalender van het thema vervangt deze plugin.', 'samen-slim-scouting-migration' ),
			'remove' => true,
		),
		'wordpress-seo'              => array(
			'advice' => __( 'Behouden: het thema heeft Yoast SEO niet meer nodig voor het kruimelpad, maar Yoast beheert de SEO-titels, beschrijvingen en de sitemap. Wil je hem toch weg, gebruik dan Plugins.', 'samen-slim-scouting-migration' ),
			'remove' => false,
		),
	);
}

/**
 * Number of own ACF field groups (not those of the old theme).
 */
function sss_migration_own_field_groups(): int {
	global $wpdb;

	$in = implode( ', ', array_fill( 0, count( SSS_MIGRATION_OLD_FIELD_GROUPS ), '%s' ) );

	// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber,WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- read-only count; $in holds only placeholders, filled from the array.
	$count = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'acf-field-group' AND post_status NOT IN ('trash', 'auto-draft') AND post_name NOT IN ({$in})",
			SSS_MIGRATION_OLD_FIELD_GROUPS
		)
	);
	// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber,WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare

	return (int) $count;
}

/**
 * Whether a widget of the calendar widget plugin is still in a widget area.
 */
function sss_migration_calendar_widget_in_use(): bool {
	foreach ( (array) get_option( 'sidebars_widgets', array() ) as $area => $widgets ) {
		if ( 'wp_inactive_widgets' === $area || ! is_array( $widgets ) ) {
			continue;
		}
		foreach ( $widgets as $widget ) {
			if ( is_string( $widget ) && str_starts_with( $widget, 'scoutingnl_calendar_widget-' ) ) {
				return true;
			}
		}
	}

	return false;
}

/**
 * The installed plugins that step 9 offers, with their state and the
 * reasons that block removing them.
 *
 * @return array<string, array{file: string, name: string, active: bool, advice: string, remove: bool, blocked: string[]}>
 */
function sss_migration_plugin_rows(): array {
	if ( ! function_exists( 'get_plugins' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	$known = sss_migration_cleanup_plugins();
	$rows  = array();

	foreach ( get_plugins() as $file => $data ) {
		$folder = dirname( $file );
		if ( ! isset( $known[ $folder ] ) ) {
			continue;
		}

		$blocked = array();
		if ( is_multisite() && is_plugin_active_for_network( $file ) ) {
			$blocked[] = __( 'De plugin is netwerkbreed actief; beheer hem in het netwerkbeheer.', 'samen-slim-scouting-migration' );
		}
		if ( class_exists( 'WP_Plugin_Dependencies' ) && method_exists( 'WP_Plugin_Dependencies', 'has_active_dependents' ) && WP_Plugin_Dependencies::has_active_dependents( $file ) ) {
			$blocked[] = __( 'Een andere actieve plugin heeft deze plugin nodig.', 'samen-slim-scouting-migration' );
		}
		if ( in_array( $folder, array( 'advanced-custom-fields-pro', 'advanced-custom-fields' ), true ) ) {
			$blocks = count( sss_migration_block_posts( 0, 2000 ) );
			if ( $blocks ) {
				/* translators: %d: number of pages. */
				$blocked[] = sprintf( _n( 'Er staat nog %d pagina met blokken van het oude thema in de inhoud (stap 6).', 'Er staan nog %d pagina’s met blokken van het oude thema in de inhoud (stap 6).', $blocks, 'samen-slim-scouting-migration' ), $blocks );
			}
			$groups = sss_migration_own_field_groups();
			if ( $groups ) {
				/* translators: %d: number of field groups. */
				$blocked[] = sprintf( _n( 'De site heeft %d eigen ACF-veldgroep; die werkt zonder ACF niet meer.', 'De site heeft %d eigen ACF-veldgroepen; die werken zonder ACF niet meer.', $groups, 'samen-slim-scouting-migration' ), $groups );
			}
		}
		if ( 'scouting-kalender-widget' === $folder && sss_migration_calendar_widget_in_use() ) {
			$blocked[] = __( 'De widget van deze plugin staat nog in een widgetgebied (stap 7).', 'samen-slim-scouting-migration' );
		}

		$rows[ $file ] = array(
			'file'    => $file,
			'name'    => (string) $data['Name'],
			'active'  => is_plugin_active( $file ),
			'advice'  => $known[ $folder ]['advice'],
			'remove'  => $known[ $folder ]['remove'],
			'blocked' => $blocked,
		);
	}

	return $rows;
}

/**
 * Steps 1 to 7 that are not done.
 *
 * @return string[] Step titles.
 */
function sss_migration_open_steps(): array {
	$state = sss_migration_state()['steps'];
	$open  = array();

	foreach ( sss_migration_steps() as $id => $step ) {
		if ( $step['number'] <= 7 && 'done' !== ( $state[ $id ]['status'] ?? '' ) ) {
			/* translators: 1: step number, 2: step title. */
			$open[] = sprintf( __( 'Stap %1$d: %2$s', 'samen-slim-scouting-migration' ), $step['number'], $step['title'] );
		}
	}

	return $open;
}

/**
 * The plugin files from the request that step 9 may handle.
 *
 * @param array $rows Result of sss_migration_plugin_rows().
 * @return string[]
 */
function sss_migration_requested_plugins( array $rows ): array {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in sss_migration_post_guard().
	$files = isset( $_POST['plugins'] ) && is_array( $_POST['plugins'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['plugins'] ) ) : array();

	return array_values( array_filter( $files, static fn( $file ) => isset( $rows[ $file ] ) && $rows[ $file ]['remove'] && ! $rows[ $file ]['blocked'] ) );
}

/**
 * Adds lines to the report of step 9 and saves it. The report of a done
 * step grows, so that it lists every plugin; after a restore it starts
 * again. The count is the number of lines.
 *
 * @param string[] $items Lines to add.
 */
function sss_migration_plugins_report( array $items ): void {
	$step   = sss_migration_state()['steps']['plugins'] ?? array();
	$result = 'done' === ( $step['status'] ?? '' ) ? sss_migration_clean_result( $step['result'] ?? array() ) : sss_migration_result();

	$result['items']   = array_merge( $result['items'], $items );
	$result['changed'] = count( $result['items'] );
	sss_migration_set_step_state( 'plugins', 'done', $result );
}

/**
 * Form post: deactivate the ticked plugins.
 */
function sss_migration_handle_plugins_deactivate(): void {
	sss_migration_post_guard( 'sss_migration_plugins' );
	if ( ! current_user_can( 'activate_plugins' ) ) {
		wp_die( esc_html__( 'Je hebt geen toestemming voor deze actie.', 'samen-slim-scouting-migration' ), 403 );
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in sss_migration_post_guard().
	if ( sss_migration_open_steps() && empty( $_POST['skip_open'] ) ) {
		sss_migration_back( 'plugins-open' );
	}

	$rows  = sss_migration_plugin_rows();
	$files = array_values( array_filter( sss_migration_requested_plugins( $rows ), static fn( $file ) => $rows[ $file ]['active'] ) );
	if ( ! $files ) {
		sss_migration_back( 'plugins-none' );
	}

	sss_migration_maybe_install_table();
	foreach ( $files as $file ) {
		if ( ! sss_migration_record( 'plugins', 'plugin', 0, $file, true, 'active' ) ) {
			sss_migration_back( 'plugins-backup' );
		}
	}
	deactivate_plugins( $files );

	$items = array();
	foreach ( $files as $file ) {
		/* translators: %s: plugin name. */
		$items[] = sprintf( __( '%s: gedeactiveerd', 'samen-slim-scouting-migration' ), $rows[ $file ]['name'] );
	}
	sss_migration_plugins_report( $items );
	sss_migration_back( 'plugins-deactivated' );
}
add_action( 'admin_post_sss_migration_plugins_deactivate', 'sss_migration_handle_plugins_deactivate' );

/**
 * Form post: delete the ticked plugins that are not active.
 */
function sss_migration_handle_plugins_delete(): void {
	sss_migration_post_guard( 'sss_migration_plugins' );
	if ( ! current_user_can( 'delete_plugins' ) ) {
		wp_die( esc_html__( 'Je hebt geen toestemming voor deze actie.', 'samen-slim-scouting-migration' ), 403 );
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in sss_migration_post_guard().
	if ( sss_migration_open_steps() && empty( $_POST['skip_open'] ) ) {
		sss_migration_back( 'plugins-open' );
	}

	$rows  = sss_migration_plugin_rows();
	$files = array_values( array_filter( sss_migration_requested_plugins( $rows ), static fn( $file ) => ! $rows[ $file ]['active'] ) );
	if ( ! $files ) {
		sss_migration_back( 'plugins-none' );
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	if ( 'direct' !== get_filesystem_method() ) {
		sss_migration_back( 'plugins-fs' );
	}

	$deleted = delete_plugins( $files );
	if ( true !== $deleted ) {
		sss_migration_back( 'plugins-delete-failed' );
	}

	// A deleted plugin cannot be activated again: its backup rows go.
	foreach ( $files as $file ) {
		sss_migration_forget( 'plugins', 'plugin', $file );
	}

	$items = array();
	foreach ( $files as $file ) {
		/* translators: %s: plugin name. */
		$items[] = sprintf( __( '%s: verwijderd', 'samen-slim-scouting-migration' ), $rows[ $file ]['name'] );
	}
	sss_migration_plugins_report( $items );
	sss_migration_back( 'plugins-deleted' );
}
add_action( 'admin_post_sss_migration_plugins_delete', 'sss_migration_handle_plugins_delete' );

/**
 * Activates a plugin again (restore of step 9), when it is still installed.
 *
 * @param string $file Plugin file.
 */
function sss_migration_plugin_restore( string $file ): void {
	if ( ! function_exists( 'activate_plugin' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	if ( isset( get_plugins()[ $file ] ) && ! is_plugin_active( $file ) ) {
		activate_plugin( $file );
	}
}
