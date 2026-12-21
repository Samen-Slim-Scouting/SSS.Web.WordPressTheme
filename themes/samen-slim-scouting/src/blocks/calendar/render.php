<?php
/**
 * Calendar block: the upcoming events as a list in the style of the old
 * calendar widget. Design: docs/fase-0-vragen.md (D3, design A).
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_title  = trim( (string) ( $attributes['title'] ?? '' ) );
$sss_title  = '' === $sss_title ? __( 'Komende activiteiten', 'samen-slim-scouting' ) : $sss_title;
$sss_events = sss_upcoming_events( (int) ( $attributes['count'] ?? 5 ) );
?>
<div class="gb-calendar">
	<div class="container no-padding">
		<div class="row no-gutters">
			<div class="col">
				<div class="container-calendar">
					<div class="calendar-nav">
						<div class="period"><?php echo esc_html( $sss_title ); ?></div>
					</div>
					<?php if ( $sss_events ) : ?>
						<ul class="dates">
							<?php foreach ( $sss_events as $sss_index => $sss_event ) : ?>
								<li class="date future<?php echo 0 === $sss_index ? ' next-event' : ''; ?>">
									<a class="event" href="<?php echo esc_url( $sss_event['url'] ); ?>"><span class="date-label"><?php echo esc_html( $sss_event['date'] ); ?></span> <?php echo esc_html( $sss_event['title'] ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<p class="no-events"><?php esc_html_e( 'Er zijn geen komende activiteiten.', 'samen-slim-scouting' ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>
