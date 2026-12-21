<?php
/**
 * Single page.
 *
 * Markup: docs/expected-markup/09-page.html.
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
	<div id="container-page" class="page">
		<div class="container no-padding">
			<h1 class="title"><?php the_title(); ?></h1>
		</div>
		<div class="container no-padding">
			<div class="item-image">
				<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) ); ?>
			</div>
		</div>
		<div class="item-content">
			<?php the_content(); ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
