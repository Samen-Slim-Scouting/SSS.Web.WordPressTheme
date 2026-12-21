<?php
/**
 * News items block. Markup: docs/expected-markup/22-block-news-items.html.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_term  = empty( $attributes['categoryId'] ) ? null : get_term( (int) $attributes['categoryId'], 'category' );
$sss_term  = $sss_term instanceof WP_Term ? $sss_term : null;
$sss_link  = $sss_term ? get_category_link( $sss_term ) : '';
$sss_items = sss_news_items( $attributes['postIds'] ?? array() );

if ( ! $sss_term && ! $sss_items ) {
	return;
}
?>
<div class="container no-padding">
	<div class="row no-gutters">
		<div class="col">
			<div id="<?php echo esc_attr( wp_unique_id( 'gb-news-items-' ) ); ?>" class="gb-news-items">
				<?php if ( $sss_term ) : ?>
					<a href="<?php echo esc_url( $sss_link ); ?>" title="<?php echo esc_attr( $sss_term->name ); ?>">
						<h4><?php echo esc_html( $sss_term->name ); ?></h4>
					</a>
				<?php endif; ?>
				<div class="news-items">
					<?php foreach ( $sss_items as $sss_item ) : ?>
						<div class="news-item">
							<a class="title" href="<?php echo esc_url( $sss_item['url'] ); ?>">
								<div class="image"<?php echo $sss_item['image'] ? ' style="background-image:url(' . esc_url( $sss_item['image'] ) . ');"' : ''; ?>>
									<span class="date"><?php echo esc_html( $sss_item['date'] ); ?></span>
								</div>
								<h5><?php echo esc_html( $sss_item['title'] ); ?></h5>
							</a>
							<div class="text">
								<?php echo esc_html( $sss_item['text'] ); ?>
							</div>
							<a class="read-more" href="<?php echo esc_url( $sss_item['url'] ); ?>" title="<?php esc_attr_e( 'Lees meer', 'samen-slim-scouting' ); ?>"><?php esc_html_e( 'Lees meer', 'samen-slim-scouting' ); ?></a>
						</div>
					<?php endforeach; ?>
				</div>
				<?php if ( $sss_term ) : ?>
					<a class="more-news" href="<?php echo esc_url( $sss_link ); ?>" title="<?php echo esc_attr( $sss_term->name ); ?>">
						<?php
						/* translators: %s: category name, for example "Nieuws". */
						echo esc_html( sprintf( __( 'Meer %s', 'samen-slim-scouting' ), $sss_term->name ) );
						?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
