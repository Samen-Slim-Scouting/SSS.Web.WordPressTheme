<?php
/**
 * Search form of the page template "Pagina met zoekformulier".
 *
 * Markup: docs/expected-markup/11-page-search.html.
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
<div id="container-search-form">
	<form method="get" id="frm-search" name="frm-search" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search">
		<span id="frm-search-icon">
			<i class="fa fa-search" aria-hidden="true"></i>
		</span>
		<input type="text" name="s" id="s" placeholder="<?php esc_attr_e( 'typ je zoekwoord ...', 'samen-slim-scouting' ); ?>" value="<?php echo esc_attr( get_search_query( false ) ); ?>" aria-label="<?php esc_attr_e( 'Zoekwoord', 'samen-slim-scouting' ); ?>" />
		<button type="submit" id="frm-search-button" title="<?php esc_attr_e( 'doorzoek de website', 'samen-slim-scouting' ); ?>"><?php esc_html_e( 'vind', 'samen-slim-scouting' ); ?></button>
	</form>
</div>
