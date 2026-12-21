<?php
/**
 * Site settings: one option, sss_settings, with defaults and sanitising.
 *
 * Every read goes through sss_get_setting(), which always returns a valid
 * value: unknown or broken data falls back to the default.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SSS_OPTION = 'sss_settings';

/**
 * Allowed main colours (keys are body classes).
 *
 * @return array<string, string> Class => label.
 */
function sss_main_colors(): array {
	return array(
		'green-main'  => __( 'Groen', 'samen-slim-scouting' ),
		'blue-main'   => __( 'Blauw', 'samen-slim-scouting' ),
		'yellow-main' => __( 'Geel', 'samen-slim-scouting' ),
		'red-main'    => __( 'Rood', 'samen-slim-scouting' ),
		'orange-main' => __( 'Oranje', 'samen-slim-scouting' ),
		'purple-main' => __( 'Paars', 'samen-slim-scouting' ),
	);
}

/**
 * Allowed support colours (keys are body classes).
 *
 * @return array<string, string> Class => label.
 */
function sss_support_colors(): array {
	return array(
		'green-support'  => __( 'Groen', 'samen-slim-scouting' ),
		'blue-support'   => __( 'Blauw', 'samen-slim-scouting' ),
		'yellow-support' => __( 'Geel', 'samen-slim-scouting' ),
		'red-support'    => __( 'Rood', 'samen-slim-scouting' ),
		'orange-support' => __( 'Oranje', 'samen-slim-scouting' ),
		'purple-support' => __( 'Paars', 'samen-slim-scouting' ),
	);
}

/**
 * Allowed menu types.
 *
 * @return array<string, string> Value => label.
 */
function sss_menu_types(): array {
	return array(
		'menu-top'  => __( 'Menu bovenaan', 'samen-slim-scouting' ),
		'menu-side' => __( 'Menu aan de zijkant (uitschuifbaar)', 'samen-slim-scouting' ),
	);
}

/**
 * Default values of every setting.
 *
 * @return array<string, mixed>
 */
function sss_settings_defaults(): array {
	return array(
		// Tab "Beelden".
		'logo'               => 0,
		'showLogoBackground' => false,
		'defaultBannerImage' => 0,
		// Tab "Footer".
		'socialHeading'      => '',
		'socialLinks'        => array(),
		'copyright'          => '',
		'footerCredit'       => true,
		// Tab "Menu".
		'menuType'           => 'menu-top',
		'showSearchIcon'     => false,
		'searchPage'         => 0,
		'notificationText'   => '',
		'notificationLink'   => 0,
		'showMailIcon'       => false,
		'mailAddress'        => '',
		'showPhoneIcon'      => false,
		'phoneNumber'        => '',
		// Tab "Themakleuren".
		'primaryColor'       => 'green-main',
		'supportColor'       => 'blue-support',
		// Tab "Diversen".
		'notFoundPage'       => 0,
		'mapTileUrl'         => 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
		'githubUpdates'      => true,
	);
}

/**
 * Which settings belong to which tab. The settings page saves one tab at a
 * time; the other tabs keep their stored values.
 *
 * @return array<string, string[]> Tab slug => setting keys.
 */
function sss_settings_tabs(): array {
	return array(
		'images' => array( 'logo', 'showLogoBackground', 'defaultBannerImage' ),
		'footer' => array( 'socialHeading', 'socialLinks', 'copyright', 'footerCredit' ),
		'menu'   => array( 'menuType', 'showSearchIcon', 'searchPage', 'notificationText', 'notificationLink', 'showMailIcon', 'mailAddress', 'showPhoneIcon', 'phoneNumber' ),
		'colors' => array( 'primaryColor', 'supportColor' ),
		'misc'   => array( 'notFoundPage', 'mapTileUrl', 'githubUpdates' ),
	);
}

/**
 * Returns all settings, validated and merged with the defaults.
 *
 * @return array<string, mixed>
 */
function sss_get_settings(): array {
	static $cache = null;

	if ( null === $cache ) {
		$stored = get_option( SSS_OPTION, array() );
		$cache  = sss_sanitize_values( is_array( $stored ) ? $stored : array() );
	}

	return $cache;
}

/**
 * Returns one setting, or its default.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function sss_get_setting( string $key ) {
	$settings = sss_get_settings();

	return $settings[ $key ] ?? null;
}

/**
 * Validates every known key and drops unknown keys. Missing or invalid
 * values get their default.
 *
 * @param array<string, mixed> $input Raw values.
 * @return array<string, mixed> Clean values.
 */
function sss_sanitize_values( array $input ): array {
	$defaults = sss_settings_defaults();
	$clean    = array();

	foreach ( $defaults as $key => $default ) {
		$clean[ $key ] = array_key_exists( $key, $input ) ? sss_sanitize_value( $key, $input[ $key ], $default ) : $default;
	}

	return $clean;
}

/**
 * Sanitises one value.
 *
 * @param string $key     Setting key.
 * @param mixed  $value   Raw value.
 * @param mixed  $fallback Default value.
 * @return mixed
 */
function sss_sanitize_value( string $key, $value, $fallback ) {
	switch ( $key ) {
		case 'logo':
		case 'defaultBannerImage':
		case 'searchPage':
		case 'notificationLink':
		case 'notFoundPage':
			return is_scalar( $value ) ? absint( $value ) : $fallback;

		case 'showLogoBackground':
		case 'footerCredit':
		case 'showSearchIcon':
		case 'showMailIcon':
		case 'showPhoneIcon':
		case 'githubUpdates':
			return is_scalar( $value ) ? (bool) $value : $fallback;

		case 'socialHeading':
		case 'copyright':
		case 'notificationText':
		case 'phoneNumber':
			return is_scalar( $value ) ? sanitize_text_field( (string) $value ) : $fallback;

		case 'mailAddress':
			return is_scalar( $value ) ? sanitize_email( (string) $value ) : $fallback;

		case 'socialLinks':
			return sss_sanitize_social_links( $value );

		case 'menuType':
			return sss_pick( $value, array_keys( sss_menu_types() ), $fallback );

		case 'primaryColor':
			return sss_pick( $value, array_keys( sss_main_colors() ), $fallback );

		case 'supportColor':
			return sss_pick( $value, array_keys( sss_support_colors() ), $fallback );

		case 'mapTileUrl':
			return sss_sanitize_tile_url( $value, (string) $fallback );
	}

	return $fallback;
}

/**
 * Returns $value if it is one of $allowed, otherwise $fallback.
 *
 * @param mixed    $value    Raw value.
 * @param string[] $allowed  Allowed values.
 * @param mixed    $fallback Default.
 * @return mixed
 */
function sss_pick( $value, array $allowed, $fallback ) {
	return is_string( $value ) && in_array( $value, $allowed, true ) ? $value : $fallback;
}

/**
 * Sanitises the social media rows. Rows without a URL are dropped.
 *
 * @param mixed $rows Raw rows.
 * @return array<int, array{name: string, icon: string, url: string}>
 */
function sss_sanitize_social_links( $rows ): array {
	if ( ! is_array( $rows ) ) {
		return array();
	}

	$clean = array();
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$url = isset( $row['url'] ) && is_scalar( $row['url'] ) ? esc_url_raw( (string) $row['url'] ) : '';
		if ( '' === $url ) {
			continue;
		}

		$clean[] = array(
			'name' => isset( $row['name'] ) && is_scalar( $row['name'] ) ? sanitize_text_field( (string) $row['name'] ) : '',
			'icon' => isset( $row['icon'] ) && is_scalar( $row['icon'] ) ? sss_sanitize_class_list( (string) $row['icon'] ) : '',
			'url'  => $url,
		);
	}

	return $clean;
}

/**
 * Keeps only valid class names, for Font Awesome icon classes.
 *
 * @param string $classes Space separated class names.
 * @return string
 */
function sss_sanitize_class_list( string $classes ): string {
	$parts = preg_split( '/\s+/', trim( $classes ) );
	$parts = array_filter( array_map( 'sanitize_html_class', (array) $parts ) );

	return implode( ' ', $parts );
}

/**
 * Registers the option with the Settings API.
 */
function sss_register_settings(): void {
	register_setting(
		'sss_settings_group',
		SSS_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'sss_sanitize_settings_form',
			'default'           => sss_settings_defaults(),
			'show_in_rest'      => false,
		)
	);
}
add_action( 'admin_init', 'sss_register_settings' );

/**
 * Sanitises a submitted settings form. Only the keys of the submitted tab
 * are taken from the form; checkboxes that are absent count as "off".
 *
 * @param mixed $input Submitted values.
 * @return array<string, mixed>
 */
function sss_sanitize_settings_form( $input ): array {
	$current = sss_sanitize_values( (array) get_option( SSS_OPTION, array() ) );

	if ( ! is_array( $input ) ) {
		return $current;
	}

	$tabs = sss_settings_tabs();
	$tab  = isset( $input['_tab'] ) && is_string( $input['_tab'] ) ? $input['_tab'] : '';

	// Values that do not come from the form (for example a direct
	// update_option call) are validated as a whole.
	if ( ! isset( $tabs[ $tab ] ) ) {
		return sss_sanitize_values( array_merge( $current, $input ) );
	}

	$booleans = array( 'showLogoBackground', 'footerCredit', 'showSearchIcon', 'showMailIcon', 'showPhoneIcon', 'githubUpdates' );
	$defaults = sss_settings_defaults();

	foreach ( $tabs[ $tab ] as $key ) {
		if ( in_array( $key, $booleans, true ) ) {
			$current[ $key ] = ! empty( $input[ $key ] );
		} elseif ( 'socialLinks' === $key ) {
			$current[ $key ] = sss_sanitize_social_links( $input[ $key ] ?? array() );
		} else {
			$current[ $key ] = array_key_exists( $key, $input ) ? sss_sanitize_value( $key, $input[ $key ], $defaults[ $key ] ) : $defaults[ $key ];
		}
	}

	return $current;
}

/**
 * Validates the tile URL of the map block: an https address with the
 * placeholders {z}, {x} and {y}. Anything else falls back to the default.
 *
 * @param mixed  $value    Raw value.
 * @param string $fallback Default (the OpenStreetMap tiles).
 */
function sss_sanitize_tile_url( $value, string $fallback ): string {
	$url = is_scalar( $value ) ? trim( (string) $value ) : '';

	if ( 1 !== preg_match( '#^https://[^\s"\'<>`]+$#', $url ) ) {
		return $fallback;
	}

	foreach ( array( '{z}', '{x}', '{y}' ) as $placeholder ) {
		if ( ! str_contains( $url, $placeholder ) ) {
			return $fallback;
		}
	}

	return $url;
}
