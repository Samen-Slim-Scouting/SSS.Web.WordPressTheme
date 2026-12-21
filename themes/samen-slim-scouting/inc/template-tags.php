<?php
/**
 * Small helpers for the templates. Templates only print; data is fetched
 * and checked here.
 *
 * @package   Samen_Slim_Scouting
 * @author    Samen Slim Scouting
 * @copyright 2026 Samen Slim Scouting B.V.
 * @license   GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prints the doctype and the opening html tag.
 *
 * In the temporary display mode "compatibel" an <html> tag comes before
 * the doctype, like in scoutingnl 2020, so the browser renders in quirks
 * mode. See docs/quirks-mode-notes.md.
 */
function sss_document_start(): void {
	if ( 'compatibel' === sss_get_setting( 'displayMode' ) ) {
		echo "<html>\n";
	}

	echo "<!DOCTYPE html>\n";
	echo '<html ';
	language_attributes();
	echo ">\n";
}

/**
 * Returns the menu type, always a valid value.
 */
function sss_menu_type(): string {
	return (string) sss_get_setting( 'menuType' );
}

/**
 * Prints the logo link: the logo image from the settings, or the site
 * title as text when no logo is set.
 */
function sss_logo(): void {
	$name        = get_bloginfo( 'name' );
	$description = get_bloginfo( 'description' );
	$title       = trim( $name . ' ' . $description );
	$image       = wp_get_attachment_image_src( (int) sss_get_setting( 'logo' ), 'full' );

	echo '<a title="' . esc_attr( $title ) . '" href="' . esc_url( home_url( '/' ) ) . '">';

	if ( is_array( $image ) && ! empty( $image[0] ) ) {
		printf(
			'<img alt="%1$s" class="img-fluid" src="%2$s"%3$s />',
			esc_attr( $name ),
			esc_url( $image[0] ),
			! empty( $image[1] ) && ! empty( $image[2] ) ? ' width="' . esc_attr( (string) $image[1] ) . '" height="' . esc_attr( (string) $image[2] ) . '"' : ''
		);
	} else {
		echo '<span class="site-title">' . esc_html( $name ) . '</span>';
	}

	echo '</a>';
}

/**
 * Returns the class of #container-logo: has-bg or no-bg. Only used with
 * the menu type menu-top, like in the original theme.
 */
function sss_logo_background_class(): string {
	return sss_get_setting( 'showLogoBackground' ) ? 'has-bg' : 'no-bg';
}

/**
 * Prints the items of the main menu location, without the ul.
 */
function sss_main_menu_items(): void {
	if ( ! has_nav_menu( 'main-menu' ) ) {
		return;
	}

	wp_nav_menu(
		array(
			'theme_location' => 'main-menu',
			'container'      => false,
			'items_wrap'     => '%3$s',
			'depth'          => 3,
			'fallback_cb'    => false,
			'walker'         => new SSS_Menu_Walker(),
		)
	);
}

/**
 * Prints the notification item, which is always the first menu item. With
 * a text and a link it shows both; otherwise an empty placeholder, like in
 * the original theme.
 */
function sss_menu_notification(): void {
	$text = (string) sss_get_setting( 'notificationText' );
	$link = sss_post_link( (int) sss_get_setting( 'notificationLink' ) );

	echo '<li class="nav-item notify">';

	if ( '' !== $text && '' !== $link ) {
		echo '<a class="nav-link" href="' . esc_url( $link ) . '">';
		echo '<div class="menu-label" title=""><span>' . esc_html( $text ) . '</span><i class="fas fa-exclamation-triangle" aria-hidden="true"></i></div>';
		echo '</a>';
	} else {
		echo '<div class="nav-link">&nbsp;</div>';
	}

	echo "</li>\n";
}

/**
 * Returns the extra menu items (phone, e-mail, search) that are switched
 * on and have a value, in that order.
 *
 * @return array<int, array{url: string, label: string, icon: string}>
 */
function sss_menu_extras(): array {
	$extras = array();

	$phone = (string) sss_get_setting( 'phoneNumber' );
	if ( sss_get_setting( 'showPhoneIcon' ) && '' !== $phone ) {
		$extras[] = array(
			'url'   => 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ),
			'label' => __( 'Bel ons', 'samen-slim-scouting' ),
			'icon'  => 'fas fa-phone',
		);
	}

	$mail = (string) sss_get_setting( 'mailAddress' );
	if ( sss_get_setting( 'showMailIcon' ) && is_email( $mail ) ) {
		$extras[] = array(
			'url'   => 'mailto:' . $mail,
			'label' => __( 'Stuur een e-mail', 'samen-slim-scouting' ),
			'icon'  => 'fas fa-envelope',
		);
	}

	$search = sss_post_link( (int) sss_get_setting( 'searchPage' ) );
	if ( sss_get_setting( 'showSearchIcon' ) && '' !== $search ) {
		$extras[] = array(
			'url'   => $search,
			'label' => __( 'Zoeken', 'samen-slim-scouting' ),
			'icon'  => 'fas fa-search',
		);
	}

	return $extras;
}

/**
 * Returns the permalink of a published post or page, or an empty string.
 *
 * @param int $post_id Post ID.
 */
function sss_post_link( int $post_id ): string {
	if ( $post_id <= 0 || 'publish' !== get_post_status( $post_id ) ) {
		return '';
	}

	$link = get_permalink( $post_id );

	return is_string( $link ) ? $link : '';
}

/**
 * Returns the class of #main: empty on the front page, otherwise
 * no-banner. The banner (has-banner) follows in phase 2.
 */
function sss_main_class(): string {
	return is_front_page() ? '' : 'no-banner';
}

/**
 * Returns a plain text summary of the current post's content, trimmed to a
 * number of words, like the original theme (which used the content, not
 * the excerpt).
 *
 * @param int $words Number of words.
 */
function sss_content_summary( int $words ): string {
	$content = strip_shortcodes( (string) get_the_content() );

	return wp_trim_words( $content, $words, ' ... ' );
}

/**
 * Prints the paging links of the main query, in the markup of the
 * original theme. Prints nothing when there is only one page.
 */
function sss_paging(): void {
	global $wp_query;

	$total   = isset( $wp_query->max_num_pages ) ? (int) $wp_query->max_num_pages : 1;
	$current = max( 1, (int) get_query_var( 'paged' ) );

	if ( $total <= 1 ) {
		return;
	}

	$links = paginate_links(
		array(
			'total'     => $total,
			'current'   => $current,
			'prev_next' => false,
			'type'      => 'array',
		)
	);

	if ( ! is_array( $links ) ) {
		return;
	}

	echo '<div class="paging">';

	if ( $current > 1 ) {
		echo '<a href="' . esc_url( get_pagenum_link( $current - 1 ) ) . '" class="previous">' . esc_html__( 'vorige', 'samen-slim-scouting' ) . '</a>';
	}

	echo '<ul class="pages">';
	foreach ( $links as $link ) {
		// paginate_links() returns escaped HTML; only a class is added.
		echo '<li>' . str_replace( 'class="page-numbers', 'class="page-number page-numbers', $link ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</ul>';

	if ( $current < $total ) {
		echo '<a href="' . esc_url( get_pagenum_link( $current + 1 ) ) . '" class="next">' . esc_html__( 'volgende', 'samen-slim-scouting' ) . '</a>';
	}

	echo '</div>';
}

/**
 * Returns the page chosen for the 404 page, if it is published.
 */
function sss_not_found_page(): ?WP_Post {
	$page_id = (int) sss_get_setting( 'notFoundPage' );
	if ( $page_id <= 0 ) {
		return null;
	}

	$page = get_post( $page_id );

	return $page instanceof WP_Post && 'page' === $page->post_type && 'publish' === $page->post_status ? $page : null;
}

/**
 * Returns the social media links from the settings.
 *
 * @return array<int, array{name: string, icon: string, url: string}>
 */
function sss_social_links(): array {
	$links = sss_get_setting( 'socialLinks' );

	return is_array( $links ) ? $links : array();
}

/**
 * Returns the brand line of the footer, or null when it is switched off.
 * Text and link can be changed with the filter sss_footer_credit.
 *
 * @return array{text: string, url: string}|null
 */
function sss_footer_credit(): ?array {
	if ( ! sss_get_setting( 'footerCredit' ) ) {
		return null;
	}

	$credit = apply_filters(
		'sss_footer_credit',
		array(
			'text' => __( 'Thema door Samen Slim Scouting', 'samen-slim-scouting' ),
			'url'  => 'https://samenslimscouting.nl',
		)
	);

	if ( ! is_array( $credit ) || empty( $credit['text'] ) || ! is_string( $credit['text'] ) ) {
		return null;
	}

	return array(
		'text' => $credit['text'],
		'url'  => isset( $credit['url'] ) && is_string( $credit['url'] ) ? $credit['url'] : '',
	);
}
