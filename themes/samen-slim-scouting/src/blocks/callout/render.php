<?php
/**
 * Callout block. Markup: docs/expected-markup/21-block-callout.html.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks (the text).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_icons  = sss_callout_icons();
$sss_image  = '';
$sss_custom = ! empty( $attributes['useCustomImage'] );
$sss_icon   = is_string( $attributes['icon'] ?? null ) ? $attributes['icon'] : '';

if ( $sss_custom && ! empty( $attributes['imageId'] ) ) {
	$sss_image = wp_get_attachment_image(
		(int) $attributes['imageId'],
		'full',
		false,
		array(
			'class'   => 'img-fluid',
			'loading' => 'lazy',
		)
	);
} elseif ( ! $sss_custom && isset( $sss_icons[ $sss_icon ] ) ) {
	$sss_image = sprintf(
		'<img alt="" class="img-fluid" src="%s" width="%d" height="%d" loading="lazy" />',
		esc_url( get_template_directory_uri() . '/assets/img/style/' . $sss_icon . '.png' ),
		$sss_icons[ $sss_icon ][0],
		$sss_icons[ $sss_icon ][1]
	);
}

$sss_title = is_string( $attributes['title'] ?? null ) ? $attributes['title'] : '';
?>
<div id="<?php echo esc_attr( wp_unique_id( 'gb-callout-' ) ); ?>" class="gb-callout">
	<div class="container no-padding">
		<div class="row no-gutters">
			<div class="col">
				<div class="callout">
					<div class="image">
						<?php echo $sss_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts or wp_get_attachment_image(). ?>
					</div>
					<div class="content">
						<h5><?php echo wp_kses( $sss_title, array() ); ?></h5>
						<?php echo wp_kses_post( $content ); ?>
						<?php echo sss_block_button( $attributes['button'] ?? array() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in sss_block_button(). ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
