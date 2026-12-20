<?php
/**
 * Fallback template, for example the posts page.
 *
 * Markup: same as the archive (docs/expected-markup/13-archive.html).
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="container no-padding">
	<div id="container-archive" class="archive">
		<h1><?php echo esc_html( is_home() && ! is_front_page() ? single_post_title( '', false ) : '' ); ?></h1>
		<div id="items-archive">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/archive-item' );
			endwhile;
			?>
		</div>
	</div>
	<?php sss_paging(); ?>
</div>
<?php
get_footer();
