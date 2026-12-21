<?php
/**
 * Start of every page: head, header with logo and menu, opening of #main.
 *
 * Markup: docs/expected-markup/01, 02 and 03.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_menu_type = sss_menu_type();

sss_document_start();
?>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<div id="grid">
		<?php if ( 'menu-top' === $sss_menu_type ) : ?>
			<div id="header" class="menu-top">
				<div id="container-logo" class="<?php echo esc_attr( sss_logo_background_class() ); ?>">
					<?php sss_logo(); ?>
				</div>
				<?php get_template_part( 'template-parts/main-menu', null, array( 'menu_type' => $sss_menu_type ) ); ?>
			</div>
		<?php else : ?>
			<div id="header" class="container no-padding menu-side">
				<div id="container-logo">
					<?php sss_logo(); ?>
				</div>
				<?php get_template_part( 'template-parts/main-menu', null, array( 'menu_type' => $sss_menu_type ) ); ?>
			</div>
		<?php endif; ?>
		<?php sss_page_head(); ?>
		<div id="main" class="<?php echo esc_attr( sss_main_class() ); ?>">
			<?php sss_breadcrumbs(); ?>
