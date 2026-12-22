<?php
/**
 * What the plugin knows about the old theme scoutingnl 2020: where it kept
 * its data, and the checks before any step runs. Names of the old theme and
 * its plugins appear here as data only (AGENTS.md section 8, exception).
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
 * Name of the old theme in its style.css header.
 */
const SSS_MIGRATION_OLD_THEME_NAME = 'scoutingnl 2020';

/**
 * Folder (template) of the new theme.
 */
const SSS_MIGRATION_NEW_THEME = 'samen-slim-scouting';

/**
 * The old theme, when it is still installed.
 */
function sss_migration_old_theme(): ?WP_Theme {
	foreach ( wp_get_themes() as $theme ) {
		if ( SSS_MIGRATION_OLD_THEME_NAME === $theme->get( 'Name' ) ) {
			return $theme;
		}
	}

	return null;
}

/**
 * Folder name (stylesheet) of the old theme: the installed theme, or else
 * the previous theme when its theme mods have the old menu location.
 *
 * @return string Empty when unknown.
 */
function sss_migration_old_stylesheet(): string {
	$theme = sss_migration_old_theme();
	if ( $theme ) {
		return $theme->get_stylesheet();
	}

	$previous = get_option( 'theme_switched' );
	if ( is_string( $previous ) && '' !== $previous ) {
		$mods = get_option( 'theme_mods_' . $previous );
		if ( is_array( $mods ) && isset( $mods['nav_menu_locations']['hoofdmenu'] ) ) {
			return $previous;
		}
	}

	return '';
}

/**
 * Theme mods of the old theme.
 *
 * @return array<string, mixed>
 */
function sss_migration_old_mods(): array {
	$stylesheet = sss_migration_old_stylesheet();
	$mods       = '' === $stylesheet ? array() : get_option( 'theme_mods_' . $stylesheet );

	return is_array( $mods ) ? $mods : array();
}

/**
 * Whether the new theme is active and loaded, so its functions exist.
 */
function sss_migration_theme_ready(): bool {
	return SSS_MIGRATION_NEW_THEME === get_template() && function_exists( 'sss_get_settings' ) && function_exists( 'sss_sanitize_values' );
}

/**
 * An ACF option of the old "Site Settings" page, or null when it is absent.
 *
 * @param string $name Field name without the options_ prefix.
 * @return mixed
 */
function sss_migration_old_option( string $name ) {
	return get_option( 'options_' . $name, null );
}

/**
 * Whether the site has data of the old theme: the theme itself, its
 * settings or its theme mods. Cheap, for the notice.
 */
function sss_migration_has_old_data(): bool {
	return null !== sss_migration_old_option( 'hoofdkleur' ) || null !== sss_migration_old_option( 'menu_type' ) || '' !== sss_migration_old_stylesheet();
}

/**
 * A page link of the old theme (a post ID or a URL) as the ID of a
 * published page or post.
 *
 * @param mixed $value Stored value.
 * @return int 0 when it does not point to a published item.
 */
function sss_migration_link_to_id( $value ): int {
	if ( is_numeric( $value ) ) {
		$id = absint( $value );
	} elseif ( is_string( $value ) && '' !== $value ) {
		$id = url_to_postid( $value );
	} else {
		return 0;
	}

	return $id && 'publish' === get_post_status( $id ) ? $id : 0;
}

/**
 * An image of the old theme (attachment ID) when the attachment exists.
 *
 * @param mixed $value Stored value.
 */
function sss_migration_image_id( $value ): int {
	$id = is_numeric( $value ) ? absint( $value ) : 0;

	return $id && 'attachment' === get_post_type( $id ) ? $id : 0;
}

/**
 * Converts the Font Awesome classes of a social media row to the Font
 * Awesome 5 Free classes of the new theme (fab for brands, fas otherwise).
 *
 * @param string $classes Classes as typed in the old theme, for example "fa fa-facebook".
 * @return string
 */
function sss_migration_icon( string $classes ): string {
	$parts = preg_split( '/\s+/', trim( $classes ) );
	$parts = array_values( array_filter( (array) $parts ) );

	if ( array_intersect( $parts, array( 'fab', 'fas', 'far' ) ) ) {
		return implode( ' ', $parts );
	}

	$icons = array_values( array_filter( $parts, static fn( $part ) => str_starts_with( $part, 'fa-' ) ) );
	if ( ! $icons ) {
		return implode( ' ', $parts );
	}

	$renames = array(
		'fa-facebook-official' => 'fa-facebook',
		'fa-linkedin'          => 'fa-linkedin-in',
		'fa-envelope-o'        => 'fa-envelope',
	);
	$brands  = array( 'fa-facebook', 'fa-facebook-f', 'fa-facebook-square', 'fa-twitter', 'fa-twitter-square', 'fa-instagram', 'fa-youtube', 'fa-youtube-square', 'fa-linkedin-in', 'fa-linkedin', 'fa-whatsapp', 'fa-pinterest', 'fa-pinterest-p', 'fa-flickr', 'fa-vimeo', 'fa-vimeo-v', 'fa-tiktok', 'fa-snapchat', 'fa-spotify', 'fa-github' );

	$icon = $renames[ $icons[0] ] ?? $icons[0];

	return ( in_array( $icon, $brands, true ) ? 'fab ' : 'fas ' ) . $icon;
}

/**
 * Old (Dutch) class names of the old theme with their new names
 * (docs/class-mapping.md), to point them out in Extra CSS.
 *
 * @return array<string, string>
 */
function sss_migration_old_classes(): array {
	return array(
		'titel'               => 'title',
		'beeld'               => 'image',
		'tekst'               => 'text',
		'knop'                => 'button-wrapper',
		'blauw'               => 'blue',
		'groen'               => 'green',
		'zwart'               => 'black',
		'laag'                => 'low',
		'hoog'                => 'high',
		'lees-meer'           => 'read-more',
		'meer-nieuws'         => 'more-news',
		'samenvatting'        => 'summary',
		'datum'               => 'date',
		'item-beeld'          => 'item-image',
		'uitgelicht-beeld'    => 'featured-image',
		'vorige'              => 'previous',
		'volgende'            => 'next',
		'zoek'                => 'search-results-page',
		'zoekresultaten'      => 'search-results',
		'geen-zoekresultaten' => 'no-search-results',
		'item-zoekresultaten' => 'item-search-result',
		'oneven'              => 'odd',
		'niet-gevonden'       => 'not-found',
		'gb-gmap'             => 'gb-map',
		'gmap'                => 'map',
	);
}

/**
 * Old class names used as a class selector in a piece of CSS.
 *
 * @param string $css CSS.
 * @return array<string, string> Old name => new name.
 */
function sss_migration_old_classes_in_css( string $css ): array {
	$found = array();
	foreach ( sss_migration_old_classes() as $old => $new ) {
		if ( preg_match( '/\.' . preg_quote( $old, '/' ) . '(?![\w-])/', $css ) ) {
			$found[ $old ] = $new;
		}
	}
	if ( preg_match( '/\.scoutingnl-gf-/', $css ) ) {
		$found['scoutingnl-gf-*'] = 'sss-gf-*';
	}

	return $found;
}
