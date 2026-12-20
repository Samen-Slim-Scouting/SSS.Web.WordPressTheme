<?php
/**
 * Sidebar widget area.
 *
 * Markup: docs/expected-markup/10-page-sidebar.html.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="sidebar">
	<?php dynamic_sidebar( 'sidebar-widgetarea' ); ?>
</div>
