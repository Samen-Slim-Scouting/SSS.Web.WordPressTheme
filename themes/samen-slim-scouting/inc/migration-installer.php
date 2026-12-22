<?php
/**
 * Installs the optional migration plugin, but only on a site that has the
 * old theme. The plugin zip is bundled in bundled/ by the build.
 *
 * Without a direct filesystem the theme asks for FTP credentials on a
 * hidden page; where installing is not allowed it shows how to install the
 * plugin by hand. The theme never depends on the plugin.
 *
 * @package Samen_Slim_Scouting
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SSS_INSTALLER_PLUGIN     = 'samen-slim-scouting-migration/samen-slim-scouting-migration.php';
const SSS_INSTALLER_OLD_THEME  = 'scoutingnl 2020';
const SSS_INSTALLER_PAGE       = 'sss-install-migration';
const SSS_INSTALLER_BUNDLE_ZIP = 'bundled/samen-slim-scouting-migration.zip';

add_action( 'after_switch_theme', 'sss_installer_schedule_check' );
add_action( 'admin_init', 'sss_installer_maybe_install' );
add_action( 'admin_menu', 'sss_installer_install_page' );
add_action( 'admin_notices', 'sss_installer_install_notice' );
add_action( 'admin_post_sss_installer_dismiss_install', 'sss_installer_dismiss_install' );

/**
 * Asks for an install check on the next dashboard visit.
 */
function sss_installer_schedule_check() {
	update_option( 'sss_migration_check', 1, false );
}

/**
 * Whether the old theme is installed on this site.
 *
 * @return bool
 */
function sss_installer_old_theme_installed() {
	foreach ( wp_get_themes() as $theme ) {
		if ( SSS_INSTALLER_OLD_THEME === $theme->get( 'Name' ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Path of the bundled plugin zip, or an empty string when it is missing.
 *
 * @return string
 */
function sss_installer_bundle() {
	$file = get_template_directory() . '/' . SSS_INSTALLER_BUNDLE_ZIP;
	return is_readable( $file ) ? $file : '';
}

/**
 * Loads the WordPress admin files the installer needs.
 */
function sss_installer_load_upgrader() {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
}

/**
 * Runs the install check once after the theme is activated.
 */
function sss_installer_maybe_install() {
	if ( ! get_option( 'sss_migration_check' ) || wp_doing_ajax() ) {
		return;
	}
	// Wait for an administrator who may install plugins.
	if ( ! current_user_can( 'install_plugins' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	delete_option( 'sss_migration_check' );

	if ( get_option( 'sss_migration_plugin_installed' ) || ! sss_installer_old_theme_installed() ) {
		return;
	}

	sss_installer_load_upgrader();

	// An existing plugin folder is never overwritten, only activated.
	if ( file_exists( WP_PLUGIN_DIR . '/' . SSS_INSTALLER_PLUGIN ) ) {
		sss_installer_activate();
		return;
	}

	if ( is_multisite() || ! wp_is_file_mod_allowed( 'sss_installer_install' ) || ! sss_installer_bundle() ) {
		update_option( 'sss_migration_notice', 'manual', false );
		return;
	}
	if ( 'direct' !== get_filesystem_method() ) {
		update_option( 'sss_migration_notice', 'credentials', false );
		return;
	}

	$skin = new Automatic_Upgrader_Skin();
	if ( true === sss_installer_install( $skin ) ) {
		sss_installer_activate();
	} else {
		update_option( 'sss_migration_notice', 'failed', false );
	}
}

/**
 * Installs the bundled plugin with the given upgrader skin.
 *
 * The upgrader deletes its package after unpacking, so it gets a copy.
 *
 * @param WP_Upgrader_Skin $skin Upgrader skin.
 * @return bool|WP_Error|null True on success.
 */
function sss_installer_install( $skin ) {
	$bundle = sss_installer_bundle();
	if ( ! $bundle ) {
		return false;
	}
	$copy = wp_tempnam( 'samen-slim-scouting-migration.zip' );
	if ( ! $copy || ! copy( $bundle, $copy ) ) {
		return false;
	}
	$upgrader = new Plugin_Upgrader( $skin );
	$result   = $upgrader->install( $copy );
	if ( file_exists( $copy ) ) {
		wp_delete_file( $copy );
	}
	return $result;
}

/**
 * Activates the plugin and remembers that the theme installed it.
 *
 * @return bool True when the plugin is active.
 */
function sss_installer_activate() {
	$result = is_plugin_active( SSS_INSTALLER_PLUGIN ) ? null : activate_plugin( SSS_INSTALLER_PLUGIN );
	if ( is_wp_error( $result ) ) {
		update_option( 'sss_migration_notice', 'failed', false );
		return false;
	}
	update_option( 'sss_migration_plugin_installed', 1, false );
	delete_option( 'sss_migration_notice' );
	return true;
}

/**
 * Registers the hidden page that installs the plugin with FTP credentials.
 *
 * The parent options.php is not in the menu, so the page stays hidden, and
 * it gives a fixed hook name. An empty parent does not: WordPress then
 * derives the hook name from the page being viewed.
 */
function sss_installer_install_page() {
	add_submenu_page(
		'options.php',
		__( 'Overstap-plugin installeren', 'samen-slim-scouting' ),
		'',
		'install_plugins',
		SSS_INSTALLER_PAGE,
		'sss_installer_render_install_page'
	);
}

/**
 * Renders the hidden install page. The upgrader skin asks for the FTP
 * credentials and posts back to this page.
 */
function sss_installer_render_install_page() {
	if ( ! current_user_can( 'install_plugins' ) || ! current_user_can( 'activate_plugins' ) ) {
		wp_die( esc_html__( 'Je hebt geen rechten om plugins te installeren.', 'samen-slim-scouting' ) );
	}
	check_admin_referer( 'sss_installer_install' );

	echo '<div class="wrap"><h1>' . esc_html__( 'Overstap-plugin installeren', 'samen-slim-scouting' ) . '</h1>';

	sss_installer_load_upgrader();
	$url = wp_nonce_url( admin_url( 'admin.php?page=' . SSS_INSTALLER_PAGE ), 'sss_installer_install' );
	if ( file_exists( WP_PLUGIN_DIR . '/' . SSS_INSTALLER_PLUGIN ) ) {
		$done = sss_installer_activate();
	} else {
		$skin = new Plugin_Installer_Skin(
			array(
				'type'  => 'upload',
				'title' => '',
				'url'   => $url,
			)
		);
		$done = true === sss_installer_install( $skin ) && sss_installer_activate();
	}

	if ( $done ) {
		printf(
			'<p><a class="button button-primary" href="%s">%s</a></p>',
			esc_url( admin_url( 'themes.php?page=sss-migration' ) ),
			esc_html__( 'Naar Overstappen', 'samen-slim-scouting' )
		);
	}
	echo '</div>';
}

/**
 * Shows why the plugin was not installed, with what the user can do.
 */
function sss_installer_install_notice() {
	$notice = get_option( 'sss_migration_notice' );
	if ( ! in_array( $notice, array( 'manual', 'credentials', 'failed' ), true ) || ! current_user_can( 'install_plugins' ) ) {
		return;
	}
	if ( get_option( 'sss_migration_plugin_installed' ) || ( function_exists( 'is_plugin_active' ) && is_plugin_active( SSS_INSTALLER_PLUGIN ) ) ) {
		delete_option( 'sss_migration_notice' );
		return;
	}

	$text = __( 'Het oude thema scoutingnl 2020 staat op deze site. Met de plugin Samen Slim Scouting – Overstap zet je de gegevens en instellingen om naar dit thema.', 'samen-slim-scouting' );
	if ( 'credentials' === $notice ) {
		$action = sprintf(
			'<a class="button button-primary" href="%s">%s</a>',
			esc_url( wp_nonce_url( admin_url( 'admin.php?page=' . SSS_INSTALLER_PAGE ), 'sss_installer_install' ) ),
			esc_html__( 'Plugin installeren', 'samen-slim-scouting' )
		);
	} else {
		$action = esc_html__( 'Installeer de plugin met de hand: Plugins → Nieuwe plugin → Plugin uploaden, met het bestand samen-slim-scouting-migration.zip.', 'samen-slim-scouting' );
		if ( sss_installer_bundle() ) {
			$action .= sprintf(
				' <a href="%s">%s</a>',
				esc_url( get_template_directory_uri() . '/' . SSS_INSTALLER_BUNDLE_ZIP ),
				esc_html__( 'Zip downloaden', 'samen-slim-scouting' )
			);
		}
	}

	printf(
		'<div class="notice notice-info"><p>%1$s</p><p>%2$s</p><form method="post" action="%3$s"><input type="hidden" name="action" value="sss_installer_dismiss_install">',
		esc_html( $text ),
		wp_kses_post( $action ),
		esc_url( admin_url( 'admin-post.php' ) )
	);
	wp_nonce_field( 'sss_installer_dismiss_install' );
	printf(
		'<p><button type="submit" class="button-link">%s</button></p></form></div>',
		esc_html__( 'Melding verbergen', 'samen-slim-scouting' )
	);
}

/**
 * Hides the install notice for good.
 */
function sss_installer_dismiss_install() {
	check_admin_referer( 'sss_installer_dismiss_install' );
	if ( ! current_user_can( 'install_plugins' ) ) {
		wp_die( esc_html__( 'Je hebt geen rechten om plugins te installeren.', 'samen-slim-scouting' ) );
	}
	delete_option( 'sss_migration_notice' );
	wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
	exit;
}
