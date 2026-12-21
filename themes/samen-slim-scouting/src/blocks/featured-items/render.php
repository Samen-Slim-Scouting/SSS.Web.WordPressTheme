<?php
/**
 * Featured items block. Markup: docs/expected-markup/19-block-featured-items.html.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks (the items).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_title = is_string( $attributes['title'] ?? null ) ? trim( $attributes['title'] ) : '';
?>
<div class="container no-padding">
	<div class="row no-gutters">
		<div class="col">
			<?php if ( '' !== $sss_title ) : ?>
				<h4><?php echo wp_kses( $sss_title, array() ); ?></h4>
			<?php endif; ?>
			<div id="<?php echo esc_attr( wp_unique_id( 'gb-featured-items-' ) ); ?>" class="gb-featured-items">
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks (sss/featured-item), escaped in their own render.php. ?>
			</div>
		</div>
	</div>
</div>
