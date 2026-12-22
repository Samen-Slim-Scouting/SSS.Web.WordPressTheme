<?php
/**
 * Step 4: banner and slider per page, from the ACF groups of the old theme
 * (post meta banner_* and slider_*) to sss_banner and sss_slider.
 *
 * ACF stores an image as its attachment ID and a repeater as a row count
 * plus one key per row and field. The old meta stays in place.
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
 * Posts of the given types that have an old meta key. Revisions are left
 * out: ACF also saves its fields on revisions.
 *
 * @param string   $key   Meta key.
 * @param string[] $types Post types.
 * @return int[]
 */
function sss_migration_posts_with_meta( string $key, array $types ): array {
	global $wpdb;

	$types = array_values( array_intersect( $types, array( 'post', 'page' ) ) );
	if ( ! $types ) {
		return array();
	}
	$in = implode( ', ', array_fill( 0, count( $types ), '%s' ) );

	// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- one-off migration query; $in holds only placeholders.
	$ids = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT DISTINCT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} pm ON pm.post_id = p.ID WHERE pm.meta_key = %s AND p.post_type IN ({$in}) ORDER BY p.ID LIMIT 2000",
			array_merge( array( $key ), $types )
		)
	);
	// phpcs:enable

	return array_map( 'intval', is_array( $ids ) ? $ids : array() );
}

/**
 * Title of a post for the report.
 *
 * @param int $id Post ID.
 */
function sss_migration_post_title( int $id ): string {
	$title = html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' );

	/* translators: %d: post ID. */
	return '' !== $title ? $title : sprintf( __( '(zonder titel, ID %d)', 'samen-slim-scouting-migration' ), $id );
}

/**
 * The old banner of a post in the new format, or null when it holds nothing.
 *
 * @param int      $id       Post ID.
 * @param string[] $warnings Warnings, added to.
 * @return array{show: bool, imageId: int, heading: string, type: string}|null
 */
function sss_migration_old_banner( int $id, array &$warnings ): ?array {
	$show    = '1' === (string) get_post_meta( $id, 'banner_banner_tonen', true );
	$image   = get_post_meta( $id, 'banner_achtergrondbeeld', true );
	$heading = trim( (string) get_post_meta( $id, 'banner_kop', true ) );

	if ( ! $show && empty( $image ) && '' === $heading ) {
		return null;
	}

	$image_id = sss_migration_image_id( $image );
	if ( ! empty( $image ) && ! $image_id ) {
		/* translators: %s: post title. */
		$warnings[] = sprintf( __( '%s: het bannerbeeld bestaat niet meer in de mediabibliotheek; de banner krijgt geen beeld.', 'samen-slim-scouting-migration' ), sss_migration_post_title( $id ) );
	}

	return array(
		'show'    => $show,
		'imageId' => $image_id,
		'heading' => $heading,
		'type'    => 'hoog' === get_post_meta( $id, 'banner_type', true ) ? 'high' : 'low',
	);
}

/**
 * The old slider of a page in the new format, or null when it holds nothing.
 *
 * @param int      $id       Page ID.
 * @param string[] $warnings Warnings, added to.
 * @return array{show: bool, type: string, slides: array<int, array{imageId: int, heading: string}>, videoHeading: string}|null
 */
function sss_migration_old_slider( int $id, array &$warnings ): ?array {
	$show   = '1' === (string) get_post_meta( $id, 'slider_slider_tonen', true );
	$count  = min( 20, absint( get_post_meta( $id, 'slider_slides', true ) ) );
	$video  = trim( (string) get_post_meta( $id, 'slider_video_kop', true ) );
	$slides = array();

	for ( $i = 0; $i < $count; $i++ ) {
		$image    = get_post_meta( $id, "slider_slides_{$i}_achtergrondbeeld", true );
		$heading  = trim( (string) get_post_meta( $id, "slider_slides_{$i}_kop", true ) );
		$image_id = sss_migration_image_id( $image );
		if ( ! $image_id ) {
			/* translators: 1: page title, 2: slide number. */
			$warnings[] = sprintf( __( '%1$s: dia %2$d heeft geen bestaand beeld; deze dia is niet overgenomen.', 'samen-slim-scouting-migration' ), sss_migration_post_title( $id ), $i + 1 );
			continue;
		}
		$slides[] = array(
			'imageId' => $image_id,
			'heading' => $heading,
		);
	}

	if ( ! $show && ! $slides && '' === $video ) {
		return null;
	}

	return array(
		'show'         => $show,
		'type'         => 'video' === get_post_meta( $id, 'slider_type', true ) ? 'video' : 'slider',
		'slides'       => $slides,
		'videoHeading' => $video,
	);
}

/**
 * Writes one new meta value with a backup first.
 *
 * @param int                  $id    Post ID.
 * @param string               $key   New meta key.
 * @param array<string, mixed> $value New value.
 */
function sss_migration_write_meta( int $id, string $key, array $value ): bool {
	$existed = metadata_exists( 'post', $id, $key );
	if ( ! sss_migration_record( 'banners', 'post_meta', $id, $key, $existed, $existed ? get_post_meta( $id, $key, true ) : null ) ) {
		return false;
	}
	update_post_meta( $id, $key, $value );
	sss_migration_mark_after( 'banners', 'post_meta', $id, $key );

	return true;
}

/**
 * Step 4.
 *
 * @param bool $dry       Preview only.
 * @param bool $overwrite Also replace a banner or slider set in the new theme.
 * @return array<string, mixed>|WP_Error
 */
function sss_migration_step_banners( bool $dry, bool $overwrite ) {
	$result   = sss_migration_result();
	$warnings = array();
	$failed   = new WP_Error( 'backup', __( 'De back-up kon niet worden geschreven; deze stap is gestopt.', 'samen-slim-scouting-migration' ) );

	foreach ( sss_migration_posts_with_meta( 'banner_banner_tonen', array( 'post', 'page' ) ) as $id ) {
		$banner = sss_migration_old_banner( $id, $warnings );
		if ( null === $banner ) {
			continue;
		}
		if ( ! $overwrite && metadata_exists( 'post', $id, 'sss_banner' ) ) {
			++$result['skipped'];
			/* translators: %s: post title. */
			$result['items'][] = sprintf( __( '%s: banner al ingesteld in het nieuwe thema, niet overschreven.', 'samen-slim-scouting-migration' ), sss_migration_post_title( $id ) );
			continue;
		}
		if ( ! $dry && ! sss_migration_write_meta( $id, 'sss_banner', $banner ) ) {
			return $failed;
		}
		++$result['changed'];
		if ( ! $banner['show'] ) {
			/* translators: %s: post title. */
			$text = __( '%s: banner, niet getoond', 'samen-slim-scouting-migration' );
		} elseif ( 'high' === $banner['type'] ) {
			/* translators: %s: post title. */
			$text = __( '%s: hoge banner', 'samen-slim-scouting-migration' );
		} else {
			/* translators: %s: post title. */
			$text = __( '%s: lage banner', 'samen-slim-scouting-migration' );
		}
		$result['items'][] = sprintf( $text, sss_migration_post_title( $id ) );
	}

	$homepages = array( 'home.php', 'page-templates/homepage.php' );
	$elsewhere = 0;
	$step3     = false;
	foreach ( sss_migration_posts_with_meta( 'slider_slider_tonen', array( 'page' ) ) as $id ) {
		// The old theme showed a slider only with the homepage template.
		if ( ! in_array( get_page_template_slug( $id ), $homepages, true ) ) {
			++$elsewhere;
			continue;
		}
		$step3  = $step3 || 'home.php' === get_page_template_slug( $id );
		$slider = sss_migration_old_slider( $id, $warnings );
		if ( null === $slider ) {
			continue;
		}
		if ( ! $overwrite && metadata_exists( 'post', $id, 'sss_slider' ) ) {
			++$result['skipped'];
			/* translators: %s: page title. */
			$result['items'][] = sprintf( __( '%s: slider al ingesteld in het nieuwe thema, niet overschreven.', 'samen-slim-scouting-migration' ), sss_migration_post_title( $id ) );
			continue;
		}
		if ( ! $dry && ! sss_migration_write_meta( $id, 'sss_slider', $slider ) ) {
			return $failed;
		}
		++$result['changed'];
		if ( 'video' === $slider['type'] ) {
			/* translators: %s: page title. */
			$result['items'][] = sprintf( __( '%s: video', 'samen-slim-scouting-migration' ), sss_migration_post_title( $id ) );
		} else {
			/* translators: 1: page title, 2: number of slides. */
			$result['items'][] = sprintf( _n( '%1$s: slider met %2$d dia', '%1$s: slider met %2$d dia’s', count( $slider['slides'] ), 'samen-slim-scouting-migration' ), sss_migration_post_title( $id ), count( $slider['slides'] ) );
		}
	}

	if ( $elsewhere ) {
		/* translators: %d: number of pages. */
		$warnings[] = sprintf( _n( '%d pagina zonder de template Homepagina heeft nog slidergegevens; het oude thema toonde die niet, dus ze zijn niet overgenomen.', '%d pagina’s zonder de template Homepagina hebben nog slidergegevens; het oude thema toonde die niet, dus ze zijn niet overgenomen.', $elsewhere, 'samen-slim-scouting-migration' ), $elsewhere );
	}
	if ( $step3 ) {
		$warnings[] = __( 'Voer ook stap 3 uit: een slider verschijnt alleen op een pagina met de template Homepagina van het nieuwe thema.', 'samen-slim-scouting-migration' );
	}

	$result['warnings'] = $warnings;

	return $result;
}
