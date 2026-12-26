<?php
/**
 * Theme bootstrap: checks the PHP and WordPress versions and loads the
 * theme files from inc/.
 *
 * This file must stay parseable by old PHP versions, so the version check
 * can show a notice instead of a fatal error.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SSS_MIN_PHP', '8.3' );
define( 'SSS_MIN_WP', '7.2' );

if ( version_compare( PHP_VERSION, SSS_MIN_PHP, '<' ) || version_compare( get_bloginfo( 'version' ), SSS_MIN_WP, '<' ) ) {
	add_action( 'admin_notices', 'sss_version_notice' );
	return;
}

/**
 * Shows a notice in the dashboard when PHP or WordPress is too old.
 */
function sss_version_notice() {
	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html(
			sprintf(
				/* translators: 1: required PHP version, 2: required WordPress version. */
				__( 'Het thema Samen Slim Scouting vereist PHP %1$s en WordPress %2$s of hoger. Het thema is niet geladen.', 'samen-slim-scouting' ),
				SSS_MIN_PHP,
				SSS_MIN_WP
			)
		)
	);
}

require_once __DIR__ . '/inc/settings.php';
require_once __DIR__ . '/inc/setup.php';
require_once __DIR__ . '/inc/assets.php';
require_once __DIR__ . '/inc/queries.php';
require_once __DIR__ . '/inc/block-wrap.php';
require_once __DIR__ . '/inc/editor.php';
require_once __DIR__ . '/inc/blocks.php';
require_once __DIR__ . '/inc/map.php';
require_once __DIR__ . '/inc/class-sss-menu-walker.php';
require_once __DIR__ . '/inc/meta.php';
require_once __DIR__ . '/inc/events.php';
require_once __DIR__ . '/inc/widgets.php';
require_once __DIR__ . '/inc/updater.php';
require_once __DIR__ . '/inc/page-head.php';
require_once __DIR__ . '/inc/breadcrumbs.php';
require_once __DIR__ . '/inc/template-tags.php';
require_once __DIR__ . '/inc/migration-installer.php';

if ( is_admin() ) {
	require_once __DIR__ . '/inc/settings-page.php';
}
