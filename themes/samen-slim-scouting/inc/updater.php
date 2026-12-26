<?php
/**
 * Updates from the public GitHub repository of the theme: the
 * latest release, its attached asset samen-slim-scouting.zip, through the
 * normal WordPress update check. Anonymous, no token. Off with the setting
 * "Updates via GitHub" off, with the constant SSS_DISABLE_GITHUB_UPDATES set
 * to true, or when the filter sss_updater_repo returns the placeholder.
 *
 * The release notes end with a hidden line with the required WordPress and
 * PHP versions of the release (written by tools/release-info.mjs). WordPress
 * gets them as requires and requires_php, so a site that is too old sees the
 * update as not compatible and does not install it automatically.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Owner/name of the GitHub repository; a copy of the theme can set its own
// with the filter sss_updater_repo.
const SSS_UPDATER_REPO        = 'Samen-Slim-Scouting/SSS.Web.WordPressTheme';
const SSS_UPDATER_PLACEHOLDER = 'OWNER/REPO';
const SSS_UPDATER_ASSET       = 'samen-slim-scouting.zip';
const SSS_UPDATER_TRANSIENT   = 'sss_updater_release';

/**
 * The repository as owner/name, or an empty string when it is not valid.
 */
function sss_updater_repo(): string {
	$repo = apply_filters( 'sss_updater_repo', SSS_UPDATER_REPO );

	return is_string( $repo ) && preg_match( '#^[A-Za-z0-9-]+/[A-Za-z0-9._-]+$#', $repo ) ? $repo : '';
}

/**
 * Status of the updater: on, off (setting or constant) or not set up.
 *
 * @return string 'on', 'off' or 'unconfigured'.
 */
function sss_updater_status(): string {
	if ( ( defined( 'SSS_DISABLE_GITHUB_UPDATES' ) && SSS_DISABLE_GITHUB_UPDATES ) || ! sss_get_setting( 'githubUpdates' ) ) {
		return 'off';
	}
	$repo = sss_updater_repo();

	return '' === $repo || SSS_UPDATER_PLACEHOLDER === $repo ? 'unconfigured' : 'on';
}

/**
 * The latest release, cached for 12 hours (also when it failed, so GitHub
 * is asked at most twice a day).
 *
 * @return array{version: string, package: string, url: string, requires: string, requires_php: string}|null
 */
function sss_updater_release(): ?array {
	$cached = get_site_transient( SSS_UPDATER_TRANSIENT );
	if ( is_array( $cached ) ) {
		return $cached['release'] ?? null;
	}

	$release = sss_updater_fetch( sss_updater_repo() );
	set_site_transient( SSS_UPDATER_TRANSIENT, array( 'release' => $release ), 12 * HOUR_IN_SECONDS );

	return $release;
}

/**
 * Asks GitHub for the latest release and checks every value it uses.
 *
 * @param string $repo Owner/name.
 * @return array{version: string, package: string, url: string, requires: string, requires_php: string}|null Null on any error or without the asset.
 */
function sss_updater_fetch( string $repo ): ?array {
	$response = wp_remote_get(
		'https://api.github.com/repos/' . $repo . '/releases/latest',
		array(
			'timeout'    => 8,
			'user-agent' => 'Samen-Slim-Scouting-Theme/' . sss_theme_version(),
			'headers'    => array( 'Accept' => 'application/vnd.github+json' ),
		)
	);
	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return null;
	}

	$data = json_decode( (string) wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $data ) || ! empty( $data['draft'] ) || ! empty( $data['prerelease'] ) ) {
		return null;
	}

	$version = is_string( $data['tag_name'] ?? null ) ? ltrim( $data['tag_name'], 'vV' ) : '';
	if ( ! preg_match( '/^\d+\.\d+\.\d+$/', $version ) ) {
		return null;
	}

	$download = 'https://github.com/' . $repo . '/releases/download/';
	$package  = '';
	foreach ( is_array( $data['assets'] ?? null ) ? $data['assets'] : array() as $asset ) {
		$url = is_array( $asset ) && is_string( $asset['browser_download_url'] ?? null ) ? $asset['browser_download_url'] : '';
		if ( SSS_UPDATER_ASSET === ( $asset['name'] ?? '' ) && str_starts_with( $url, $download ) ) {
			$package = esc_url_raw( $url );
			break;
		}
	}
	if ( '' === $package ) {
		return null;
	}

	// Releases before this line existed have none: no requirements then.
	$body     = is_string( $data['body'] ?? null ) ? $data['body'] : '';
	$requires = preg_match( '/<!-- sss-requires wp=(\d+\.\d+(?:\.\d+)?) php=(\d+\.\d+(?:\.\d+)?) -->/', $body, $match ) ? $match : array( '', '', '' );

	$page = is_string( $data['html_url'] ?? null ) && str_starts_with( $data['html_url'], 'https://github.com/' . $repo . '/' ) ? esc_url_raw( $data['html_url'] ) : '';

	return array(
		'version'      => $version,
		'package'      => $package,
		'url'          => '' !== $page ? $page : 'https://github.com/' . $repo . '/releases',
		'requires'     => $requires[1],
		'requires_php' => $requires[2],
	);
}

/**
 * Adds a newer release to the theme update check of WordPress. Runs in the
 * admin and in WP-Cron only, never during a normal page visit.
 *
 * @param mixed $transient The update_themes transient.
 * @return mixed
 */
function sss_updater_check( $transient ) {
	if ( ! is_object( $transient ) || empty( $transient->checked ) || 'on' !== sss_updater_status() ) {
		return $transient;
	}
	if ( ! is_admin() && ! wp_doing_cron() ) {
		return $transient;
	}

	$theme   = get_template();
	$release = sss_updater_release();
	$current = sss_theme_version();

	if ( $release && version_compare( $release['version'], $current, '>' ) ) {
		$transient->response[ $theme ] = array(
			'theme'       => $theme,
			'new_version' => $release['version'],
			'url'         => $release['url'],
			'package'     => $release['package'],
		);
		// Cached releases from before this change have no requirements.
		foreach ( array( 'requires', 'requires_php' ) as $key ) {
			if ( ! empty( $release[ $key ] ) ) {
				$transient->response[ $theme ][ $key ] = $release[ $key ];
			}
		}
	}

	return $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'sss_updater_check' );

/**
 * Gives the unpacked update the folder name of the theme, so WordPress
 * updates this theme instead of installing a second one.
 *
 * @param string|WP_Error $source        Unpacked folder.
 * @param string          $remote_source Parent folder.
 * @param mixed           $upgrader      Upgrader.
 * @param array           $hook_extra    Context; 'theme' for a theme update.
 * @return string|WP_Error
 */
function sss_updater_folder( $source, $remote_source, $upgrader, $hook_extra = array() ) {
	global $wp_filesystem;

	$theme = get_template();
	if ( is_wp_error( $source ) || ! is_array( $hook_extra ) || ( $hook_extra['theme'] ?? '' ) !== $theme ) {
		return $source;
	}

	$target = trailingslashit( $remote_source ) . $theme . '/';
	if ( untrailingslashit( $source ) === untrailingslashit( $target ) ) {
		return $source;
	}
	if ( ! $wp_filesystem || ! $wp_filesystem->move( untrailingslashit( $source ), untrailingslashit( $target ), true ) ) {
		return new WP_Error( 'sss_updater_folder', __( 'De themamap van de update kon niet worden hernoemd.', 'samen-slim-scouting' ) );
	}

	return $target;
}
add_filter( 'upgrader_source_selection', 'sss_updater_folder', 10, 4 );

/**
 * Forgets the cached release when the setting changes.
 */
function sss_updater_forget(): void {
	delete_site_transient( SSS_UPDATER_TRANSIENT );
}
add_action( 'update_option_sss_settings', 'sss_updater_forget' );
