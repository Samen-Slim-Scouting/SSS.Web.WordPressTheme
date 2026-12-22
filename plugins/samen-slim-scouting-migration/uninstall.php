<?php
/**
 * Removes the data of the plugin when it is deleted on the Plugins screen:
 * the backup table, the state and the hidden notices. The settings and
 * content of the theme stay as they are.
 *
 * @package   Samen_Slim_Scouting_Migration
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

$sss_migration_table = $wpdb->prefix . 'sss_migration_backup';
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.DirectDatabaseQuery.SchemaChange,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- own table, fixed name.
$wpdb->query( "DROP TABLE IF EXISTS {$sss_migration_table}" );

delete_option( 'sss_migration_state' );
delete_option( 'sss_migration_partial' );
delete_option( 'sss_migration_widgets' );
delete_option( 'sss_migration_db_version' );
delete_metadata( 'user', 0, 'sss_migration_notice_dismissed', '', true );
