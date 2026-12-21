<?php
/**
 * One item in an archive.
 *
 * Markup: docs/expected-markup/13-archive.html; calendar items:
 * 14-archive-kalenderitems.html (event date as dd.mm.yyyy, 20 words).
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_image = get_the_post_thumbnail_url( null, 'medium' );
$sss_event = SSS_EVENT_TYPE === get_post_type();
$sss_date  = $sss_event ? sss_event_date_label( (int) get_the_ID() ) : get_the_date( 'd F Y' );
/* translators: %s: post title. */
$sss_link_title = sprintf( __( 'Meer lezen - %s', 'samen-slim-scouting' ), wp_strip_all_tags( get_the_title() ) );
?>
<div class="item item-archive">
	<a href="<?php the_permalink(); ?>" title="<?php echo esc_attr( $sss_link_title ); ?>">
		<?php if ( $sss_image ) : ?>
			<div class="image" style="background-image:url(<?php echo esc_url( $sss_image ); ?>);"></div>
		<?php else : ?>
			<div class="image"></div>
		<?php endif; ?>
	</a>
	<div class="date"><?php echo esc_html( $sss_date ); ?></div>
	<a class="title" href="<?php the_permalink(); ?>" title="<?php echo esc_attr( $sss_link_title ); ?>">
		<h2><?php the_title(); ?></h2>
	</a>
	<p class="summary"><?php echo esc_html( sss_content_summary( $sss_event ? 20 : 25 ) ); ?></p>
	<div class="read-more">
		<a class="" href="<?php the_permalink(); ?>" title="<?php echo esc_attr( $sss_link_title ); ?>"><?php esc_html_e( 'Lees verder', 'samen-slim-scouting' ); ?></a>
	</div>
</div>
