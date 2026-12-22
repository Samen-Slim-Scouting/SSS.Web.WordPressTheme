<?php
/**
 * Step 1: the "Site Settings" of the old theme (ACF options options_*) to
 * the option sss_settings of the new theme. Mapping: docs/voorstel-fase-6.md,
 * step 1, with the decisions V5 (menu type "normaal" becomes menu-side) and
 * V6 (the page for "not found" is not taken over).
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
 * Labels of the settings, for the report.
 *
 * @return array<string, string>
 */
function sss_migration_setting_labels(): array {
	return array(
		'logo'               => __( 'Logo', 'samen-slim-scouting-migration' ),
		'showLogoBackground' => __( 'Achtergrond achter het logo', 'samen-slim-scouting-migration' ),
		'defaultBannerImage' => __( 'Standaard bannerbeeld', 'samen-slim-scouting-migration' ),
		'socialHeading'      => __( 'Kop social media', 'samen-slim-scouting-migration' ),
		'socialLinks'        => __( 'Social media', 'samen-slim-scouting-migration' ),
		'copyright'          => __( 'Copyright', 'samen-slim-scouting-migration' ),
		'menuType'           => __( 'Menutype', 'samen-slim-scouting-migration' ),
		'showSearchIcon'     => __( 'Zoekicoon', 'samen-slim-scouting-migration' ),
		'searchPage'         => __( 'Zoekpagina', 'samen-slim-scouting-migration' ),
		'notificationText'   => __( 'Notificatie', 'samen-slim-scouting-migration' ),
		'notificationLink'   => __( 'Link van de notificatie', 'samen-slim-scouting-migration' ),
		'showMailIcon'       => __( 'Mailicoon', 'samen-slim-scouting-migration' ),
		'mailAddress'        => __( 'Mailadres', 'samen-slim-scouting-migration' ),
		'showPhoneIcon'      => __( 'Belicoon', 'samen-slim-scouting-migration' ),
		'phoneNumber'        => __( 'Telefoonnummer', 'samen-slim-scouting-migration' ),
		'primaryColor'       => __( 'Hoofdkleur', 'samen-slim-scouting-migration' ),
		'supportColor'       => __( 'Steunkleur', 'samen-slim-scouting-migration' ),
	);
}

/**
 * Reads the old settings and converts them to the keys of the new theme.
 * Only settings that exist in the old theme are returned.
 *
 * @return array{values: array<string, mixed>, warnings: string[]}
 */
function sss_migration_old_settings(): array {
	$values   = array();
	$warnings = array();
	$get      = 'sss_migration_old_option';

	foreach ( array(
		'logo'                   => 'logo',
		'standaard_banner_beeld' => 'defaultBannerImage',
	) as $old => $new ) {
		$raw = $get( $old );
		if ( null === $raw || '' === $raw ) {
			continue;
		}
		$values[ $new ] = sss_migration_image_id( $raw );
		if ( ! $values[ $new ] ) {
			/* translators: %s: name of a setting, for example Logo. */
			$warnings[] = sprintf( __( '%s: de afbeelding bestaat niet meer in de mediabibliotheek; niet overgenomen.', 'samen-slim-scouting-migration' ), sss_migration_setting_labels()[ $new ] );
			unset( $values[ $new ] );
		}
	}

	foreach ( array(
		'achtergrond_logo_tonen' => 'showLogoBackground',
		'toon_zoekico'           => 'showSearchIcon',
		'toon_mailico'           => 'showMailIcon',
		'toon_belico'            => 'showPhoneIcon',
	) as $old => $new ) {
		$raw = $get( $old );
		if ( null !== $raw ) {
			$values[ $new ] = '1' === (string) $raw;
		}
	}

	foreach ( array(
		'social_media_bronnen_kop' => 'socialHeading',
		'copyright'                => 'copyright',
		'notificatie_tekst'        => 'notificationText',
		'mailadres'                => 'mailAddress',
		'telefoonnummer'           => 'phoneNumber',
	) as $old => $new ) {
		$raw = $get( $old );
		if ( is_scalar( $raw ) && '' !== (string) $raw ) {
			$values[ $new ] = (string) $raw;
		}
	}

	foreach ( array(
		'zoekpagina'       => 'searchPage',
		'notificatie_link' => 'notificationLink',
	) as $old => $new ) {
		$raw = $get( $old );
		if ( null === $raw || '' === $raw ) {
			continue;
		}
		$id = sss_migration_link_to_id( $raw );
		if ( $id ) {
			$values[ $new ] = $id;
		} else {
			/* translators: %s: name of a setting, for example Zoekpagina. */
			$warnings[] = sprintf( __( '%s: de gekozen pagina bestaat niet of is niet gepubliceerd; niet overgenomen.', 'samen-slim-scouting-migration' ), sss_migration_setting_labels()[ $new ] );
		}
	}

	$count = $get( 'social_media_bronnen' );
	if ( is_numeric( $count ) && (int) $count > 0 ) {
		$rows = array();
		$max  = min( 50, (int) $count );
		for ( $i = 0; $i < $max; $i++ ) {
			$icon   = (string) $get( "social_media_bronnen_{$i}_ico" );
			$rows[] = array(
				'name' => (string) $get( "social_media_bronnen_{$i}_naam" ),
				'icon' => sss_migration_icon( $icon ),
				'url'  => (string) $get( "social_media_bronnen_{$i}_url" ),
			);
			if ( sss_migration_icon( $icon ) !== trim( $icon ) ) {
				/* translators: 1: old icon classes, 2: new icon classes. */
				$warnings[] = sprintf( __( 'Social media-icoon "%1$s" is nu "%2$s" (Font Awesome 5).', 'samen-slim-scouting-migration' ), $icon, sss_migration_icon( $icon ) );
			}
		}
		$values['socialLinks'] = $rows;
	}

	$menu = $get( 'menu_type' );
	if ( null !== $menu ) {
		$values['menuType'] = in_array( $menu, array( 'menu-top', 'menu-side' ), true ) ? $menu : 'menu-side';
		if ( 'menu-side' === $values['menuType'] && 'menu-side' !== $menu ) {
			$warnings[] = __( 'Menutype: het oude thema had geen geldig menutype (standaard "normaal"); dat toonde het menu aan de zijkant, dus dat wordt het.', 'samen-slim-scouting-migration' );
		}
	}

	foreach ( array(
		'hoofdkleur' => array( 'primaryColor', 'sss_main_colors' ),
		'steunkleur' => array( 'supportColor', 'sss_support_colors' ),
	) as $old => $target ) {
		$raw = $get( $old );
		if ( null === $raw ) {
			continue;
		}
		$allowed = function_exists( $target[1] ) ? array_keys( call_user_func( $target[1] ) ) : array();
		if ( in_array( $raw, $allowed, true ) ) {
			$values[ $target[0] ] = $raw;
		} else {
			/* translators: 1: name of a setting, 2: stored value. */
			$warnings[] = sprintf( __( '%1$s: onbekende waarde "%2$s"; de standaard van het thema blijft.', 'samen-slim-scouting-migration' ), sss_migration_setting_labels()[ $target[0] ], is_scalar( $raw ) ? (string) $raw : '' );
		}
	}

	if ( null !== $get( 'pagina_niet_gevonden' ) && '' !== $get( 'pagina_niet_gevonden' ) ) {
		$warnings[] = __( 'Pagina niet gevonden: niet overgenomen. Deze instelling werkte in het oude thema niet; de 404-pagina toont de standaardtekst. Kies zo nodig een pagina onder Site-instellingen → Diversen.', 'samen-slim-scouting-migration' );
	}

	return array(
		'values'   => $values,
		'warnings' => $warnings,
	);
}

/**
 * A value as short text for the report.
 *
 * @param string $key   Setting key.
 * @param mixed  $value Value.
 */
function sss_migration_setting_text( string $key, $value ): string {
	if ( is_bool( $value ) ) {
		return $value ? __( 'aan', 'samen-slim-scouting-migration' ) : __( 'uit', 'samen-slim-scouting-migration' );
	}
	if ( 'socialLinks' === $key && is_array( $value ) ) {
		/* translators: %d: number of rows. */
		return sprintf( _n( '%d regel', '%d regels', count( $value ), 'samen-slim-scouting-migration' ), count( $value ) );
	}
	if ( in_array( $key, array( 'searchPage', 'notificationLink' ), true ) && $value ) {
		return html_entity_decode( get_the_title( (int) $value ), ENT_QUOTES, 'UTF-8' );
	}
	if ( in_array( $key, array( 'logo', 'defaultBannerImage' ), true ) && $value ) {
		return basename( (string) get_attached_file( (int) $value ) );
	}
	$text = is_scalar( $value ) ? (string) $value : '';

	return '' === $text ? '—' : $text;
}

/**
 * Step 1.
 *
 * @param bool $dry       Preview only.
 * @param bool $overwrite Also replace settings that differ from the defaults.
 * @return array<string, mixed>|WP_Error
 */
function sss_migration_step_settings( bool $dry, bool $overwrite ) {
	$result   = sss_migration_result();
	$old      = sss_migration_old_settings();
	$current  = sss_get_settings();
	$defaults = sss_settings_defaults();
	$labels   = sss_migration_setting_labels();
	$new      = $current;

	$result['warnings'] = $old['warnings'];

	foreach ( $old['values'] as $key => $value ) {
		$value = sss_sanitize_value( $key, $value, $defaults[ $key ] );
		if ( $value === $current[ $key ] ) {
			continue;
		}
		if ( ! $overwrite && $current[ $key ] !== $defaults[ $key ] ) {
			++$result['skipped'];
			/* translators: %s: name of a setting. */
			$result['items'][] = sprintf( __( '%s: al ingesteld in het nieuwe thema, niet overschreven.', 'samen-slim-scouting-migration' ), $labels[ $key ] );
			continue;
		}
		$new[ $key ] = $value;
		++$result['changed'];
		/* translators: 1: name of a setting, 2: old value in the new theme, 3: new value. */
		$result['items'][] = sprintf( __( '%1$s: %2$s → %3$s', 'samen-slim-scouting-migration' ), $labels[ $key ], sss_migration_setting_text( $key, $current[ $key ] ), sss_migration_setting_text( $key, $value ) );
	}

	if ( $dry || ! $result['changed'] ) {
		return $result;
	}

	$option = defined( 'SSS_OPTION' ) ? SSS_OPTION : 'sss_settings';
	$stored = get_option( $option, null );
	if ( ! sss_migration_record( 'settings', 'option', 0, $option, null !== $stored, $stored ) ) {
		return new WP_Error( 'backup', __( 'De back-up kon niet worden geschreven; er is niets gewijzigd.', 'samen-slim-scouting-migration' ) );
	}
	update_option( $option, sss_sanitize_values( $new ) );

	return $result;
}
