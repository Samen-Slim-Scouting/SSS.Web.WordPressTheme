<?php
/**
 * Page not found. Shows the page chosen in the settings, or a short default text.
 *
 * Markup: docs/expected-markup/16-404.html and 26-home-and-404-templates.html.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_page = sss_not_found_page();

get_header();
?>
<div id="container-page" class="page not-found">
	<?php if ( $sss_page ) : ?>
		<div class="container no-padding">
			<h1><?php echo esc_html( get_the_title( $sss_page ) ); ?></h1>
		</div>
		<div class="container no-padding">
			<div class="item-image">
				<?php echo get_the_post_thumbnail( $sss_page, 'large', array( 'class' => 'img-fluid' ) ); ?>
			</div>
		</div>
		<div id="item-content">
			<?php
			/** This filter is documented in wp-includes/post-template.php */
			echo apply_filters( 'the_content', $sss_page->post_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Post content, filtered like the_content().
			?>
		</div>
	<?php else : ?>
		<div class="container no-padding">
			<h1><?php esc_html_e( 'Pagina niet gevonden', 'samen-slim-scouting' ); ?></h1>
		</div>
		<div class="item-image"></div>
		<div id="item-content">
			<div class="gb-standard container no-padding">
				<p><?php esc_html_e( 'De pagina die je zoekt bestaat niet (meer). Kijk in het menu of ga naar de homepagina.', 'samen-slim-scouting' ); ?></p>
			</div>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
