<?php
/**
 * Step 9 in the wizard: the plugins with their advice and checks, and the
 * forms to deactivate and to delete them. Included by view-page.php.
 *
 * @package   Samen_Slim_Scouting_Migration
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 *
 * @var array|null $sss_done     State of the step.
 * @var bool       $sss_has_rows Whether the backup has rows of the step.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sss_rows = sss_migration_plugin_rows();
$sss_open = sss_migration_open_steps();
?>
<?php if ( ! $sss_rows ) : ?>
	<p><?php esc_html_e( 'Er staat geen plugin van het oude thema op deze site.', 'samen-slim-scouting-migration' ); ?></p>
<?php else : ?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="sss-migration-plugins">
		<?php wp_nonce_field( 'sss_migration_plugins' ); ?>
		<table class="widefat striped">
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Opruimen', 'samen-slim-scouting-migration' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Plugin', 'samen-slim-scouting-migration' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Advies', 'samen-slim-scouting-migration' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $sss_rows as $sss_row ) : ?>
					<tr>
						<td>
							<?php if ( $sss_row['remove'] && ! $sss_row['blocked'] ) : ?>
								<input type="checkbox" name="plugins[]" value="<?php echo esc_attr( $sss_row['file'] ); ?>" aria-label="<?php echo esc_attr( $sss_row['name'] ); ?>">
							<?php else : ?>
								—
							<?php endif; ?>
						</td>
						<td>
							<strong><?php echo esc_html( $sss_row['name'] ); ?></strong><br>
							<?php echo esc_html( $sss_row['active'] ? __( 'actief', 'samen-slim-scouting-migration' ) : __( 'niet actief', 'samen-slim-scouting-migration' ) ); ?>
						</td>
						<td>
							<?php echo esc_html( $sss_row['advice'] ); ?>
							<?php foreach ( $sss_row['blocked'] as $sss_reason ) : ?>
								<br><strong><?php esc_html_e( 'Kan nu niet weg:', 'samen-slim-scouting-migration' ); ?></strong> <?php echo esc_html( $sss_reason ); ?>
							<?php endforeach; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<?php if ( $sss_open ) : ?>
			<p>
				<?php esc_html_e( 'Deze stappen zijn nog niet uitgevoerd:', 'samen-slim-scouting-migration' ); ?>
				<?php echo esc_html( implode( '; ', $sss_open ) ); ?>
			</p>
			<p><label><input type="checkbox" name="skip_open" value="1"> <?php esc_html_e( 'Ik sla deze stappen bewust over.', 'samen-slim-scouting-migration' ); ?></label></p>
		<?php endif; ?>

		<div class="sss-migration-actions">
			<button type="submit" name="action" value="sss_migration_plugins_deactivate" class="button button-primary" data-confirm="<?php esc_attr_e( 'De aangevinkte actieve plugins deactiveren? De wizard bewaart welke plugins actief waren, zodat je ze met Deze stap terugzetten weer activeert.', 'samen-slim-scouting-migration' ); ?>"><?php esc_html_e( 'Deactiveren', 'samen-slim-scouting-migration' ); ?></button>
			<button type="submit" name="action" value="sss_migration_plugins_delete" class="button button-link-delete" data-confirm="<?php esc_attr_e( 'De aangevinkte plugins die niet actief zijn, definitief verwijderen? Na verwijderen kan de wizard deze plugins niet terugzetten; je moet ze dan zelf opnieuw installeren (ACF Pro met je eigen licentie). Doe dit pas als je de site een tijdje hebt gecontroleerd.', 'samen-slim-scouting-migration' ); ?>"><?php esc_html_e( 'Definitief verwijderen', 'samen-slim-scouting-migration' ); ?></button>
			<?php if ( $sss_has_rows ) : ?>
				<button type="button" class="button sss-migration-restore" data-step="plugins"><?php esc_html_e( 'Deze stap terugzetten', 'samen-slim-scouting-migration' ); ?></button>
			<?php endif; ?>
		</div>
		<p class="description"><?php esc_html_e( 'Definitief verwijderen werkt alleen voor plugins die niet actief zijn. De gegevens van de plugins in de database blijven staan.', 'samen-slim-scouting-migration' ); ?></p>
	</form>
<?php endif; ?>
<div class="sss-migration-output" data-for="plugins" aria-live="polite">
	<?php if ( $sss_done && 'done' === $sss_done['status'] ) : ?>
		<?php sss_migration_render_result( $sss_done['result'] ); ?>
	<?php endif; ?>
</div>
