<?php
/**
 * Menu walker that writes the main menu markup of the original theme:
 * level 1 as li.nav-item with div.menu-label, level 2 in div.sub-menu,
 * level 3 as a nested ul. See docs/expected-markup/04-menu-all-levels.html.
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
 * Walker for the main menu.
 */
class SSS_Menu_Walker extends Walker_Nav_Menu {

	/**
	 * ID of the last item per depth, used for data-id on sub lists.
	 *
	 * @var array<int, int>
	 */
	private array $last_item_id = array();

	/**
	 * Starts a sub list.
	 *
	 * @param string   $output Output, passed by reference.
	 * @param int      $depth  Depth of the parent item.
	 * @param stdClass $args   wp_nav_menu() arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$parent_id = $this->last_item_id[ $depth ] ?? 0;
		$open_ul   = '<ul data-id="' . esc_attr( (string) $parent_id ) . '" class="">';

		$output .= 0 === $depth ? '<div class="sub-menu">' . $open_ul : $open_ul;
	}

	/**
	 * Ends a sub list.
	 *
	 * @param string   $output Output, passed by reference.
	 * @param int      $depth  Depth of the parent item.
	 * @param stdClass $args   wp_nav_menu() arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= 0 === $depth ? '</ul></div>' : '</ul>';
	}

	/**
	 * Starts a menu item.
	 *
	 * @param string   $output            Output, passed by reference.
	 * @param WP_Post  $data_object       Menu item.
	 * @param int      $depth             Depth of the item.
	 * @param stdClass $args              wp_nav_menu() arguments.
	 * @param int      $current_object_id Current object ID (unused).
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item_id = (int) $data_object->ID;

		$this->last_item_id[ $depth ] = $item_id;

		$classes   = empty( $data_object->classes ) ? array() : (array) $data_object->classes;
		$classes[] = 'menu-item-' . $item_id;

		/** This filter is documented in wp-includes/class-walker-nav-menu.php */
		$classes = apply_filters( 'nav_menu_css_class', array_filter( $classes ), $data_object, $args, $depth );
		$classes = implode( ' ', array_map( 'sanitize_html_class', (array) $classes ) );

		/** This filter is documented in wp-includes/post-template.php */
		$title = apply_filters( 'the_title', $data_object->title, $item_id );
		$url   = is_string( $data_object->url ) ? $data_object->url : '';

		if ( 0 === $depth ) {
			$output .= '<li data-id="' . esc_attr( (string) $item_id ) . '" class="nav-item ' . esc_attr( $classes ) . '">';
			$output .= '<a class="nav-link" href="' . esc_url( $url ) . '">';
			$output .= '<div class="menu-label">' . wp_kses_post( $title ) . '</div>';
			$output .= '</a>';
			return;
		}

		$output .= '<li class="' . esc_attr( $classes ) . '">';
		$output .= '<a class="nav-link" title="' . esc_attr( wp_strip_all_tags( $title ) ) . '" href="' . esc_url( $url ) . '">' . wp_kses_post( $title ) . '</a>';
	}

	/**
	 * Ends a menu item.
	 *
	 * @param string   $output      Output, passed by reference.
	 * @param WP_Post  $data_object Menu item.
	 * @param int      $depth       Depth of the item.
	 * @param stdClass $args        wp_nav_menu() arguments.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		// The line break matters: the top-level items are inline-block, and the
		// original theme had whitespace between them.
		$output .= "</li>\n";
	}
}
