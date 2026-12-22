<?php
/**
 * Step 5: calendar items. The post type kalenderitems of the old theme
 * becomes sss_event, and the ACF date (meta datum, Ymd) becomes
 * sss_event_date. Both themes use the slug kalenderitems, so the URLs stay.
 * Categories, tags, featured image and order belong to the post and stay.
 *
 * @package   Samen_Slim_Scouting_Migration
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SSS_MIGRATION_OLD_EVENT_TYPE = 'kalenderitems';
const SSS_MIGRATION_NEW_EVENT_TYPE = 'sss_event';

/**
 * Calendar items of the old theme, in every status.
 *
 * @return int[]
 */
function sss_migration_old_events(): array {
	global $wpdb;

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- one-off migration query.
	$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s ORDER BY ID LIMIT 2000", SSS_MIGRATION_OLD_EVENT_TYPE ) );

	return array_map( 'intval', is_array( $ids ) ? $ids : array() );
}

/**
 * A date as Ymd, or an empty string when it is not a valid date.
 *
 * @param mixed $value Stored value.
 */
function sss_migration_event_date( $value ): string {
	$value = is_scalar( $value ) ? trim( (string) $value ) : '';
	$date  = DateTimeImmutable::createFromFormat( '!Ymd', $value );

	return $date && $date->format( 'Ymd' ) === $value ? $value : '';
}

/**
 * Step 5.
 *
 * @param bool $dry       Preview only.
 * @param bool $overwrite Also replace a date set in the new theme.
 * @return array<string, mixed>|WP_Error
 */
function sss_migration_step_events( bool $dry, bool $overwrite ) {
	global $wpdb;

	$result = sss_migration_result();
	$failed = new WP_Error( 'backup', __( 'De back-up kon niet worden geschreven; deze stap is gestopt.', 'samen-slim-scouting-migration' ) );

	foreach ( sss_migration_old_events() as $id ) {
		$title = sss_migration_post_title( $id );
		$raw   = get_post_meta( $id, 'datum', true );
		$date  = sss_migration_event_date( $raw );
		$keep  = metadata_exists( 'post', $id, 'sss_event_date' ) && ! $overwrite;

		if ( '' === $date ) {
			$result['warnings'][] = '' === trim( (string) $raw )
				/* translators: %s: title of a calendar item. */
				? sprintf( __( '%s: geen datum; het item staat zonder datum in de kalender.', 'samen-slim-scouting-migration' ), $title )
				/* translators: 1: title of a calendar item, 2: stored date. */
				: sprintf( __( '%1$s: ongeldige datum "%2$s"; niet overgenomen.', 'samen-slim-scouting-migration' ), $title, is_scalar( $raw ) ? (string) $raw : '' );
		}

		if ( ! $dry ) {
			if ( ! sss_migration_record( 'events', 'post_field', $id, 'post_type', true, SSS_MIGRATION_OLD_EVENT_TYPE ) ) {
				return $failed;
			}
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- changes only the post type, without touching the modified date.
			$wpdb->update( $wpdb->posts, array( 'post_type' => SSS_MIGRATION_NEW_EVENT_TYPE ), array( 'ID' => $id ), array( '%s' ), array( '%d' ) );
			clean_post_cache( $id );
			sss_migration_mark_after( 'events', 'post_field', $id, 'post_type' );

			if ( '' !== $date && ! $keep ) {
				$existed = metadata_exists( 'post', $id, 'sss_event_date' );
				if ( ! sss_migration_record( 'events', 'post_meta', $id, 'sss_event_date', $existed, $existed ? get_post_meta( $id, 'sss_event_date', true ) : null ) ) {
					return $failed;
				}
				update_post_meta( $id, 'sss_event_date', $date );
				sss_migration_mark_after( 'events', 'post_meta', $id, 'sss_event_date' );
			}
		}

		++$result['changed'];
		if ( '' === $date ) {
			$result['items'][] = $title;
		} elseif ( $keep ) {
			/* translators: %s: title of a calendar item. */
			$result['items'][] = sprintf( __( '%s: datum al ingesteld in het nieuwe thema, niet overschreven', 'samen-slim-scouting-migration' ), $title );
		} else {
			/* translators: 1: title of a calendar item, 2: date. */
			$result['items'][] = sprintf( _x( '%1$s: %2$s', 'calendar item and its date', 'samen-slim-scouting-migration' ), $title, DateTimeImmutable::createFromFormat( '!Ymd', $date )->format( 'd-m-Y' ) );
		}
	}

	if ( $result['changed'] ) {
		if ( ! $dry ) {
			flush_rewrite_rules( false );
		}
		if ( sss_migration_plugin_active( 'scouting-kalender-widget' ) ) {
			$result['warnings'][] = __( 'De plugin Scouting groepen Events calendar Widget toont hierna geen activiteiten meer. Stap 7 zet zijn widget om naar de widget Maandkalender van het thema.', 'samen-slim-scouting-migration' );
		}
	}

	return $result;
}

/**
 * Whether a plugin in the given folder is active.
 *
 * @param string $folder Plugin folder.
 */
function sss_migration_plugin_active( string $folder ): bool {
	foreach ( (array) get_option( 'active_plugins', array() ) as $file ) {
		if ( is_string( $file ) && dirname( $file ) === $folder ) {
			return true;
		}
	}

	return false;
}
