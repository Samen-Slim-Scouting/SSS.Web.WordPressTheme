<?php
/**
 * Archives: categories, tags, authors, dates and post types.
 *
 * Markup: docs/expected-markup/13-archive.html and 14b-paging.html.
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
		<h1><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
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
