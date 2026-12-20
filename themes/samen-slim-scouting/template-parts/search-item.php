<?php
/**
 * One search result.
 *
 * Markup: docs/expected-markup/15-search.html. The thumbnail size is shown at 100 by 100 pixels, like the original theme.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_odd   = ! empty( $args['odd'] );
$sss_thumb = has_post_thumbnail() ? wp_get_attachment_image_url( (int) get_post_thumbnail_id(), 'thumbnail' ) : false;
?>
<div class="item item-search-result <?php echo $sss_odd ? 'odd' : 'even'; ?>">
	<a title="<?php echo esc_attr( wp_strip_all_tags( get_the_title() ) ); ?>" href="<?php the_permalink(); ?>">
		<h3><?php the_title(); ?></h3>
		<?php if ( $sss_thumb ) : ?>
			<img alt="" class="image alignleft" src="<?php echo esc_url( $sss_thumb ); ?>" width="100" height="100" loading="lazy" />
		<?php endif; ?>
		<p><?php echo esc_html( sss_content_summary( 30 ) ); ?></p>
	</a>
</div>
