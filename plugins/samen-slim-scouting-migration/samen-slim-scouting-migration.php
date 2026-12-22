<?php
/**
 * Plugin Name:       Samen Slim Scouting – Overstap
 * Plugin URI:        https://samenslimscouting.nl
 * Description:       Zet de instellingen en inhoud van het thema scoutingnl 2020 over naar het thema Samen Slim Scouting, met een back-up en herstel. Na de overstap kan de plugin weer weg.
 * Version:           1.4.1
 * Requires at least: 7.0
 * Requires PHP:      8.0
 * Author:            Samen Slim Scouting
 * Author URI:        https://samenslimscouting.nl
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       samen-slim-scouting-migration
 * Domain Path:       /languages
 *
 * @package   Samen_Slim_Scouting_Migration
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SSS_MIGRATION_VERSION', '1.4.1' );
define( 'SSS_MIGRATION_FILE', __FILE__ );

require_once __DIR__ . '/includes/source.php';
require_once __DIR__ . '/includes/backup.php';
require_once __DIR__ . '/includes/steps.php';
require_once __DIR__ . '/includes/step-settings.php';
require_once __DIR__ . '/includes/step-menus.php';
require_once __DIR__ . '/includes/step-templates.php';
require_once __DIR__ . '/includes/step-banners.php';
require_once __DIR__ . '/includes/step-events.php';
require_once __DIR__ . '/includes/step-blocks.php';
require_once __DIR__ . '/includes/step-widgets.php';
require_once __DIR__ . '/includes/step-other.php';
require_once __DIR__ . '/includes/step-plugins.php';

if ( is_admin() ) {
	require_once __DIR__ . '/includes/admin.php';
}

register_activation_hook( __FILE__, 'sss_migration_install_table' );
