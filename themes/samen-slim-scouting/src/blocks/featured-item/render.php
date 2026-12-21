<?php
/**
 * One featured item, inside the featured items block.
 * Markup: docs/expected-markup/19-block-featured-items.html.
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

$sss_title     = is_string( $attributes['title'] ?? null ) ? $attributes['title'] : '';
$sss_image_url = empty( $attributes['imageId'] ) ? '' : wp_get_attachment_image_url( (int) $attributes['imageId'], 'full' );
$sss_button    = sss_block_button( $attributes['button'] ?? array(), __( 'Meer lezen', 'samen-slim-scouting' ) );
$sss_url       = is_string( $attributes['button']['url'] ?? null ) ? trim( $attributes['button']['url'] ) : '';
?>
<div class="featured-item">
	<?php if ( '' !== $sss_url ) : ?>
		<a href="<?php echo esc_url( $sss_url ); ?>">
			<h5><?php echo wp_kses( $sss_title, array() ); ?></h5>
		</a>
	<?php else : ?>
		<h5><?php echo wp_kses( $sss_title, array() ); ?></h5>
	<?php endif; ?>
	<div class="image"<?php echo $sss_image_url ? ' style="background-image:url(' . esc_url( $sss_image_url ) . ');"' : ''; ?>>
	</div>
	<div class="text">
		<?php echo wp_kses_post( $content ); ?>
	</div>
	<?php if ( '' !== $sss_button ) : ?>
		<div>
			<?php echo $sss_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in sss_block_button(). ?>
		</div>
	<?php endif; ?>
</div>
