<?php
/**
 * End of every page: closes #main and prints the footer.
 *
 * Markup: docs/expected-markup/17a and 17b. wp_footer() stays inside
 * #footer, like in the original theme.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_social    = sss_social_links();
$sss_copyright = (string) sss_get_setting( 'copyright' );
$sss_credit    = sss_footer_credit();
?>
		</div>
		<div id="footer">
			<div class="container">
				<div class="row">
					<div class="col-12 col-lg-6">
						<?php if ( $sss_social ) : ?>
							<div id="social-media">
								<h5><?php echo esc_html( (string) sss_get_setting( 'socialHeading' ) ); ?></h5>
								<ul>
									<?php foreach ( $sss_social as $sss_link ) : ?>
										<li>
											<?php /* translators: %s: name of a social media site, for example Instagram. */ ?>
											<a title="<?php echo esc_attr( sprintf( __( 'Bekijk ons op %s', 'samen-slim-scouting' ), $sss_link['name'] ) ); ?>" href="<?php echo esc_url( $sss_link['url'] ); ?>"><i class="<?php echo esc_attr( $sss_link['icon'] ); ?>" aria-hidden="true"></i></a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>
						<?php if ( '' !== $sss_copyright ) : ?>
							<p id="copyright"><?php echo esc_html( $sss_copyright ); ?></p>
						<?php endif; ?>
						<?php if ( $sss_credit ) : ?>
							<p id="theme-credit">
								<?php if ( '' !== $sss_credit['url'] ) : ?>
									<a href="<?php echo esc_url( $sss_credit['url'] ); ?>"><?php echo esc_html( $sss_credit['text'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $sss_credit['text'] ); ?>
								<?php endif; ?>
							</p>
						<?php endif; ?>
					</div>
					<div class="col-12 col-lg-6">
						<?php dynamic_sidebar( 'footer-widgetarea' ); ?>
					</div>
				</div>
			</div>
			<?php wp_footer(); ?>
		</div>
	</div>
</body>
</html>
