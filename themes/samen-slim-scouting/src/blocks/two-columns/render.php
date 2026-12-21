<?php
/**
 * Two columns block. Markup: docs/expected-markup/20-block-two-columns.html.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks (the text of the right column).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_image_url   = empty( $attributes['imageId'] ) ? '' : wp_get_attachment_image_url( (int) $attributes['imageId'], 'full' );
$sss_left_title  = is_string( $attributes['leftTitle'] ?? null ) ? $attributes['leftTitle'] : '';
$sss_left_text   = is_string( $attributes['leftText'] ?? null ) ? $attributes['leftText'] : '';
$sss_right_title = is_string( $attributes['rightTitle'] ?? null ) ? $attributes['rightTitle'] : '';
?>
<div class="container no-padding">
	<div class="row no-gutters">
		<div class="col">
			<div id="<?php echo esc_attr( wp_unique_id( 'gb-two-columns-' ) ); ?>" class="gb-two-columns">
				<div class="col-headerimage">
					<div class="image"<?php echo $sss_image_url ? ' style="background-image:url(' . esc_url( $sss_image_url ) . ');"' : ''; ?>>
						<h4><?php echo wp_kses( $sss_left_title, array() ); ?></h4>
					</div>
					<div class="text">
						<?php echo nl2br( esc_html( $sss_left_text ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by esc_html(); nl2br() only adds <br />. ?>
					</div>
					<div class="button-wrapper">
						<?php echo sss_block_button( $attributes['leftButton'] ?? array() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in sss_block_button(). ?>
					</div>
				</div>
				<div class="col-wysiwyg">
					<h4><?php echo wp_kses( $sss_right_title, array() ); ?></h4>
					<div class="content">
						<?php echo wp_kses_post( $content ); ?>
					</div>
					<div class="button-wrapper">
						<?php echo sss_block_button( $attributes['rightButton'] ?? array() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in sss_block_button(). ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
