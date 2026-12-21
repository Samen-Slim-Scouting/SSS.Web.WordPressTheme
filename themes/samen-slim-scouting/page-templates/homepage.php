<?php
/**
 * Template Name: Homepagina
 *
 * Page without a title, for the front page. The slider follows in phase 2. Markup: docs/expected-markup/26-home-and-404-templates.html.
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
	<div id="container-page" class="home">
		<div class="container no-padding">
			<div class="item-image">
				<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) ); ?>
			</div>
		</div>
		<div id="item-content">
			<?php the_content(); ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
