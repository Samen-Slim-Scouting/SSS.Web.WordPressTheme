<?php
/**
 * Step 2: menu locations, custom background and Extra CSS of the old theme.
 * WordPress keeps these per theme (theme mods, and a custom_css post per
 * theme), so they do not move along when the theme is switched.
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
 * First line of the Extra CSS taken over from the old theme. Also marks that
 * the CSS was taken over, so a second run does not add it again.
 */
function sss_migration_css_marker(): string {
	return '/* ' . __( 'Overgenomen van scoutingnl 2020', 'samen-slim-scouting-migration' ) . ' */';
}

/**
 * Menu ID for a location of the old theme, or the menu the old theme asked
 * for by slug when the location was empty.
 *
 * @param array<string, mixed> $locations Old locations.
 * @param string               $location  Old location.
 * @param string               $slug      Menu slug the old theme asked for.
 */
function sss_migration_old_menu( array $locations, string $location, string $slug ): int {
	$id = isset( $locations[ $location ] ) ? absint( $locations[ $location ] ) : 0;
	if ( $id && is_nav_menu( $id ) ) {
		return $id;
	}

	$menu = wp_get_nav_menu_object( $slug );

	return $menu ? (int) $menu->term_id : 0;
}

/**
 * Step 2.
 *
 * @param bool $dry       Preview only.
 * @param bool $overwrite Also replace values that are already set in the new theme.
 * @return array<string, mixed>|WP_Error
 */
function sss_migration_step_menus( bool $dry, bool $overwrite ) {
	$result     = sss_migration_result();
	$stylesheet = sss_migration_old_stylesheet();
	$old        = sss_migration_old_mods();
	$mods       = array();

	if ( '' === $stylesheet ) {
		$result['warnings'][] = __( 'Het oude thema en zijn instellingen zijn niet gevonden; er is niets om over te nemen.', 'samen-slim-scouting-migration' );
		return $result;
	}

	// Menu locations.
	$locations     = isset( $old['nav_menu_locations'] ) && is_array( $old['nav_menu_locations'] ) ? $old['nav_menu_locations'] : array();
	$new_locations = get_nav_menu_locations();
	foreach ( array(
		'main-menu'   => array( 'hoofdmenu', 'va', __( 'Hoofdnavigatie', 'samen-slim-scouting-migration' ) ),
		'footer-menu' => array( 'footermenu', 'va-footer', __( 'Footernavigatie', 'samen-slim-scouting-migration' ) ),
	) as $new => $source ) {
		$menu = sss_migration_old_menu( $locations, $source[0], $source[1] );
		if ( ! $menu || ( $new_locations[ $new ] ?? 0 ) === $menu ) {
			continue;
		}
		if ( ! empty( $new_locations[ $new ] ) && ! $overwrite ) {
			++$result['skipped'];
			/* translators: %s: name of a menu location. */
			$result['items'][] = sprintf( __( '%s: er staat al een menu, niet overschreven.', 'samen-slim-scouting-migration' ), $source[2] );
			continue;
		}
		$new_locations[ $new ] = $menu;
		++$result['changed'];
		/* translators: 1: name of a menu location, 2: name of a menu. */
		$result['items'][] = sprintf( __( '%1$s: menu "%2$s"', 'samen-slim-scouting-migration' ), $source[2], wp_get_nav_menu_object( $menu )->name );
	}
	if ( get_nav_menu_locations() !== $new_locations ) {
		$mods['nav_menu_locations'] = $new_locations;
	}

	// Custom background.
	$background = array( 'background_color', 'background_image', 'background_image_thumb', 'background_preset', 'background_size', 'background_repeat', 'background_attachment', 'background_position_x', 'background_position_y' );
	$copied     = 0;
	foreach ( $background as $key ) {
		if ( ! isset( $old[ $key ] ) || '' === $old[ $key ] || get_theme_mod( $key ) === $old[ $key ] ) {
			continue;
		}
		if ( '' !== (string) get_theme_mod( $key, '' ) && ! $overwrite ) {
			++$result['skipped'];
			continue;
		}
		$mods[ $key ] = $old[ $key ];
		++$copied;
	}
	if ( $copied ) {
		++$result['changed'];
		/* translators: %d: number of background settings. */
		$result['items'][] = sprintf( _n( 'Aangepaste achtergrond: %d instelling', 'Aangepaste achtergrond: %d instellingen', $copied, 'samen-slim-scouting-migration' ), $copied );
	}

	// Extra CSS.
	$old_post = wp_get_custom_css_post( $stylesheet );
	$old_css  = $old_post ? trim( (string) $old_post->post_content ) : '';
	$new_css  = (string) wp_get_custom_css();
	$css      = null;
	if ( '' !== $old_css && ! str_contains( $new_css, sss_migration_css_marker() ) ) {
		$css = trim( $new_css . "\n\n" . sss_migration_css_marker() . "\n" . $old_css );
		++$result['changed'];
		/* translators: %d: number of lines. */
		$result['items'][] = sprintf( _n( 'Extra CSS: %d regel toegevoegd', 'Extra CSS: %d regels toegevoegd', substr_count( $old_css, "\n" ) + 1, 'samen-slim-scouting-migration' ), substr_count( $old_css, "\n" ) + 1 );
		foreach ( sss_migration_old_classes_in_css( $old_css ) as $from => $to ) {
			/* translators: 1: old class name, 2: new class name. */
			$result['warnings'][] = sprintf( __( 'Extra CSS gebruikt de oude klasse .%1$s; in dit thema heet die .%2$s. Pas de CSS zo nodig aan.', 'samen-slim-scouting-migration' ), $from, $to );
		}
	} elseif ( '' !== $old_css ) {
		$result['items'][] = __( 'Extra CSS: al eerder overgenomen.', 'samen-slim-scouting-migration' );
	}

	if ( $dry || ! $result['changed'] ) {
		return $result;
	}

	// Backup first: the theme mods as a whole, and the Extra CSS post.
	$mods_option = 'theme_mods_' . get_stylesheet();
	$stored      = get_option( $mods_option, null );
	if ( ! sss_migration_record( 'menus', 'option', 0, $mods_option, null !== $stored, $stored ) ) {
		return new WP_Error( 'backup', __( 'De back-up kon niet worden geschreven; er is niets gewijzigd.', 'samen-slim-scouting-migration' ) );
	}
	$new_post = wp_get_custom_css_post();
	if ( null !== $css && $new_post && ! sss_migration_record( 'menus', 'post_field', (int) $new_post->ID, 'post_content', true, $new_post->post_content ) ) {
		return new WP_Error( 'backup', __( 'De back-up kon niet worden geschreven; er is niets gewijzigd.', 'samen-slim-scouting-migration' ) );
	}

	foreach ( $mods as $key => $value ) {
		set_theme_mod( $key, $value );
	}

	if ( null !== $css ) {
		$post = wp_update_custom_css_post( $css );
		if ( is_wp_error( $post ) ) {
			$result['warnings'][] = $post->get_error_message();
		} elseif ( ! $new_post ) {
			sss_migration_record( 'menus', 'post_created', (int) $post->ID, '', true, null );
		} else {
			sss_migration_mark_after( 'menus', 'post_field', (int) $post->ID, 'post_content' );
		}
	}

	return $result;
}
