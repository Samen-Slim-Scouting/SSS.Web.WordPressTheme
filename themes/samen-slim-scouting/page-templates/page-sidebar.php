<?php
/**
 * Template Name: Pagina met sidebar
 *
 * Page with the sidebar widget area. Markup: docs/expected-markup/10-page-sidebar.html.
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

while ( have_posts() ) :
	the_post();
	?>
	<div id="container-page" class="container no-padding page">
		<div class="row no-gutters">
			<div class="col">
				<h1 class="title"><?php the_title(); ?></h1>
			</div>
		</div>
		<div class="row no-gutters">
			<div class="col-12 col-md-7 col-lg-8">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="featured-image">
						<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) ); ?>
					</div>
				<?php endif; ?>
				<?php the_content(); ?>
			</div>
			<div class="col-12 col-md-5 col-lg-4">
				<?php get_sidebar(); ?>
			</div>
		</div>
	</div>
	<?php
endwhile;

get_footer();
