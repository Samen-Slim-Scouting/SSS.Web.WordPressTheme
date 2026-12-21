<?php
/**
 * Banner. Markup: docs/expected-markup/07a and 07b.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_banner = sss_current_banner();
if ( ! $sss_banner ) {
	return;
}
$sss_banner_style = '' !== $sss_banner['url'] ? ' style="background-image:url( ' . esc_url( $sss_banner['url'] ) . ' );"' : '';
?>
<div id="banner" class="<?php echo esc_attr( $sss_banner['type'] ); ?>"<?php echo $sss_banner_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- URL escaped above. ?>>
	<div class="container no-padding">
		<div class="row no-gutters">
			<div class="col">
				<?php if ( '' !== $sss_banner['heading'] ) : ?>
					<h1><?php echo esc_html( $sss_banner['heading'] ); ?></h1>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
