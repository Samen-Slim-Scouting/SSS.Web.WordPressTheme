<?php
/**
 * The wizard page. Included by sss_migration_render_page().
 *
 * @package   Samen_Slim_Scouting_Migration
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 *
 * @var array  $scan    Result of sss_migration_scan().
 * @var array  $state   Result of sss_migration_state().
 * @var array  $backup  Result of sss_migration_backup_summary().
 * @var string $message Message after a form post.
 * @var array  $counts  Counts of step 0.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_yes_no = static fn( bool $value ) => $value ? __( 'ja', 'samen-slim-scouting-migration' ) : __( 'nee', 'samen-slim-scouting-migration' );
$sss_old    = sss_migration_old_theme();
?>
<div class="wrap sss-migration">
	<h1><?php esc_html_e( 'Overstappen van scoutingnl 2020', 'samen-slim-scouting-migration' ); ?></h1>
	<p class="sss-migration-lead"><?php esc_html_e( 'Deze wizard zet de instellingen en inhoud van het thema scoutingnl 2020 over naar Samen Slim Scouting. Bekijk per stap eerst het voorbeeld; daarna voer je de stap uit. Vóór elke wijziging bewaart de wizard de oude waarden, zodat je elke stap kunt terugzetten.', 'samen-slim-scouting-migration' ); ?></p>

	<?php if ( '' !== $message ) : ?>
		<div class="notice notice-info"><p><?php echo esc_html( $message ); ?></p></div>
	<?php endif; ?>

	<?php if ( ! $scan['newTheme'] ) : ?>
		<div class="notice notice-error"><p><?php esc_html_e( 'Activeer eerst het thema Samen Slim Scouting. Zolang een ander thema actief is, voert de wizard geen stappen uit.', 'samen-slim-scouting-migration' ); ?></p></div>
	<?php endif; ?>
	<?php if ( $scan['multisite'] ) : ?>
		<div class="notice notice-warning"><p><?php esc_html_e( 'Dit is een multisite: de wizard zet alleen deze site om.', 'samen-slim-scouting-migration' ); ?></p></div>
	<?php endif; ?>

	<div class="sss-migration-card">
		<h2><?php esc_html_e( 'Stap 0: wat er op deze site staat', 'samen-slim-scouting-migration' ); ?></h2>
		<table class="widefat striped sss-migration-scan">
			<tbody>
				<tr><th><?php esc_html_e( 'Oude thema', 'samen-slim-scouting-migration' ); ?></th><td><?php echo esc_html( '' !== $scan['oldTheme'] ? $scan['oldTheme'] : ( '' !== $scan['oldFolder'] ? $scan['oldFolder'] . ' (' . __( 'niet meer geïnstalleerd', 'samen-slim-scouting-migration' ) . ')' : __( 'niet gevonden', 'samen-slim-scouting-migration' ) ) ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Samen Slim Scouting actief', 'samen-slim-scouting-migration' ); ?></th><td><?php echo esc_html( $sss_yes_no( $scan['newTheme'] ) ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Instellingen van "Site Settings" (ACF-opties)', 'samen-slim-scouting-migration' ); ?></th><td><?php echo esc_html( (string) $counts['settings'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Menulocaties met een menu', 'samen-slim-scouting-migration' ); ?></th><td><?php echo esc_html( (string) $scan['menus'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Extra CSS in het oude thema', 'samen-slim-scouting-migration' ); ?></th><td><?php echo esc_html( $sss_yes_no( $scan['css'] ) ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Pagina’s met een template van het oude thema', 'samen-slim-scouting-migration' ); ?></th><td><?php echo esc_html( (string) $counts['templates'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Pagina’s en berichten met een banner', 'samen-slim-scouting-migration' ); ?></th><td><?php echo esc_html( (string) $counts['banners'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Pagina’s met een slider', 'samen-slim-scouting-migration' ); ?></th><td><?php echo esc_html( (string) $counts['sliders'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Kalenderitems van het oude thema', 'samen-slim-scouting-migration' ); ?></th><td><?php echo esc_html( (string) $counts['events'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Pagina’s, berichten en herbruikbare blokken met oude blokken', 'samen-slim-scouting-migration' ); ?></th><td><?php echo esc_html( (string) $counts['blocks'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Widgets van het oude thema of de kalenderwidget', 'samen-slim-scouting-migration' ); ?></th><td><?php echo esc_html( (string) $scan['widgets'] ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Plugins van het oude thema', 'samen-slim-scouting-migration' ); ?></th><td><?php echo esc_html( $scan['plugins'] ? implode( ', ', $scan['plugins'] ) : '—' ); ?></td></tr>
			</tbody>
		</table>
		<p class="sss-migration-advice">
			<label><input type="checkbox" class="sss-migration-own-backup"> <?php esc_html_e( 'Ik heb ook een eigen, volledige back-up van de site gemaakt (aangeraden, bijvoorbeeld via de hostingpartij). De back-up van de wizard bevat alleen wat de wizard wijzigt.', 'samen-slim-scouting-migration' ); ?></label>
		</p>
	</div>

	<div class="sss-migration-card">
		<h2><?php esc_html_e( 'Back-up van de wizard', 'samen-slim-scouting-migration' ); ?></h2>
		<p>
			<?php
			if ( $backup['rows'] ) {
				echo esc_html(
					sprintf(
						/* translators: 1: number of stored values, 2: size, for example 12 KB. */
						_n( 'De back-up bevat %1$d bewaarde waarde (%2$s).', 'De back-up bevat %1$d bewaarde waarden (%2$s).', $backup['rows'], 'samen-slim-scouting-migration' ),
						$backup['rows'],
						size_format( $backup['bytes'], 1 )
					)
				);
			} else {
				esc_html_e( 'De back-up is leeg. Hij vult zich vanzelf zodra je een stap uitvoert.', 'samen-slim-scouting-migration' );
			}
			?>
		</p>
		<div class="sss-migration-actions">
			<?php
			if ( $backup['rows'] ) {
				sss_migration_post_form( 'sss_migration_download', __( 'Back-up downloaden', 'samen-slim-scouting-migration' ) );
			}
			sss_migration_post_form(
				'sss_migration_import',
				__( 'Back-up terugzetten uit bestand', 'samen-slim-scouting-migration' ),
				'button',
				__( 'De huidige back-up van de wizard wordt vervangen door het bestand. Doorgaan?', 'samen-slim-scouting-migration' ),
				'<input type="file" name="backup" accept=".json,application/json" required>'
			);
			if ( $backup['rows'] ) {
				?>
				<button type="button" class="button sss-migration-restore" data-step="all"><?php esc_html_e( 'Alles terugzetten', 'samen-slim-scouting-migration' ); ?></button>
				<?php
				sss_migration_post_form( 'sss_migration_delete', __( 'Back-up verwijderen', 'samen-slim-scouting-migration' ), 'button button-link-delete', __( 'Na verwijderen kan de wizard niets meer terugzetten. Download de back-up eerst als je hem wilt bewaren. Doorgaan?', 'samen-slim-scouting-migration' ) );
			}
			?>
		</div>
		<div class="sss-migration-output" data-for="all" aria-live="polite"></div>
		<?php if ( $sss_old && ! empty( $state['steps'] ) && ! $backup['rows'] && array_filter( $state['steps'], static fn( $s ) => 'restored' === $s['status'] ) ) : ?>
			<p>
				<?php esc_html_e( 'Alles is teruggezet. Wil je terug naar het oude thema, activeer het dan; ACF Pro en Timber moeten daarvoor actief zijn.', 'samen-slim-scouting-migration' ); ?>
				<a href="<?php echo esc_url( admin_url( 'themes.php?search=' . rawurlencode( SSS_MIGRATION_OLD_THEME_NAME ) ) ); ?>"><?php esc_html_e( 'Naar Thema’s', 'samen-slim-scouting-migration' ); ?></a>
			</p>
		<?php endif; ?>
	</div>

	<?php foreach ( sss_migration_steps() as $sss_id => $sss_step ) : ?>
		<?php
		$sss_done      = $state['steps'][ $sss_id ] ?? null;
		$sss_available = '' !== $sss_step['callback'] || 'plugins' === $sss_id;
		$sss_has_rows  = ! empty( $backup['steps'][ $sss_id ] );
		?>
		<div class="sss-migration-card sss-migration-step<?php echo $sss_available ? '' : ' is-later'; ?>" data-step="<?php echo esc_attr( $sss_id ); ?>">
			<h2>
				<?php
				/* translators: 1: step number, 2: step title. */
				echo esc_html( sprintf( __( 'Stap %1$d: %2$s', 'samen-slim-scouting-migration' ), $sss_step['number'], $sss_step['title'] ) );
				?>
				<?php if ( $sss_done ) : ?>
					<span class="sss-migration-badge is-<?php echo esc_attr( $sss_done['status'] ); ?>">
						<?php
						echo esc_html(
							'done' === $sss_done['status']
								/* translators: %s: date and time. */
								? sprintf( __( 'uitgevoerd op %s', 'samen-slim-scouting-migration' ), $sss_done['time'] )
								/* translators: %s: date and time. */
								: sprintf( __( 'teruggezet op %s', 'samen-slim-scouting-migration' ), $sss_done['time'] )
						);
						?>
					</span>
				<?php endif; ?>
			</h2>
			<p><?php echo esc_html( $sss_step['description'] ); ?></p>
			<?php if ( 'plugins' === $sss_id ) : ?>
				<?php require __DIR__ . '/view-plugins.php'; ?>
			<?php elseif ( $sss_available ) : ?>
				<?php if ( ! in_array( $sss_id, array( 'templates', 'blocks', 'widgets', 'other' ), true ) ) : ?>
					<p><label><input type="checkbox" class="sss-migration-overwrite"> <?php esc_html_e( 'Ook overschrijven wat in het nieuwe thema al is ingesteld', 'samen-slim-scouting-migration' ); ?></label></p>
				<?php endif; ?>
				<div class="sss-migration-actions">
					<button type="button" class="button sss-migration-preview"><?php esc_html_e( 'Voorbeeld', 'samen-slim-scouting-migration' ); ?></button>
					<button type="button" class="button button-primary sss-migration-run"><?php esc_html_e( 'Uitvoeren', 'samen-slim-scouting-migration' ); ?></button>
					<?php if ( $sss_has_rows ) : ?>
						<button type="button" class="button sss-migration-restore" data-step="<?php echo esc_attr( $sss_id ); ?>"><?php esc_html_e( 'Deze stap terugzetten', 'samen-slim-scouting-migration' ); ?></button>
					<?php endif; ?>
				</div>
				<div class="sss-migration-output" data-for="<?php echo esc_attr( $sss_id ); ?>" aria-live="polite">
					<?php if ( $sss_done && 'done' === $sss_done['status'] ) : ?>
						<?php sss_migration_render_result( $sss_done['result'] ); ?>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</div>
<?php
