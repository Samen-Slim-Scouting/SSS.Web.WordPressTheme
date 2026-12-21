<?php
/**
 * Slider or video on the front page. Markup: docs/expected-markup/05 and 06.
 * The pause button is new (see docs/markup-parity.md, A26).
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_slider = sss_current_slider();
if ( ! $sss_slider ) {
	return;
}

$sss_pause_button = '<button type="button" class="sss-pause" aria-pressed="false" data-play-label="' . esc_attr__( 'Afspelen', 'samen-slim-scouting' ) . '">' . esc_html__( 'Pauzeren', 'samen-slim-scouting' ) . '</button>';
?>
<?php if ( 'video' === $sss_slider['type'] ) : ?>
	<div id="container-video">
		<div id="video">
			<video playsinline autoplay loop muted src="<?php echo esc_url( get_template_directory_uri() . '/assets/video/video-banner.mp4' ); ?>"></video>
		</div>
		<div id="container-heading" class="container no-padding">
			<h5><?php echo esc_html( $sss_slider['videoHeading'] ); ?></h5>
		</div>
		<?php echo $sss_pause_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>
	</div>
<?php else : ?>
	<div id="container-slider">
		<ul id="slider">
			<?php foreach ( $sss_slider['slides'] as $sss_slide ) : ?>
				<li class="slide" style="background-image:url( <?php echo esc_url( $sss_slide['url'] ); ?> );">
					<h5><?php echo esc_html( $sss_slide['heading'] ); ?></h5>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php if ( count( $sss_slider['slides'] ) > 1 ) : ?>
			<?php echo $sss_pause_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>
		<?php endif; ?>
	</div>
<?php endif; ?>
