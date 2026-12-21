<?php
/**
 * Theme supports, menus, widget areas and small front-end adjustments.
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
 * Registers theme supports and menu locations.
 */
function sss_setup(): void {
	load_theme_textdomain( 'samen-slim-scouting', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-background' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	add_post_type_support( 'page', 'excerpt' );

	register_nav_menus(
		array(
			'main-menu'   => __( 'Hoofdnavigatie', 'samen-slim-scouting' ),
			// Registered like in the original theme, but not shown anywhere.
			'footer-menu' => __( 'Footernavigatie', 'samen-slim-scouting' ),
		)
	);
}
add_action( 'after_setup_theme', 'sss_setup' );

/**
 * Registers the sidebar and footer widget areas, with the same wrappers as
 * the original theme.
 */
function sss_widgets_init(): void {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar-widgets', 'samen-slim-scouting' ),
			'id'            => 'sidebar-widgetarea',
			'description'   => __( 'Widgets naast de inhoud op pagina’s met de template "Pagina met sidebar".', 'samen-slim-scouting' ),
			'before_widget' => '<div id="%1$s" class="widget sidebar">',
			'after_widget'  => '</div>',
			'before_title'  => '',
			'after_title'   => '',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer-widgets', 'samen-slim-scouting' ),
			'id'            => 'footer-widgetarea',
			'description'   => __( 'Widgets in de rechterkolom van de footer.', 'samen-slim-scouting' ),
			'before_widget' => '<div class="widget footer">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3>',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'sss_widgets_init' );

/**
 * Removes links and scripts from the head, like the original theme did.
 */
function sss_clean_head(): void {
	remove_action( 'wp_head', 'feed_links_extra', 3 );
	remove_action( 'wp_head', 'feed_links', 2 );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'index_rel_link' );
	remove_action( 'wp_head', 'parent_post_rel_link', 10 );
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );

	// Emoji: the detection script loads images from s.w.org.
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	// WordPress keeps the deprecated print_emoji_styles() hooked for old
	// code and only unhooks it in wp_enqueue_emoji_styles(), which is removed
	// above. Unhook it too, or it runs and logs a deprecation notice.
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'sss_clean_head' );

// XML-RPC off and no admin bar on the front end, like the original theme.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'show_admin_bar', '__return_false' );

/**
 * Turns off the [gallery] shortcode, like the original theme.
 */
function sss_disable_gallery_shortcode(): void {
	remove_shortcode( 'gallery' );
	add_shortcode( 'gallery', '__return_empty_string' );
}
add_action( 'init', 'sss_disable_gallery_shortcode', 20 );

/**
 * Wraps embeds in a span with the provider as class (span.youtube,
 * span.vimeo), which the CSS turns into a 16:9 box.
 *
 * @param string|false $html Embed HTML.
 * @param string       $url  Embedded URL.
 * @return string|false
 */
function sss_wrap_embed( $html, $url ) {
	if ( ! is_string( $html ) || '' === $html ) {
		return $html;
	}

	$classes = array();
	if ( str_contains( $url, 'vimeo.com' ) ) {
		$classes[] = 'vimeo';
	}
	if ( str_contains( $url, 'youtube.com' ) || str_contains( $url, 'youtu.be' ) ) {
		$classes[] = 'youtube';
	}

	return '<span class="' . esc_attr( implode( ' ', $classes ) ) . '">' . $html . '</span>';
}
add_filter( 'embed_oembed_html', 'sss_wrap_embed', 99, 2 );

/**
 * Allows SVG uploads only for users who may post unfiltered HTML (on a
 * single site: administrators and editors), because an SVG can contain
 * scripts.
 *
 * @param array<string, string> $mimes Allowed mime types.
 * @return array<string, string>
 */
function sss_upload_mimes( array $mimes ): array {
	if ( current_user_can( 'unfiltered_html' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}

	return $mimes;
}
add_filter( 'upload_mimes', 'sss_upload_mimes' );

/**
 * Adds the colour classes, and on single posts and pages the category and
 * slug classes, like the original theme.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function sss_body_class( array $classes ): array {
	$classes[] = sss_get_setting( 'primaryColor' );
	$classes[] = sss_get_setting( 'supportColor' );
	$classes[] = 'custom-background';

	if ( is_singular() ) {
		foreach ( get_the_category() as $category ) {
			$classes[] = 'cat-' . $category->slug;
		}

		$post = get_queried_object();
		if ( $post instanceof WP_Post && '' !== $post->post_name ) {
			$classes[] = 'p-' . $post->post_name;
		}
	}

	return array_values( array_unique( array_map( 'sanitize_html_class', $classes ) ) );
}
add_filter( 'body_class', 'sss_body_class' );

/**
 * Drops the "Category:" style prefix from archive titles; the original
 * theme shows only the name.
 */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
