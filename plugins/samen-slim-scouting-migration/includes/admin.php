<?php
/**
 * The wizard in the dashboard: menu item, notice, page, and the handlers of
 * its buttons. Every handler checks the nonce and manage_options.
 *
 * @package   Samen_Slim_Scouting_Migration
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Slug of the wizard page.
 */
const SSS_MIGRATION_PAGE = 'sss-migration';

/**
 * Loads the translations of the plugin.
 */
function sss_migration_load_textdomain(): void {
	load_plugin_textdomain( 'samen-slim-scouting-migration', false, dirname( plugin_basename( SSS_MIGRATION_FILE ) ) . '/languages' );
}
add_action( 'init', 'sss_migration_load_textdomain' );

/**
 * URL of the wizard.
 */
function sss_migration_page_url(): string {
	return admin_url( 'themes.php?page=' . SSS_MIGRATION_PAGE );
}

/**
 * Adds Appearance → Overstappen.
 */
function sss_migration_menu(): void {
	add_theme_page(
		__( 'Overstappen van scoutingnl 2020', 'samen-slim-scouting-migration' ),
		__( 'Overstappen', 'samen-slim-scouting-migration' ),
		'manage_options',
		SSS_MIGRATION_PAGE,
		'sss_migration_render_page'
	);
}
add_action( 'admin_menu', 'sss_migration_menu' );

/**
 * Notice on the other admin screens while steps are still to be done.
 */
function sss_migration_notice(): void {
	if ( ! current_user_can( 'manage_options' ) || get_user_meta( get_current_user_id(), 'sss_migration_notice_dismissed', true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'appearance_page_' . SSS_MIGRATION_PAGE === $screen->id ) {
		return;
	}

	if ( ! sss_migration_theme_ready() ) {
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( 'De plugin Samen Slim Scouting – Overstap werkt alleen als het thema Samen Slim Scouting actief is. Activeer dat thema, of deactiveer de plugin.', 'samen-slim-scouting-migration' )
		);
		return;
	}

	if ( ! sss_migration_has_old_data() || ! empty( sss_migration_state()['steps'] ) ) {
		return;
	}

	$dismiss = wp_nonce_url( admin_url( 'admin-post.php?action=sss_migration_dismiss' ), 'sss_migration_dismiss' );
	printf(
		'<div class="notice notice-info"><p>%1$s</p><p><a class="button button-primary" href="%2$s">%3$s</a> <a href="%4$s">%5$s</a></p></div>',
		esc_html__( 'Deze site gebruikte het thema scoutingnl 2020. Zet de instellingen en inhoud over naar Samen Slim Scouting.', 'samen-slim-scouting-migration' ),
		esc_url( sss_migration_page_url() ),
		esc_html__( 'Overstappen starten', 'samen-slim-scouting-migration' ),
		esc_url( $dismiss ),
		esc_html__( 'Melding verbergen', 'samen-slim-scouting-migration' )
	);
}
add_action( 'admin_notices', 'sss_migration_notice' );

/**
 * Hides the notice for the current user.
 */
function sss_migration_handle_dismiss(): void {
	check_admin_referer( 'sss_migration_dismiss' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Je hebt geen toestemming voor deze actie.', 'samen-slim-scouting-migration' ), 403 );
	}
	update_user_meta( get_current_user_id(), 'sss_migration_notice_dismissed', 1 );
	wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
	exit;
}
add_action( 'admin_post_sss_migration_dismiss', 'sss_migration_handle_dismiss' );

/**
 * Script and style of the wizard page.
 *
 * @param string $hook_suffix Admin page.
 */
function sss_migration_enqueue( $hook_suffix ): void {
	if ( 'appearance_page_' . SSS_MIGRATION_PAGE !== $hook_suffix ) {
		return;
	}

	$base = plugin_dir_url( SSS_MIGRATION_FILE ) . 'assets/';
	wp_enqueue_style( 'sss-migration', $base . 'admin.css', array(), SSS_MIGRATION_VERSION );
	wp_enqueue_script( 'sss-migration', $base . 'admin.js', array(), SSS_MIGRATION_VERSION, true );
	wp_localize_script(
		'sss-migration',
		'sssMigration',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'sss_migration' ),
			'text'    => array(
				'busy'        => __( 'Bezig…', 'samen-slim-scouting-migration' ),
				'preview'     => __( 'Voorbeeld: er is nog niets gewijzigd.', 'samen-slim-scouting-migration' ),
				'done'        => __( 'Uitgevoerd.', 'samen-slim-scouting-migration' ),
				'changed'     => __( 'Om te zetten of omgezet', 'samen-slim-scouting-migration' ),
				'skipped'     => __( 'Overgeslagen', 'samen-slim-scouting-migration' ),
				'warnings'    => __( 'Let op', 'samen-slim-scouting-migration' ),
				'nothing'     => __( 'Er is niets om te zetten.', 'samen-slim-scouting-migration' ),
				'error'       => __( 'Er ging iets mis:', 'samen-slim-scouting-migration' ),
				'confirmRun'  => __( 'Deze stap uitvoeren? De wizard bewaart eerst de oude waarden in zijn back-up.', 'samen-slim-scouting-migration' ),
				'confirmUndo' => __( 'Deze stap terugzetten naar de toestand van vóór de stap?', 'samen-slim-scouting-migration' ),
				'confirmAll'  => __( 'Alle stappen terugzetten naar de toestand van vóór de overstap?', 'samen-slim-scouting-migration' ),
				'conflicts'   => __( 'Deze pagina’s zijn na de overstap gewijzigd. Terugzetten overschrijft die wijzigingen. Vink aan welke toch terug moeten:', 'samen-slim-scouting-migration' ),
				'restoreGo'   => __( 'Terugzetten', 'samen-slim-scouting-migration' ),
				'restored'    => __( 'Teruggezet:', 'samen-slim-scouting-migration' ),
				'keptEdited'  => __( 'Niet teruggezet (later gewijzigd):', 'samen-slim-scouting-migration' ),
				'reload'      => __( 'De pagina wordt ververst…', 'samen-slim-scouting-migration' ),
				/* translators: %d: number of items handled so far. */
				'progress'    => __( 'Bezig… %d verwerkt', 'samen-slim-scouting-migration' ),
			),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'sss_migration_enqueue' );

/**
 * Checks nonce and capability of an AJAX request.
 */
function sss_migration_ajax_guard(): void {
	if ( ! check_ajax_referer( 'sss_migration', 'nonce', false ) || ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Je hebt geen toestemming voor deze actie, of de pagina is verlopen. Ververs de pagina.', 'samen-slim-scouting-migration' ) ), 403 );
	}
}

/**
 * The step ID from the request, if it is a known step.
 */
function sss_migration_request_step(): string {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in sss_migration_ajax_guard().
	$step = isset( $_POST['step'] ) ? sanitize_key( wp_unslash( $_POST['step'] ) ) : '';

	return 'all' === $step || isset( sss_migration_steps()[ $step ] ) ? $step : '';
}

/**
 * AJAX: preview or run a step.
 */
function sss_migration_ajax_run(): void {
	sss_migration_ajax_guard();

	$step = sss_migration_request_step();
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- checked in sss_migration_ajax_guard().
	$dry       = empty( $_POST['run'] );
	$overwrite = ! empty( $_POST['overwrite'] );
	$after     = isset( $_POST['after'] ) ? absint( wp_unslash( $_POST['after'] ) ) : 0;
	// phpcs:enable

	$result = sss_migration_run_step( $step, $dry, $overwrite, $after );
	if ( is_wp_error( $result ) ) {
		wp_send_json_error( array( 'message' => $result->get_error_message() ) );
	}

	wp_send_json_success( $result + array( 'dry' => $dry ) );
}
add_action( 'wp_ajax_sss_migration_run', 'sss_migration_ajax_run' );

/**
 * Steps to restore for a request: one step, or all in reverse order.
 *
 * @param string $step Step ID or "all".
 * @return string[]
 */
function sss_migration_restore_order( string $step ): array {
	return 'all' === $step ? array_reverse( array_keys( sss_migration_steps() ) ) : array( $step );
}

/**
 * AJAX: the pages that were edited after the migration (before restoring).
 */
function sss_migration_ajax_restore_check(): void {
	sss_migration_ajax_guard();

	$step = sss_migration_request_step();
	if ( '' === $step ) {
		wp_send_json_error( array( 'message' => __( 'Onbekende stap.', 'samen-slim-scouting-migration' ) ) );
	}

	wp_send_json_success( array( 'conflicts' => sss_migration_restore_conflicts( sss_migration_restore_order( $step ) ) ) );
}
add_action( 'wp_ajax_sss_migration_restore_check', 'sss_migration_ajax_restore_check' );

/**
 * AJAX: restore one step or all steps.
 */
function sss_migration_ajax_restore(): void {
	sss_migration_ajax_guard();

	$step = sss_migration_request_step();
	if ( '' === $step ) {
		wp_send_json_error( array( 'message' => __( 'Onbekende stap.', 'samen-slim-scouting-migration' ) ) );
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in sss_migration_ajax_guard().
	$overwrite = isset( $_POST['overwrite'] ) && is_array( $_POST['overwrite'] ) ? array_map( 'absint', wp_unslash( $_POST['overwrite'] ) ) : array();

	$restored = 0;
	$skipped  = array();
	foreach ( sss_migration_restore_order( $step ) as $id ) {
		if ( ! sss_migration_backup_rows( $id ) ) {
			continue;
		}
		$result    = sss_migration_restore_step( $id, $overwrite );
		$restored += $result['restored'];
		$skipped   = array_merge( $skipped, $result['skipped'] );
		sss_migration_set_step_state(
			$id,
			'restored',
			array(
				'changed'  => $result['restored'],
				'skipped'  => count( $result['skipped'] ),
				'items'    => array(),
				'warnings' => array(),
			)
		);
	}
	flush_rewrite_rules( false );

	wp_send_json_success(
		array(
			'restored' => $restored,
			'skipped'  => array_map( static fn( $id ) => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ), array_unique( $skipped ) ),
		)
	);
}
add_action( 'wp_ajax_sss_migration_restore', 'sss_migration_ajax_restore' );

/**
 * Checks nonce and capability of a form post.
 *
 * @param string $action Nonce action.
 */
function sss_migration_post_guard( string $action ): void {
	check_admin_referer( $action );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Je hebt geen toestemming voor deze actie.', 'samen-slim-scouting-migration' ), 403 );
	}
}

/**
 * Back to the wizard with a message.
 *
 * @param string $message Message key.
 */
function sss_migration_back( string $message ): void {
	wp_safe_redirect( add_query_arg( 'sss-message', $message, sss_migration_page_url() ) );
	exit;
}

/**
 * Sends the backup as a JSON file. It is not stored on the server.
 */
function sss_migration_handle_download(): void {
	sss_migration_post_guard( 'sss_migration_download' );

	// admin-post.php does not turn off display_errors, so a notice of another
	// plugin may already be buffered; it must not end up in the file.
	while ( ob_get_level() > 0 ) {
		ob_end_clean();
	}

	nocache_headers();
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="sss-overstap-backup-' . gmdate( 'Y-m-d-His' ) . '.json"' );
	echo wp_json_encode( sss_migration_backup_export(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	exit;
}
add_action( 'admin_post_sss_migration_download', 'sss_migration_handle_download' );

/**
 * Reads a downloaded backup file back in.
 */
function sss_migration_handle_import(): void {
	sss_migration_post_guard( 'sss_migration_import' );

	// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nonce checked in sss_migration_post_guard(); the file is read as JSON and every field is validated in sss_migration_backup_import().
	$file = isset( $_FILES['backup'] ) && is_array( $_FILES['backup'] ) ? $_FILES['backup'] : null;
	if ( ! $file || UPLOAD_ERR_OK !== ( $file['error'] ?? UPLOAD_ERR_NO_FILE ) || ! is_uploaded_file( $file['tmp_name'] ) || $file['size'] > wp_max_upload_size() ) {
		sss_migration_back( 'import-failed' );
	}

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local uploaded file.
	$result = sss_migration_backup_import( (string) file_get_contents( $file['tmp_name'] ) );
	sss_migration_back( is_wp_error( $result ) ? 'import-' . $result->get_error_code() : 'imported' );
}
add_action( 'admin_post_sss_migration_import', 'sss_migration_handle_import' );

/**
 * Removes the backup.
 */
function sss_migration_handle_delete(): void {
	sss_migration_post_guard( 'sss_migration_delete' );
	sss_migration_delete_backup();
	sss_migration_back( 'deleted' );
}
add_action( 'admin_post_sss_migration_delete', 'sss_migration_handle_delete' );

/**
 * Message after a form post.
 */
function sss_migration_message(): string {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only selects a fixed message.
	$key      = isset( $_GET['sss-message'] ) ? sanitize_key( wp_unslash( $_GET['sss-message'] ) ) : '';
	$messages = array(
		'imported'              => __( 'De back-up is ingelezen. Je kunt nu stappen terugzetten.', 'samen-slim-scouting-migration' ),
		'deleted'               => __( 'De back-up is verwijderd. Terugzetten kan niet meer.', 'samen-slim-scouting-migration' ),
		'import-failed'         => __( 'Het bestand kon niet worden geüpload.', 'samen-slim-scouting-migration' ),
		'import-format'         => __( 'Dit is geen back-upbestand van deze plugin.', 'samen-slim-scouting-migration' ),
		'import-site'           => __( 'Dit back-upbestand hoort bij een andere site.', 'samen-slim-scouting-migration' ),
		'import-row'            => __( 'Het back-upbestand is beschadigd.', 'samen-slim-scouting-migration' ),
		'plugins-open'          => __( 'Niet alle stappen 1 tot en met 7 zijn uitgevoerd. Vink aan dat je de open stappen bewust overslaat, of voer ze eerst uit.', 'samen-slim-scouting-migration' ),
		'plugins-none'          => __( 'Er is geen plugin aangevinkt die de wizard kan opruimen.', 'samen-slim-scouting-migration' ),
		'plugins-backup'        => __( 'De back-up kon niet worden geschreven; er is niets gedeactiveerd.', 'samen-slim-scouting-migration' ),
		'plugins-deactivated'   => __( 'De aangevinkte plugins zijn gedeactiveerd. Controleer de site; met Deze stap terugzetten worden ze weer actief.', 'samen-slim-scouting-migration' ),
		'plugins-fs'            => __( 'De server vraagt FTP-gegevens om bestanden te verwijderen. De plugins blijven gedeactiveerd; verwijder ze via Plugins.', 'samen-slim-scouting-migration' ),
		'plugins-delete-failed' => __( 'Verwijderen is mislukt. De plugins blijven gedeactiveerd; verwijder ze via Plugins.', 'samen-slim-scouting-migration' ),
		'plugins-deleted'       => __( 'De aangevinkte plugins zijn verwijderd.', 'samen-slim-scouting-migration' ),
	);

	return $messages[ $key ] ?? '';
}

/**
 * A form that posts to admin-post.php with a nonce.
 *
 * @param string $action       Action and nonce name.
 * @param string $label        Button text.
 * @param string $button_class Button class.
 * @param string $confirm      Confirmation text, or empty.
 * @param string $extra        Extra fields (already escaped).
 */
function sss_migration_post_form( string $action, string $label, string $button_class = 'button', string $confirm = '', string $extra = '' ): void {
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" class="sss-migration-inline"<?php echo '' !== $confirm ? ' data-confirm="' . esc_attr( $confirm ) . '"' : ''; ?>>
		<input type="hidden" name="action" value="<?php echo esc_attr( $action ); ?>">
		<?php wp_nonce_field( $action ); ?>
		<?php echo $extra; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the caller. ?>
		<button type="submit" class="<?php echo esc_attr( $button_class ); ?>"><?php echo esc_html( $label ); ?></button>
	</form>
	<?php
}

/**
 * Prints the wizard.
 */
function sss_migration_render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$scan    = sss_migration_scan();
	$state   = sss_migration_state();
	$backup  = sss_migration_backup_summary();
	$message = sss_migration_message();
	$counts  = $scan['counts'];

	require __DIR__ . '/view-page.php';
}

/**
 * Prints the stored result of a step (the same layout as admin.js).
 *
 * @param array<string, mixed> $result Result.
 */
function sss_migration_render_result( array $result ): void {
	echo '<p><strong>' . esc_html__( 'Om te zetten of omgezet', 'samen-slim-scouting-migration' ) . ':</strong> ' . esc_html( (string) $result['changed'] );
	if ( $result['skipped'] ) {
		echo ' · <strong>' . esc_html__( 'Overgeslagen', 'samen-slim-scouting-migration' ) . ':</strong> ' . esc_html( (string) $result['skipped'] );
	}
	echo '</p>';
	if ( $result['items'] ) {
		echo '<ul class="sss-migration-items">';
		foreach ( $result['items'] as $item ) {
			echo '<li>' . esc_html( $item ) . '</li>';
		}
		echo '</ul>';
	}
	if ( $result['warnings'] ) {
		echo '<p><strong>' . esc_html__( 'Let op', 'samen-slim-scouting-migration' ) . ':</strong></p><ul class="sss-migration-warnings">';
		foreach ( $result['warnings'] as $warning ) {
			echo '<li>' . esc_html( $warning ) . '</li>';
		}
		echo '</ul>';
	}
}
