<?php
/**
 * Step 8: other parts, only when the site has them. The scoutingnl-gf-*
 * classes in Gravity Forms fields become sss-gf-*; old class names in the
 * content are only reported, not replaced.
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
 * The classes of a Gravity Forms field with the new names.
 *
 * @param string $classes CSS classes of the field.
 */
function sss_migration_gf_classes( string $classes ): string {
	return (string) preg_replace( '/(?<![\w-])scoutingnl-gf-(name|email|address|city|country|html)(?![\w-])/', 'sss-gf-$1', $classes );
}

/**
 * Gravity Forms: the field classes of all forms.
 *
 * @param bool  $dry    Preview only.
 * @param array $result Result, filled in.
 * @return true|WP_Error
 */
function sss_migration_gf_forms( bool $dry, array &$result ) {
	if ( ! class_exists( 'GFAPI' ) ) {
		return true;
	}

	foreach ( GFAPI::get_forms( null ) as $form ) {
		$old = array();
		foreach ( (array) ( $form['fields'] ?? array() ) as $field ) {
			$classes = is_object( $field ) && isset( $field->cssClass ) ? (string) $field->cssClass : ''; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- property of Gravity Forms.
			$new     = sss_migration_gf_classes( $classes );
			if ( $new !== $classes ) {
				$old[ (string) $field->id ] = $classes;
				$field->cssClass            = $new; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- property of Gravity Forms.
			}
		}
		if ( ! $old ) {
			continue;
		}

		$title = isset( $form['title'] ) && is_scalar( $form['title'] ) ? sanitize_text_field( (string) $form['title'] ) : '';
		if ( ! $dry ) {
			if ( ! sss_migration_record( 'other', 'gf_form', (int) $form['id'], 'field_classes', true, $old ) ) {
				return new WP_Error( 'backup', __( 'De back-up kon niet worden geschreven; deze stap is gestopt.', 'samen-slim-scouting-migration' ) );
			}
			$saved = GFAPI::update_form( $form );
			if ( is_wp_error( $saved ) ) {
				/* translators: 1: form title, 2: error message. */
				$result['warnings'][] = sprintf( __( 'Formulier "%1$s": opslaan mislukt: %2$s', 'samen-slim-scouting-migration' ), $title, $saved->get_error_message() );
				continue;
			}
		}

		++$result['changed'];
		/* translators: 1: form title, 2: number of fields. */
		$result['items'][] = sprintf( _n( 'Formulier "%1$s": %2$d veld krijgt de klasse sss-gf-* in plaats van scoutingnl-gf-*.', 'Formulier "%1$s": %2$d velden krijgen de klasse sss-gf-* in plaats van scoutingnl-gf-*.', count( $old ), 'samen-slim-scouting-migration' ), $title, count( $old ) );
	}

	return true;
}

/**
 * Puts the old field classes of a form back (restore of step 8).
 *
 * @param int   $form_id Form ID.
 * @param mixed $old     Field ID => old classes.
 */
function sss_migration_gf_restore( int $form_id, $old ): void {
	if ( ! class_exists( 'GFAPI' ) || ! is_array( $old ) ) {
		return;
	}
	$form = GFAPI::get_form( $form_id );
	if ( ! is_array( $form ) ) {
		return;
	}
	foreach ( (array) ( $form['fields'] ?? array() ) as $field ) {
		if ( is_object( $field ) && isset( $old[ (string) $field->id ] ) && is_string( $old[ (string) $field->id ] ) ) {
			$field->cssClass = $old[ (string) $field->id ]; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- property of Gravity Forms.
		}
	}
	GFAPI::update_form( $form );
}

/**
 * Old class names in the class attributes of a content.
 *
 * @param string $content Post content.
 * @return string[] Old names, each with its new name.
 */
function sss_migration_old_classes_in_content( string $content ): array {
	$old   = sss_migration_old_classes();
	$found = array();

	if ( preg_match_all( '/\sclass\s*=\s*(["\'])(.*?)\1/is', $content, $matches ) ) {
		foreach ( $matches[2] as $classes ) {
			foreach ( preg_split( '/\s+/', trim( $classes ) ) as $class ) {
				if ( isset( $old[ $class ] ) ) {
					/* translators: 1: old class name, 2: new class name. */
					$found[ $class ] = sprintf( __( '%1$s (nu %2$s)', 'samen-slim-scouting-migration' ), $class, $old[ $class ] );
				} elseif ( str_starts_with( $class, 'scoutingnl-gf-' ) ) {
					/* translators: 1: old class name, 2: new class name. */
					$found[ $class ] = sprintf( __( '%1$s (nu %2$s)', 'samen-slim-scouting-migration' ), $class, sss_migration_gf_classes( $class ) );
				}
			}
		}
	}

	return array_values( $found );
}

/**
 * Pages, posts, calendar items and reusable blocks with old class names in
 * their content (at most 2000 are looked at).
 *
 * @param array $result Result, filled in with warnings.
 */
function sss_migration_report_old_classes( array &$result ): void {
	global $wpdb;

	$types = array( 'post', 'page', SSS_MIGRATION_OLD_EVENT_TYPE, SSS_MIGRATION_NEW_EVENT_TYPE, 'wp_block' );
	$in    = implode( ', ', array_fill( 0, count( $types ), '%s' ) );

	// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber -- one-off read-only query; $in holds only placeholders, filled from the array.
	$ids = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_content LIKE %s AND post_type IN ({$in}) AND post_status NOT IN ('trash', 'auto-draft') ORDER BY ID LIMIT 2000",
			array_merge( array( '%class=%' ), $types )
		)
	);
	// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber

	foreach ( is_array( $ids ) ? $ids : array() as $id ) {
		$id    = (int) $id;
		$found = sss_migration_old_classes_in_content( (string) get_post_field( 'post_content', $id, 'raw' ) );
		if ( $found ) {
			/* translators: 1: page title, 2: post ID, 3: list of old class names with their new names. */
			$result['warnings'][] = sprintf( __( '%1$s (ID %2$d) gebruikt klassen van het oude thema: %3$s. Die zijn niet vervangen; pas ze zo nodig aan in de editor.', 'samen-slim-scouting-migration' ), sss_migration_post_title( $id ), $id, implode( ', ', $found ) );
		}
	}
}

/**
 * Step 8.
 *
 * @param bool $dry       Preview only.
 * @param bool $overwrite Not used.
 * @return array<string, mixed>|WP_Error
 */
function sss_migration_step_other( bool $dry, bool $overwrite ) {
	unset( $overwrite );

	$result = sss_migration_result();
	$forms  = sss_migration_gf_forms( $dry, $result );
	if ( is_wp_error( $forms ) ) {
		return $forms;
	}
	sss_migration_report_old_classes( $result );

	return $result;
}
