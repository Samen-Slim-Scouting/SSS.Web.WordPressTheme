<?php
/**
 * Main menu: notification item, menu items and the extra icons.
 *
 * Markup: docs/expected-markup/04-menu-all-levels.html.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_menu_type = isset( $args['menu_type'] ) && is_string( $args['menu_type'] ) ? $args['menu_type'] : 'menu-top';
?>
<div id="container-nav" class="navbar <?php echo esc_attr( $sss_menu_type ); ?>">
	<a id="mobile-menu" href="#" role="button" aria-controls="main-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Menu', 'samen-slim-scouting' ); ?>"><i class="fa fa-bars" aria-hidden="true"></i></a>
	<ul id="main-menu">
		<?php
		sss_menu_notification();
		sss_main_menu_items();

		foreach ( sss_menu_extras() as $sss_extra ) :
			?>
			<li class="nav-item extra">
				<a class="nav-link" href="<?php echo esc_url( $sss_extra['url'], array( 'http', 'https', 'mailto', 'tel' ) ); ?>" aria-label="<?php echo esc_attr( $sss_extra['label'] ); ?>">
					<div class="menu-label" title="<?php echo esc_attr( $sss_extra['label'] ); ?>"><i class="<?php echo esc_attr( $sss_extra['icon'] ); ?>" aria-hidden="true"></i><span class="extra"><?php echo esc_html( $sss_extra['label'] ); ?></span></div>
				</a>
			</li>
			<?php
		endforeach;
		?>
	</ul>
</div>
