<?php
/**
 * Step 7: the widgets of the old theme (ACF posts and gallery widgets) and
 * of the calendar widget plugin become the widgets of the new theme, at the
 * same place.
 *
 * WordPress drops widgets of an unknown type from the widget areas once the
 * widget screen is opened, so the place comes from the current widget areas
 * or else from the widget areas that WordPress kept in the theme mods of the
 * old theme. ACF kept the fields of a widget in options named
 * "widget_<widget ID>_<field>"; those settings stay in place, because WordPress
 * does not show a widget of an unknown type. A converted widget of the calendar
 * widget plugin is removed from the settings of that plugin: while the plugin
 * is active, WordPress would otherwise put it under Inactive widgets.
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
 * Option with the widgets that step 7 converted: old widget ID => new widget ID.
 */
const SSS_MIGRATION_WIDGET_MAP = 'sss_migration_widgets';

/**
 * Old widget types and the new type for each.
 *
 * @return array<string, array{new: string, label: string}>
 */
function sss_migration_widget_types(): array {
	return array(
		'acf_posts_widget'           => array(
			'new'   => 'sss_links',
			'label' => __( 'Links', 'samen-slim-scouting-migration' ),
		),
		'acf_gallery_widget'         => array(
			'new'   => 'sss_gallery',
			'label' => __( 'Galerij', 'samen-slim-scouting-migration' ),
		),
		'scoutingnl_calendar_widget' => array(
			'new'   => 'sss_month_calendar',
			'label' => __( 'Maandkalender', 'samen-slim-scouting-migration' ),
		),
	);
}

/**
 * IDs of an ACF list field (post objects or gallery images).
 *
 * @param mixed $value Stored value.
 * @return int[]
 */
function sss_migration_id_list( $value ): array {
	$value = maybe_unserialize( $value );
	if ( is_numeric( $value ) ) {
		$value = array( $value );
	}

	return is_array( $value ) ? array_values( array_unique( array_filter( array_map( 'absint', array_filter( $value, 'is_numeric' ) ) ) ) ) : array();
}

/**
 * Settings of a new widget made from an old one.
 *
 * @param string $base     Old widget type.
 * @param string $id       Old widget ID.
 * @param array  $instance Old widget settings.
 * @param array  $warnings Warnings for the report.
 * @return array<string, mixed>
 */
function sss_migration_new_widget( string $base, string $id, array $instance, array &$warnings ): array {
	$title = isset( $instance['title'] ) && is_scalar( $instance['title'] ) ? sanitize_text_field( (string) $instance['title'] ) : '';

	if ( 'scoutingnl_calendar_widget' === $base ) {
		// The plugin never showed its title (V3).
		return array( 'title' => '' );
	}

	$subtitle = get_option( 'widget_' . $id . '_subtitel', '' );
	$new      = array(
		'title'    => $title,
		'subtitle' => is_scalar( $subtitle ) ? sanitize_text_field( (string) $subtitle ) : '',
	);

	if ( 'acf_posts_widget' === $base ) {
		$items = array_values( array_filter( sss_migration_id_list( get_option( 'widget_' . $id . '_posts' ) ), static fn( $item ) => 'publish' === get_post_status( $item ) ) );
		if ( count( $items ) > 20 ) {
			/* translators: %s: widget title. */
			$warnings[] = sprintf( __( 'Widget "%s": alleen de eerste 20 links zijn overgenomen.', 'samen-slim-scouting-migration' ), $title );
		}
		$new['items'] = array_slice( $items, 0, 20 );
		return $new;
	}

	$images = sss_migration_id_list( get_option( 'widget_' . $id . '_gallery' ) );
	$found  = array_values( array_filter( $images, 'wp_attachment_is_image' ) );
	if ( count( $found ) < count( $images ) ) {
		/* translators: %s: widget title. */
		$warnings[] = sprintf( __( 'Widget "%s": een of meer afbeeldingen bestaan niet meer en zijn weggelaten.', 'samen-slim-scouting-migration' ), $title );
	}
	if ( count( $found ) > 40 ) {
		/* translators: %s: widget title. */
		$warnings[] = sprintf( __( 'Widget "%s": alleen de eerste 40 afbeeldingen zijn overgenomen.', 'samen-slim-scouting-migration' ), $title );
	}
	$new['images'] = array_slice( $found, 0, 40 );

	return $new;
}

/**
 * Where a widget is: widget area and position.
 *
 * @param array<string, mixed> $areas Widget areas (sidebars_widgets).
 * @param string               $id    Widget ID.
 * @return array{0: string, 1: int}|null
 */
function sss_migration_widget_place( array $areas, string $id ): ?array {
	foreach ( $areas as $area => $widgets ) {
		if ( is_array( $widgets ) ) {
			$position = array_search( $id, $widgets, true );
			if ( false !== $position ) {
				return array( (string) $area, (int) $position );
			}
		}
	}

	return null;
}

/**
 * Name of a widget area for the report.
 *
 * @param string $area Widget area ID.
 */
function sss_migration_area_name( string $area ): string {
	global $wp_registered_sidebars;

	if ( isset( $wp_registered_sidebars[ $area ]['name'] ) ) {
		return (string) $wp_registered_sidebars[ $area ]['name'];
	}

	return __( 'Inactieve widgets', 'samen-slim-scouting-migration' );
}

/**
 * Step 7.
 *
 * @param bool $dry       Preview only.
 * @param bool $overwrite Not used: a converted widget is not converted again.
 * @return array<string, mixed>|WP_Error
 */
function sss_migration_step_widgets( bool $dry, bool $overwrite ) {
	global $wp_registered_sidebars;
	unset( $overwrite );

	$result  = sss_migration_result();
	$areas   = get_option( 'sidebars_widgets', array() );
	$areas   = is_array( $areas ) ? $areas : array();
	$old     = sss_migration_old_mods()['sidebars_widgets']['data'] ?? array();
	$old     = is_array( $old ) ? $old : array();
	$map     = get_option( SSS_MIGRATION_WIDGET_MAP, array() );
	$map     = is_array( $map ) ? $map : array();
	$options = array();
	$changed = array();
	$cleaned = array();

	foreach ( sss_migration_widget_types() as $base => $type ) {
		$instances = get_option( 'widget_' . $base, array() );
		if ( ! is_array( $instances ) ) {
			continue;
		}
		$new_option = $options[ $type['new'] ] ?? get_option( 'widget_' . $type['new'], array() );
		$new_option = is_array( $new_option ) ? $new_option : array();

		foreach ( $instances as $number => $instance ) {
			if ( ! is_int( $number ) || ! is_array( $instance ) ) {
				continue;
			}
			$id    = $base . '-' . $number;
			$title = isset( $instance['title'] ) && is_scalar( $instance['title'] ) && '' !== trim( (string) $instance['title'] ) ? sanitize_text_field( (string) $instance['title'] ) : $id;

			if ( isset( $map[ $id ] ) && sss_migration_widget_place( $areas, (string) $map[ $id ] ) ) {
				++$result['skipped'];
				continue;
			}

			$place = sss_migration_widget_place( $areas, $id );
			$from  = $place ? 'current' : '';
			if ( ! $place ) {
				$place = sss_migration_widget_place( $old, $id );
				$from  = $place ? 'old' : '';
			}
			if ( ! $place || ( 'wp_inactive_widgets' !== $place[0] && ! isset( $wp_registered_sidebars[ $place[0] ] ) ) ) {
				$place = array( 'wp_inactive_widgets', PHP_INT_MAX );
				/* translators: %s: widget title. */
				$result['warnings'][] = sprintf( __( 'Widget "%s" stond niet in een widgetgebied van dit thema; de nieuwe widget staat bij Inactieve widgets.', 'samen-slim-scouting-migration' ), $title );
			}

			$next                = max( array_merge( array( 1 ), array_filter( array_keys( $new_option ), 'is_int' ) ) ) + 1;
			$new_option[ $next ] = sss_migration_new_widget( $base, $id, $instance, $result['warnings'] );
			$new_id              = $type['new'] . '-' . $next;

			$list = isset( $areas[ $place[0] ] ) && is_array( $areas[ $place[0] ] ) ? $areas[ $place[0] ] : array();
			if ( 'current' === $from ) {
				$list[ $place[1] ] = $new_id;
			} else {
				array_splice( $list, min( $place[1], count( $list ) ), 0, array( $new_id ) );
			}
			$areas[ $place[0] ] = array_values( $list );
			$map[ $id ]         = $new_id;
			$changed[]          = $id;

			$options[ $type['new'] ] = $new_option;
			if ( 'scoutingnl_calendar_widget' === $base ) {
				unset( $instances[ $number ] );
				$cleaned[ 'widget_' . $base ] = $instances;
			}
			/* translators: 1: widget title, 2: new widget type, 3: widget area. */
			$result['items'][] = sprintf( __( 'Widget "%1$s" wordt de widget %2$s in %3$s.', 'samen-slim-scouting-migration' ), $title, $type['label'], sss_migration_area_name( $place[0] ) );
			++$result['changed'];
		}
	}

	if ( $dry || ! $changed ) {
		return $result;
	}

	$failed = new WP_Error( 'backup', __( 'De back-up kon niet worden geschreven; deze stap is gestopt.', 'samen-slim-scouting-migration' ) );
	foreach ( array_merge( array( 'sidebars_widgets', SSS_MIGRATION_WIDGET_MAP ), array_map( static fn( $type ) => 'widget_' . $type, array_keys( $options ) ), array_keys( $cleaned ) ) as $name ) {
		$existed = null !== get_option( $name, null );
		if ( ! sss_migration_record( 'widgets', 'option', 0, $name, $existed, $existed ? get_option( $name ) : null ) ) {
			return $failed;
		}
	}

	foreach ( $options as $new => $value ) {
		$value['_multiwidget'] = 1;
		update_option( 'widget_' . $new, $value );
	}
	foreach ( $cleaned as $name => $value ) {
		update_option( $name, $value );
	}
	update_option( SSS_MIGRATION_WIDGET_MAP, $map, false );
	update_option( 'sidebars_widgets', $areas );

	return $result;
}
