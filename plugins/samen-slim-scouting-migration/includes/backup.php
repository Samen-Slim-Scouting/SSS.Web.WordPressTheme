<?php
/**
 * Backup of everything a step changes, in an own table, and the restore.
 *
 * Before a step changes a value, it records the old value (or that there was
 * none). A row is written once per value: running a step again keeps the
 * value from before the first run. Restore writes the recorded values back
 * exactly and removes what a step created.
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
 * Version of the table layout.
 */
const SSS_MIGRATION_DB_VERSION = '1';

/**
 * Kinds of backup rows.
 */
const SSS_MIGRATION_TYPES = array( 'option', 'post_meta', 'post_field', 'post_created', 'gf_form', 'plugin' );

/**
 * Name of the backup table.
 */
function sss_migration_table(): string {
	global $wpdb;

	return $wpdb->prefix . 'sss_migration_backup';
}

/**
 * Creates or updates the backup table.
 */
function sss_migration_install_table(): void {
	global $wpdb;

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$table   = sss_migration_table();
	$charset = $wpdb->get_charset_collate();

	dbDelta(
		"CREATE TABLE {$table} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			step varchar(20) NOT NULL,
			object_type varchar(20) NOT NULL,
			object_id bigint(20) unsigned NOT NULL DEFAULT 0,
			item_key varchar(191) NOT NULL DEFAULT '',
			existed tinyint(1) NOT NULL DEFAULT 1,
			old_value longtext NULL,
			created_gmt datetime NOT NULL,
			modified_after datetime NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY item (step,object_type,object_id,item_key)
		) {$charset};"
	);

	update_option( 'sss_migration_db_version', SSS_MIGRATION_DB_VERSION, false );
}

/**
 * Makes sure the table exists (also after an update of the plugin).
 */
function sss_migration_maybe_install_table(): void {
	if ( get_option( 'sss_migration_db_version' ) !== SSS_MIGRATION_DB_VERSION ) {
		sss_migration_install_table();
	}
}

/**
 * Records the old value of something a step is about to change. Does
 * nothing when the value was recorded before for this step.
 *
 * @param string $step    Step ID.
 * @param string $type    One of SSS_MIGRATION_TYPES.
 * @param int    $id      Post ID, or 0 for options.
 * @param string $key     Option name, meta key or post field.
 * @param bool   $existed Whether the value existed.
 * @param mixed  $value   Old value.
 * @return bool False when the backup could not be written: the step must then not change anything.
 */
function sss_migration_record( string $step, string $type, int $id, string $key, bool $existed, $value ): bool {
	global $wpdb;

	$json = wp_json_encode( $existed ? $value : null );
	if ( false === $json ) {
		return false;
	}

	$table = sss_migration_table();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- own table, written once per value.
	$wpdb->query(
		$wpdb->prepare(
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is fixed.
			"INSERT IGNORE INTO {$table} (step, object_type, object_id, item_key, existed, old_value, created_gmt) VALUES (%s, %s, %d, %s, %d, %s, %s)",
			$step,
			$type,
			$id,
			$key,
			$existed ? 1 : 0,
			$json,
			gmdate( 'Y-m-d H:i:s' )
		)
	);

	return null !== sss_migration_backup_row( $step, $type, $id, $key );
}

/**
 * One backup row.
 *
 * @param string $step Step ID.
 * @param string $type Kind.
 * @param int    $id   Object ID.
 * @param string $key  Key.
 * @return array<string, mixed>|null
 */
function sss_migration_backup_row( string $step, string $type, int $id, string $key ): ?array {
	global $wpdb;

	$table = sss_migration_table();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- own table.
	$row = $wpdb->get_row(
		$wpdb->prepare(
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is fixed.
			"SELECT * FROM {$table} WHERE step = %s AND object_type = %s AND object_id = %d AND item_key = %s",
			$step,
			$type,
			$id,
			$key
		),
		ARRAY_A
	);

	return is_array( $row ) ? $row : null;
}

/**
 * Notes the modification time of a post after a step changed it, so a
 * restore can tell whether the post was edited later.
 *
 * @param string $step Step ID.
 * @param string $type Kind.
 * @param int    $id   Post ID.
 * @param string $key  Key.
 */
function sss_migration_mark_after( string $step, string $type, int $id, string $key ): void {
	global $wpdb;

	clean_post_cache( $id );
	$modified = (string) get_post_field( 'post_modified_gmt', $id, 'raw' );

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- own table.
	$wpdb->update(
		sss_migration_table(),
		array( 'modified_after' => $modified ),
		array(
			'step'        => $step,
			'object_type' => $type,
			'object_id'   => $id,
			'item_key'    => $key,
		),
		array( '%s' ),
		array( '%s', '%s', '%d', '%s' )
	);
}

/**
 * Backup rows of one step, newest first.
 *
 * @param string $step Step ID.
 * @return array<int, array<string, mixed>>
 */
function sss_migration_backup_rows( string $step ): array {
	global $wpdb;

	$table = sss_migration_table();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- own table.
	$rows = $wpdb->get_results(
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is fixed.
		$wpdb->prepare( "SELECT * FROM {$table} WHERE step = %s ORDER BY id DESC", $step ),
		ARRAY_A
	);

	return is_array( $rows ) ? $rows : array();
}

/**
 * Number of rows and size of the backup, per step.
 *
 * @return array{rows: int, bytes: int, steps: array<string, int>}
 */
function sss_migration_backup_summary(): array {
	global $wpdb;

	$table = sss_migration_table();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- own table, fixed name, no input.
	$rows = $wpdb->get_results( "SELECT step, COUNT(*) AS rows_count, SUM(LENGTH(old_value)) AS bytes FROM {$table} GROUP BY step", ARRAY_A );

	$summary = array(
		'rows'  => 0,
		'bytes' => 0,
		'steps' => array(),
	);
	foreach ( is_array( $rows ) ? $rows : array() as $row ) {
		$summary['steps'][ $row['step'] ] = (int) $row['rows_count'];
		$summary['rows']                 += (int) $row['rows_count'];
		$summary['bytes']                += (int) $row['bytes'];
	}

	return $summary;
}

/**
 * Whether a post in a backup row was changed after the step ran.
 *
 * @param array<string, mixed> $row Backup row.
 */
function sss_migration_row_conflicts( array $row ): bool {
	if ( ! in_array( $row['object_type'], array( 'post_meta', 'post_field' ), true ) || empty( $row['modified_after'] ) ) {
		return false;
	}

	$current = (string) get_post_field( 'post_modified_gmt', (int) $row['object_id'], 'raw' );

	return '' !== $current && $current !== $row['modified_after'];
}

/**
 * Posts that were edited after a step changed them.
 *
 * @param string[] $steps Step IDs.
 * @return array<int, array{id: int, title: string, link: string}>
 */
function sss_migration_restore_conflicts( array $steps ): array {
	$posts = array();
	foreach ( $steps as $step ) {
		foreach ( sss_migration_backup_rows( $step ) as $row ) {
			$id = (int) $row['object_id'];
			if ( ! isset( $posts[ $id ] ) && sss_migration_row_conflicts( $row ) ) {
				$posts[ $id ] = array(
					'id'    => $id,
					'title' => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
					'link'  => (string) get_edit_post_link( $id, 'raw' ),
				);
			}
		}
	}

	return array_values( $posts );
}

/**
 * Writes the recorded values of one step back and removes its rows.
 *
 * @param string     $step      Step ID.
 * @param array<int> $overwrite Post IDs that may be restored although they were edited later.
 * @return array{restored: int, skipped: array<int, int>}
 */
function sss_migration_restore_step( string $step, array $overwrite ): array {
	global $wpdb;

	$restored = 0;
	$skipped  = array();

	foreach ( sss_migration_backup_rows( $step ) as $row ) {
		$id    = (int) $row['object_id'];
		$key   = (string) $row['item_key'];
		$value = json_decode( (string) $row['old_value'], true );

		if ( sss_migration_row_conflicts( $row ) && ! in_array( $id, $overwrite, true ) ) {
			$skipped[ $id ] = $id;
			continue;
		}

		switch ( $row['object_type'] ) {
			case 'option':
				if ( $row['existed'] ) {
					update_option( $key, $value );
				} else {
					delete_option( $key );
				}
				break;

			case 'post_meta':
				if ( $row['existed'] ) {
					update_post_meta( $id, $key, wp_slash( $value ) );
				} else {
					delete_post_meta( $id, $key );
				}
				break;

			case 'post_field':
				if ( in_array( $key, array( 'post_content', 'post_type' ), true ) && is_string( $value ) ) {
					// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- exact restore without content filters.
					$wpdb->update( $wpdb->posts, array( $key => $value ), array( 'ID' => $id ), array( '%s' ), array( '%d' ) );
					clean_post_cache( $id );
				}
				break;

			case 'post_created':
				wp_delete_post( $id, true );
				break;

			case 'gf_form':
				sss_migration_gf_restore( $id, $value );
				break;

			case 'plugin':
				sss_migration_plugin_restore( $key );
				break;
		}

		++$restored;
	}

	// Rows of skipped posts stay, so they can still be restored later.
	$table = sss_migration_table();
	if ( $skipped ) {
		$ids = implode( ',', array_map( 'intval', $skipped ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- own table; the IDs are integers.
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$table} WHERE step = %s AND object_id NOT IN ({$ids})", $step ) );
	} else {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- own table, fixed name.
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$table} WHERE step = %s", $step ) );
	}

	return array(
		'restored' => $restored,
		'skipped'  => array_values( $skipped ),
	);
}

/**
 * Removes the backup rows of one value, for a change that cannot be
 * restored any more.
 *
 * @param string $step Step ID.
 * @param string $type Kind.
 * @param string $key  Key.
 */
function sss_migration_forget( string $step, string $type, string $key ): void {
	global $wpdb;

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- own table.
	$wpdb->delete(
		sss_migration_table(),
		array(
			'step'        => $step,
			'object_type' => $type,
			'item_key'    => $key,
		),
		array( '%s', '%s', '%s' )
	);
}

/**
 * Removes the whole backup.
 */
function sss_migration_delete_backup(): void {
	global $wpdb;

	$table = sss_migration_table();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.DirectDatabaseQuery.SchemaChange -- own table, fixed name.
	$wpdb->query( "TRUNCATE TABLE {$table}" );
}

/**
 * The backup as an array for the download.
 *
 * @return array<string, mixed>
 */
function sss_migration_backup_export(): array {
	global $wpdb;

	$table = sss_migration_table();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- own table, fixed name.
	$rows = $wpdb->get_results( "SELECT step, object_type, object_id, item_key, existed, old_value, created_gmt, modified_after FROM {$table} ORDER BY id", ARRAY_A );

	return array(
		'format'  => 'sss-migration-backup',
		'version' => 1,
		'plugin'  => SSS_MIGRATION_VERSION,
		'site'    => home_url(),
		'created' => gmdate( 'c' ),
		'state'   => sss_migration_state(),
		'rows'    => is_array( $rows ) ? $rows : array(),
	);
}

/**
 * Replaces the backup with the contents of a downloaded backup file.
 *
 * @param string $json Contents of the file.
 * @return true|WP_Error
 */
function sss_migration_backup_import( string $json ) {
	// Files downloaded with version 1.0.0 may start with a PHP notice; the
	// export always starts with the format key.
	if ( preg_match( '/\{\s*"format"/', $json, $match, PREG_OFFSET_CAPTURE ) ) {
		$json = substr( $json, $match[0][1] );
	}
	$data = json_decode( $json, true );

	if ( ! is_array( $data ) || 'sss-migration-backup' !== ( $data['format'] ?? '' ) || 1 !== ( $data['version'] ?? 0 ) || ! is_array( $data['rows'] ?? null ) ) {
		return new WP_Error( 'format', __( 'Dit is geen back-upbestand van deze plugin.', 'samen-slim-scouting-migration' ) );
	}
	if ( untrailingslashit( (string) ( $data['site'] ?? '' ) ) !== untrailingslashit( home_url() ) ) {
		return new WP_Error( 'site', __( 'Dit back-upbestand hoort bij een andere site.', 'samen-slim-scouting-migration' ) );
	}

	$steps = array_keys( sss_migration_steps() );
	$clean = array();
	foreach ( $data['rows'] as $row ) {
		if ( ! is_array( $row ) || ! in_array( $row['step'] ?? '', $steps, true ) || ! in_array( $row['object_type'] ?? '', SSS_MIGRATION_TYPES, true ) || ! is_string( $row['item_key'] ?? null ) || ! is_string( $row['old_value'] ?? null ) ) {
			return new WP_Error( 'row', __( 'Het back-upbestand is beschadigd.', 'samen-slim-scouting-migration' ) );
		}
		$clean[] = $row;
	}

	global $wpdb;
	sss_migration_maybe_install_table();
	sss_migration_delete_backup();

	$date = static fn( $value ) => is_string( $value ) && preg_match( '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $value ) ? $value : null;
	foreach ( $clean as $row ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- own table.
		$wpdb->insert(
			sss_migration_table(),
			array(
				'step'           => $row['step'],
				'object_type'    => $row['object_type'],
				'object_id'      => absint( $row['object_id'] ?? 0 ),
				'item_key'       => substr( $row['item_key'], 0, 191 ),
				'existed'        => empty( $row['existed'] ) ? 0 : 1,
				'old_value'      => $row['old_value'],
				'created_gmt'    => $date( $row['created_gmt'] ?? null ) ?? gmdate( 'Y-m-d H:i:s' ),
				'modified_after' => $date( $row['modified_after'] ?? null ),
			),
			array( '%s', '%s', '%d', '%s', '%d', '%s', '%s', '%s' )
		);
	}

	if ( is_array( $data['state'] ?? null ) ) {
		sss_migration_save_state( sss_migration_clean_state( $data['state'] ) );
	}

	return true;
}
