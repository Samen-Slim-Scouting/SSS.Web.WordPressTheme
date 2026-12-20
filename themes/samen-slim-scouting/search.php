<?php
/**
 * Search results.
 *
 * Markup: docs/expected-markup/15-search.html and 15b-search-none.html. Paging comes before the results, like in the original theme.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_query;

$sss_found = isset( $wp_query->found_posts ) ? (int) $wp_query->found_posts : 0;

get_header();
sss_paging();
?>
<div id="container-page" class="search-results-page">
	<?php if ( $sss_found > 0 ) : ?>
		<div class="container no-padding">
			<h1>
				<?php
				echo esc_html(
					sprintf(
						/* translators: 1: number of results, 2: search term. */
						_n( '%1$s zoekresultaat voor ‘%2$s’', '%1$s zoekresultaten voor ‘%2$s’', $sss_found, 'samen-slim-scouting' ),
						number_format_i18n( $sss_found ),
						get_search_query( false )
					)
				);
				?>
			</h1>
		</div>
		<div class="container no-padding">
			<div class="search-results">
				<?php
				$sss_count = 0;
				while ( have_posts() ) :
					the_post();
					++$sss_count;
					get_template_part( 'template-parts/search-item', null, array( 'odd' => 1 === $sss_count % 2 ) );
				endwhile;
				?>
			</div>
		</div>
	<?php else : ?>
		<div class="container no-padding">
			<h1>
				<?php
				echo esc_html(
					sprintf(
						/* translators: %s: search term. */
						__( 'Helaas! We hebben niks gevonden dat past bij ‘%s’', 'samen-slim-scouting' ),
						get_search_query( false )
					)
				);
				?>
			</h1>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
