<?php
/**
 * The settings page "Site-instellingen" under Appearance, built with the
 * Settings API. One tab is shown and saved at a time.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SSS_SETTINGS_PAGE = 'sss-settings';

/**
 * Tab labels.
 *
 * @return array<string, string> Tab slug => label.
 */
function sss_settings_tab_labels(): array {
	return array(
		'images' => __( 'Beelden', 'samen-slim-scouting' ),
		'footer' => __( 'Footer', 'samen-slim-scouting' ),
		'menu'   => __( 'Menu', 'samen-slim-scouting' ),
		'colors' => __( 'Themakleuren', 'samen-slim-scouting' ),
		'misc'   => __( 'Diversen', 'samen-slim-scouting' ),
	);
}

/**
 * Returns the tab in the URL, or the first tab.
 */
function sss_current_settings_tab(): string {
	// Only selects which tab to show; nothing is changed, so no nonce.
	$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'images'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	return array_key_exists( $tab, sss_settings_tab_labels() ) ? $tab : 'images';
}

/**
 * Adds the page under Appearance.
 */
function sss_add_settings_page(): void {
	$hook = add_theme_page(
		__( 'Site-instellingen', 'samen-slim-scouting' ),
		__( 'Site-instellingen', 'samen-slim-scouting' ),
		'manage_options',
		SSS_SETTINGS_PAGE,
		'sss_render_settings_page'
	);

	if ( $hook ) {
		add_action( 'load-' . $hook, 'sss_load_settings_page' );
	}
}
add_action( 'admin_menu', 'sss_add_settings_page' );

/**
 * Runs when the settings page loads: enqueue its assets only there.
 */
function sss_load_settings_page(): void {
	add_action( 'admin_enqueue_scripts', 'sss_enqueue_settings_assets' );
}

/**
 * Loads the media library, the script and the styles of the page.
 */
function sss_enqueue_settings_assets(): void {
	$uri   = get_template_directory_uri();
	$asset = sss_script_asset( 'settings' );

	wp_enqueue_media();
	wp_enqueue_style( 'sss-settings', $uri . '/assets/build/css/admin.css', array(), sss_theme_version() );
	wp_enqueue_script( 'sss-settings', $uri . '/assets/build/js/settings.js', $asset['dependencies'], $asset['version'], true );
	wp_localize_script(
		'sss-settings',
		'sssSettings',
		array(
			'chooseImage' => __( 'Kies een afbeelding', 'samen-slim-scouting' ),
			'useImage'    => __( 'Gebruik deze afbeelding', 'samen-slim-scouting' ),
		)
	);
}

/**
 * Registers the sections and fields of every tab.
 */
function sss_register_settings_fields(): void {
	$tabs = sss_settings_tab_labels();

	foreach ( array_keys( $tabs ) as $tab ) {
		add_settings_section( 'sss-' . $tab, '', '__return_false', SSS_SETTINGS_PAGE . '-' . $tab );
	}

	$fields = array(
		'images' => array(
			'logo'               => array( __( 'Logo', 'samen-slim-scouting' ), 'sss_field_image' ),
			'showLogoBackground' => array( __( 'Achtergrond logo tonen', 'samen-slim-scouting' ), 'sss_field_checkbox', __( 'Toont de stempel achter het logo (alleen bij "Menu bovenaan").', 'samen-slim-scouting' ) ),
			'defaultBannerImage' => array( __( 'Standaard bannerbeeld', 'samen-slim-scouting' ), 'sss_field_image', __( 'Voor de banner op categoriepagina’s en als een pagina geen eigen beeld heeft.', 'samen-slim-scouting' ) ),
		),
		'footer' => array(
			'socialHeading' => array( __( 'Kop social media', 'samen-slim-scouting' ), 'sss_field_text' ),
			'socialLinks'   => array( __( 'Social media', 'samen-slim-scouting' ), 'sss_field_social_links' ),
			'copyright'     => array( __( 'Copyright', 'samen-slim-scouting' ), 'sss_field_text' ),
			'footerCredit'  => array( __( 'Regel "Thema door Samen Slim Scouting"', 'samen-slim-scouting' ), 'sss_field_checkbox', __( 'Toon onderaan de footer een link naar Samen Slim Scouting.', 'samen-slim-scouting' ) ),
		),
		'menu'   => array(
			'menuType'         => array( __( 'Menutype', 'samen-slim-scouting' ), 'sss_field_select', sss_menu_types() ),
			'notificationText' => array( __( 'Notificatie: tekst', 'samen-slim-scouting' ), 'sss_field_text', __( 'Wordt als eerste menu-item in rood getoond, alleen samen met een link.', 'samen-slim-scouting' ) ),
			'notificationLink' => array( __( 'Notificatie: link', 'samen-slim-scouting' ), 'sss_field_post_select' ),
			'showPhoneIcon'    => array( __( 'Belicoon tonen', 'samen-slim-scouting' ), 'sss_field_checkbox' ),
			'phoneNumber'      => array( __( 'Telefoonnummer', 'samen-slim-scouting' ), 'sss_field_text' ),
			'showMailIcon'     => array( __( 'Mailicoon tonen', 'samen-slim-scouting' ), 'sss_field_checkbox' ),
			'mailAddress'      => array( __( 'E-mailadres', 'samen-slim-scouting' ), 'sss_field_email' ),
			'showSearchIcon'   => array( __( 'Zoekicoon tonen', 'samen-slim-scouting' ), 'sss_field_checkbox' ),
			'searchPage'       => array( __( 'Zoekpagina', 'samen-slim-scouting' ), 'sss_field_page' ),
		),
		'colors' => array(
			'primaryColor' => array( __( 'Hoofdkleur', 'samen-slim-scouting' ), 'sss_field_select', sss_main_colors() ),
			'supportColor' => array( __( 'Steunkleur', 'samen-slim-scouting' ), 'sss_field_select', sss_support_colors() ),
		),
		'misc'   => array(
			'notFoundPage'  => array( __( 'Pagina niet gevonden', 'samen-slim-scouting' ), 'sss_field_page', __( 'Deze pagina wordt getoond als een adres niet bestaat (404). Zonder keuze toont het thema een korte standaardtekst.', 'samen-slim-scouting' ) ),
			'mapTileUrl'    => array( __( 'Tegel-URL', 'samen-slim-scouting' ), 'sss_field_text', __( 'Voor het kaartblok. Standaard de kaarttegels van OpenStreetMap. Vul alleen een andere URL in als je een eigen tegelleverancier gebruikt; de URL begint met https:// en bevat {z}, {x} en {y}. Een ongeldige of lege URL zet de standaard terug.', 'samen-slim-scouting' ) ),
			'githubUpdates' => array( __( 'Updates via GitHub', 'samen-slim-scouting' ), 'sss_field_checkbox', sss_updater_help() ),
		),
	);

	foreach ( $fields as $tab => $tab_fields ) {
		foreach ( $tab_fields as $key => $field ) {
			$extra = array_slice( $field, 2 );
			$args  = array(
				'key'       => $key,
				'label_for' => 'sss-' . $key,
			);

			foreach ( $extra as $value ) {
				if ( is_array( $value ) ) {
					$args['options'] = $value;
				} else {
					$args['help'] = $value;
				}
			}

			add_settings_field( 'sss-' . $key, $field[0], $field[1], SSS_SETTINGS_PAGE . '-' . $tab, 'sss-' . $tab, $args );
		}
	}
}
add_action( 'admin_init', 'sss_register_settings_fields' );

/**
 * Returns the form name of a setting.
 *
 * @param string $key Setting key.
 */
function sss_field_name( string $key ): string {
	return SSS_OPTION . '[' . $key . ']';
}

/**
 * Prints the help text of a field, if any.
 *
 * @param array<string, mixed> $args Field arguments.
 */
function sss_field_help( array $args ): void {
	if ( ! empty( $args['help'] ) && is_string( $args['help'] ) ) {
		echo '<p class="description">' . esc_html( $args['help'] ) . '</p>';
	}
}

/**
 * Text field.
 *
 * @param array<string, mixed> $args Field arguments.
 */
function sss_field_text( array $args ): void {
	printf(
		'<input type="text" class="regular-text" id="%1$s" name="%2$s" value="%3$s" />',
		esc_attr( 'sss-' . $args['key'] ),
		esc_attr( sss_field_name( $args['key'] ) ),
		esc_attr( (string) sss_get_setting( $args['key'] ) )
	);
	sss_field_help( $args );
}

/**
 * E-mail field.
 *
 * @param array<string, mixed> $args Field arguments.
 */
function sss_field_email( array $args ): void {
	printf(
		'<input type="email" class="regular-text" id="%1$s" name="%2$s" value="%3$s" />',
		esc_attr( 'sss-' . $args['key'] ),
		esc_attr( sss_field_name( $args['key'] ) ),
		esc_attr( (string) sss_get_setting( $args['key'] ) )
	);
	sss_field_help( $args );
}

/**
 * Checkbox.
 *
 * @param array<string, mixed> $args Field arguments.
 */
function sss_field_checkbox( array $args ): void {
	printf(
		'<input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s />',
		esc_attr( 'sss-' . $args['key'] ),
		esc_attr( sss_field_name( $args['key'] ) ),
		checked( (bool) sss_get_setting( $args['key'] ), true, false )
	);
	sss_field_help( $args );
}

/**
 * Select list with fixed options.
 *
 * @param array<string, mixed> $args Field arguments.
 */
function sss_field_select( array $args ): void {
	$current = (string) sss_get_setting( $args['key'] );

	printf( '<select id="%1$s" name="%2$s">', esc_attr( 'sss-' . $args['key'] ), esc_attr( sss_field_name( $args['key'] ) ) );
	foreach ( (array) ( $args['options'] ?? array() ) as $value => $label ) {
		printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( (string) $value ), selected( $current, (string) $value, false ), esc_html( $label ) );
	}
	echo '</select>';
	sss_field_help( $args );
}

/**
 * Radio buttons with fixed options.
 *
 * @param array<string, mixed> $args Field arguments.
 */
function sss_field_radio( array $args ): void {
	$current = (string) sss_get_setting( $args['key'] );

	echo '<fieldset>';
	foreach ( (array) ( $args['options'] ?? array() ) as $value => $label ) {
		printf(
			'<label><input type="radio" name="%1$s" value="%2$s" %3$s /> %4$s</label><br />',
			esc_attr( sss_field_name( $args['key'] ) ),
			esc_attr( (string) $value ),
			checked( $current, (string) $value, false ),
			esc_html( $label )
		);
	}
	echo '</fieldset>';
	sss_field_help( $args );
}

/**
 * Page select list.
 *
 * @param array<string, mixed> $args Field arguments.
 */
function sss_field_page( array $args ): void {
	wp_dropdown_pages(
		array(
			'id'                => esc_attr( 'sss-' . $args['key'] ),
			'name'              => esc_attr( sss_field_name( $args['key'] ) ),
			'selected'          => (int) sss_get_setting( $args['key'] ),
			'show_option_none'  => esc_html__( '— Geen —', 'samen-slim-scouting' ),
			'option_none_value' => '0',
		)
	);
	sss_field_help( $args );
}

/**
 * Select list with published pages and posts, for the notification link.
 *
 * @param array<string, mixed> $args Field arguments.
 */
function sss_field_post_select( array $args ): void {
	$current = (int) sss_get_setting( $args['key'] );
	$groups  = array(
		'page' => __( 'Pagina’s', 'samen-slim-scouting' ),
		'post' => __( 'Berichten', 'samen-slim-scouting' ),
	);

	printf( '<select id="%1$s" name="%2$s">', esc_attr( 'sss-' . $args['key'] ), esc_attr( sss_field_name( $args['key'] ) ) );
	echo '<option value="0">' . esc_html__( '— Geen —', 'samen-slim-scouting' ) . '</option>';

	foreach ( $groups as $post_type => $label ) {
		$posts = get_posts(
			array(
				'post_type'      => $post_type,
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'orderby'        => 'page' === $post_type ? 'title' : 'date',
				'order'          => 'page' === $post_type ? 'ASC' : 'DESC',
			)
		);

		if ( ! $posts ) {
			continue;
		}

		echo '<optgroup label="' . esc_attr( $label ) . '">';
		foreach ( $posts as $post ) {
			printf( '<option value="%1$d" %2$s>%3$s</option>', (int) $post->ID, selected( $current, (int) $post->ID, false ), esc_html( get_the_title( $post ) ) );
		}
		echo '</optgroup>';
	}

	echo '</select>';
	sss_field_help( $args );
}

/**
 * Image field with the media library.
 *
 * @param array<string, mixed> $args Field arguments.
 */
function sss_field_image( array $args ): void {
	$image_id = (int) sss_get_setting( $args['key'] );
	$url      = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : '';
	?>
	<div class="sss-media-field">
		<input type="hidden" id="<?php echo esc_attr( 'sss-' . $args['key'] ); ?>" name="<?php echo esc_attr( sss_field_name( $args['key'] ) ); ?>" value="<?php echo esc_attr( (string) $image_id ); ?>" />
		<?php if ( $url ) : ?>
			<img class="sss-media-preview" src="<?php echo esc_url( $url ); ?>" alt="" />
		<?php else : ?>
			<img class="sss-media-preview" alt="" hidden />
		<?php endif; ?>
		<button type="button" class="button sss-media-choose"><?php esc_html_e( 'Kies afbeelding', 'samen-slim-scouting' ); ?></button>
		<button type="button" class="button-link sss-media-remove" <?php echo $image_id ? '' : 'hidden'; ?>><?php esc_html_e( 'Verwijderen', 'samen-slim-scouting' ); ?></button>
	</div>
	<?php
	sss_field_help( $args );
}

/**
 * Prints one row of the social media list.
 *
 * @param string                                            $index Row index in the form.
 * @param array{name?: string, icon?: string, url?: string} $row   Row values.
 */
function sss_social_row( string $index, array $row ): void {
	$base = sss_field_name( 'socialLinks' ) . '[' . $index . ']';
	?>
	<div class="sss-social-row">
		<input type="text" name="<?php echo esc_attr( $base . '[name]' ); ?>" value="<?php echo esc_attr( $row['name'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Naam, bijv. Instagram', 'samen-slim-scouting' ); ?>" aria-label="<?php esc_attr_e( 'Naam', 'samen-slim-scouting' ); ?>" />
		<input type="text" name="<?php echo esc_attr( $base . '[icon]' ); ?>" value="<?php echo esc_attr( $row['icon'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Icoon, bijv. fab fa-instagram', 'samen-slim-scouting' ); ?>" aria-label="<?php esc_attr_e( 'Icoon (Font Awesome-klassen)', 'samen-slim-scouting' ); ?>" />
		<input type="url" class="regular-text" name="<?php echo esc_attr( $base . '[url]' ); ?>" value="<?php echo esc_attr( $row['url'] ?? '' ); ?>" placeholder="https://" aria-label="<?php esc_attr_e( 'Adres (URL)', 'samen-slim-scouting' ); ?>" />
		<button type="button" class="button-link sss-social-remove"><?php esc_html_e( 'Verwijderen', 'samen-slim-scouting' ); ?></button>
	</div>
	<?php
}

/**
 * Social media list: name, icon classes and URL per row.
 *
 * @param array<string, mixed> $args Field arguments.
 */
function sss_field_social_links( array $args ): void {
	$rows = sss_social_links();
	?>
	<div class="sss-social-links" id="<?php echo esc_attr( 'sss-' . $args['key'] ); ?>">
		<?php
		foreach ( $rows as $index => $row ) {
			sss_social_row( (string) $index, $row );
		}
		?>
	</div>
	<template class="sss-social-template">
		<?php sss_social_row( '__INDEX__', array() ); ?>
	</template>
	<button type="button" class="button sss-social-add"><?php esc_html_e( 'Rij toevoegen', 'samen-slim-scouting' ); ?></button>
	<p class="description">
		<?php
		printf(
			/* translators: %s: example of Font Awesome classes. */
			esc_html__( 'Icoon: de klassen van een Font Awesome 5-icoon, bijvoorbeeld %s. Rijen zonder adres worden niet opgeslagen.', 'samen-slim-scouting' ),
			'<code>fab fa-facebook-f</code>'
		);
		?>
	</p>
	<?php
}

/**
 * Text for the diagnostics block. Contains no personal data.
 */
function sss_diagnostics_text(): string {
	$lines = array(
		'Thema: Samen Slim Scouting ' . sss_theme_version(),
		'WordPress: ' . get_bloginfo( 'version' ),
		'PHP: ' . PHP_VERSION,
		'WP_DEBUG: ' . ( defined( 'WP_DEBUG' ) && WP_DEBUG ? 'aan' : 'uit' ),
		'WP_DEBUG_LOG: ' . ( defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ? 'aan' : 'uit' ),
		'Menutype: ' . sss_get_setting( 'menuType' ),
		'Kleuren: ' . sss_get_setting( 'primaryColor' ) . ' / ' . sss_get_setting( 'supportColor' ),
		'Taal: ' . get_locale(),
		'Updates via GitHub: ' . array(
			'on'           => 'aan',
			'off'          => 'uit',
			'unconfigured' => 'niet ingesteld',
		)[ sss_updater_status() ],
		'Bestanden gebouwd: ' . ( is_readable( get_template_directory() . '/assets/build/css/theme.css' ) ? 'ja' : 'nee' ),
	);

	return implode( "\n", $lines );
}

/**
 * Prints the settings page.
 */
function sss_render_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$tab    = sss_current_settings_tab();
	$labels = sss_settings_tab_labels();
	$logo   = get_template_directory_uri() . '/assets/brand/samen-slim-scouting.svg';
	?>
	<div class="wrap sss-settings">
		<h1><?php esc_html_e( 'Site-instellingen', 'samen-slim-scouting' ); ?></h1>

		<div class="sss-brand">
			<img src="<?php echo esc_url( $logo ); ?>" alt="" width="48" height="48" />
			<p>
				<?php
				printf(
					/* translators: %s: link to Samen Slim Scouting. */
					esc_html__( 'Aangeboden door %s', 'samen-slim-scouting' ),
					'<a href="https://samenslimscouting.nl" target="_blank" rel="noopener">Samen Slim Scouting</a>'
				);
				?>
			</p>
		</div>

		<?php settings_errors(); ?>

		<nav class="nav-tab-wrapper">
			<?php foreach ( $labels as $slug => $label ) : ?>
				<a href="<?php echo esc_url( add_query_arg( 'tab', $slug, admin_url( 'themes.php?page=' . SSS_SETTINGS_PAGE ) ) ); ?>" class="nav-tab <?php echo $slug === $tab ? 'nav-tab-active' : ''; ?>" <?php echo $slug === $tab ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>

		<form method="post" action="options.php">
			<?php settings_fields( 'sss_settings_group' ); ?>
			<input type="hidden" name="<?php echo esc_attr( sss_field_name( '_tab' ) ); ?>" value="<?php echo esc_attr( $tab ); ?>" />
			<?php
			do_settings_sections( SSS_SETTINGS_PAGE . '-' . $tab );
			submit_button( __( 'Instellingen opslaan', 'samen-slim-scouting' ) );
			?>
		</form>

		<div class="sss-help">
			<h2><?php esc_html_e( 'Hulp nodig?', 'samen-slim-scouting' ); ?></h2>
			<p>
				<?php
				printf(
					/* translators: 1: e-mail link, 2: website link. */
					esc_html__( 'Mail naar %1$s of kijk op %2$s.', 'samen-slim-scouting' ),
					'<a href="mailto:info@samenslimscouting.nl">info@samenslimscouting.nl</a>',
					'<a href="https://samenslimscouting.nl" target="_blank" rel="noopener">samenslimscouting.nl</a>'
				);
				?>
			</p>
		</div>

		<div class="sss-help sss-diagnostics">
			<h2><?php esc_html_e( 'Diagnose', 'samen-slim-scouting' ); ?></h2>
			<p><label for="sss-diagnostics"><?php esc_html_e( 'Kopieer dit bij het melden van een probleem:', 'samen-slim-scouting' ); ?></label></p>
			<textarea id="sss-diagnostics" rows="10" readonly><?php echo esc_textarea( sss_diagnostics_text() ); ?></textarea>
		</div>
	</div>
	<?php
}

/**
 * Help text of the setting "Updates via GitHub", with the current status.
 */
function sss_updater_help(): string {
	$help = __( 'Zoekt in het beheer twee keer per dag op GitHub (api.github.com) naar een nieuwe versie van het thema; die verschijnt dan onder Dashboard → Updates. GitHub ziet daarbij het IP-adres van de server. Bezoekers van de site merken hier niets van.', 'samen-slim-scouting' );

	if ( 'unconfigured' === sss_updater_status() ) {
		$help .= ' ' . __( 'Nog niet actief: de GitHub-repository van het thema is nog niet ingesteld.', 'samen-slim-scouting' );
	} elseif ( defined( 'SSS_DISABLE_GITHUB_UPDATES' ) && SSS_DISABLE_GITHUB_UPDATES ) {
		$help .= ' ' . __( 'Uitgezet met de constante SSS_DISABLE_GITHUB_UPDATES in wp-config.php.', 'samen-slim-scouting' );
	}

	return $help;
}
