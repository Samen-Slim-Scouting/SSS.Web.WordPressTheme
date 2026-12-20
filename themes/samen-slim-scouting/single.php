<?php
/**
 * Single post (and other single items).
 *
 * Markup: docs/expected-markup/12-post.html. Like the original theme: no date, author, tags or featured image.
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
	<div id="container-post" class="post">
		<div class="container no-padding">
			<h1 class="title"><?php the_title(); ?></h1>
		</div>
		<div class="item-content">
			<?php the_content(); ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
