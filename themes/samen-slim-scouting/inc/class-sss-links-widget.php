<?php
/**
 * Widget "Pagina's en berichten": a title, a subtitle and links to chosen
 * pages and posts, in order. Markup: docs/expected-markup/25-widgets.html.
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
 * Links widget.
 */
class SSS_Links_Widget extends WP_Widget {

	/**
	 * Most links in one widget.
	 */
	const MAX_ITEMS = 20;

	/**
	 * Empty rows below the chosen links in the form.
	 */
	const EMPTY_ROWS = 3;

	/**
	 * Registers the widget.
	 */
	public function __construct() {
		parent::__construct(
			'sss_links',
			__( "Pagina's en berichten", 'samen-slim-scouting' ),
			array(
				'description'                 => __( 'Een lijst met links naar gekozen pagina’s en berichten, met een subtitel.', 'samen-slim-scouting' ),
				'customize_selective_refresh' => true,
			)
		);
	}

	/**
	 * Cleans the settings of the widget.
	 *
	 * @param mixed $instance Raw settings.
	 * @return array{title: string, subtitle: string, items: array<int, int>}
	 */
	private function clean( $instance ): array {
		$instance = is_array( $instance ) ? $instance : array();
		$items    = isset( $instance['items'] ) && is_array( $instance['items'] ) ? $instance['items'] : array();
		$items    = array_values( array_filter( array_map( 'absint', $items ) ) );

		return array(
			'title'    => isset( $instance['title'] ) && is_scalar( $instance['title'] ) ? sanitize_text_field( (string) $instance['title'] ) : '',
			'subtitle' => isset( $instance['subtitle'] ) && is_scalar( $instance['subtitle'] ) ? sanitize_text_field( (string) $instance['subtitle'] ) : '',
			'items'    => array_slice( $items, 0, self::MAX_ITEMS ),
		);
	}

	/**
	 * Prints the widget.
	 *
	 * @param array $args     Widget area arguments.
	 * @param array $instance Settings.
	 */
	public function widget( $args, $instance ) {
		$instance = $this->clean( $instance );
		/** This filter is documented in wp-includes/widgets/class-wp-widget-pages.php */
		$title = apply_filters( 'widget_title', $instance['title'], $instance, $this->id_base );

		$links = array();
		foreach ( $instance['items'] as $post_id ) {
			$url = sss_post_link( $post_id );
			if ( '' !== $url ) {
				$links[] = array(
					'url'   => $url,
					'title' => get_the_title( $post_id ),
				);
			}
		}

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup of the widget area.
		if ( '' !== $title ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup of the widget area.
		}
		if ( '' !== $instance['subtitle'] ) {
			echo '<p>' . esc_html( $instance['subtitle'] ) . '</p>';
		}
		if ( $links ) {
			echo '<ul class="footer-links">';
			foreach ( $links as $link ) {
				echo '<li><a href="' . esc_url( $link['url'] ) . '">' . esc_html( wp_strip_all_tags( $link['title'] ) ) . '</a></li>';
			}
			echo '</ul>';
		}
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup of the widget area.
	}

	/**
	 * Published pages and the latest published posts, for the choice lists,
	 * plus the chosen items that are not among them.
	 *
	 * @param array<int, int> $chosen Chosen IDs.
	 * @return array<string, array<int, string>> Group label => [ID => title].
	 */
	private function options( array $chosen ): array {
		$groups = array(
			__( 'Pagina’s', 'samen-slim-scouting' )  => array(),
			__( 'Berichten', 'samen-slim-scouting' ) => array(),
		);
		$keys   = array_keys( $groups );

		$pages = get_pages(
			array(
				'post_status' => 'publish',
				'sort_column' => 'menu_order,post_title',
			)
		);
		foreach ( is_array( $pages ) ? $pages : array() as $page ) {
			$groups[ $keys[0] ][ $page->ID ] = str_repeat( '— ', count( get_post_ancestors( $page ) ) ) . $page->post_title;
		}

		$posts = get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'no_found_rows'  => true,
			)
		);
		foreach ( $posts as $post ) {
			$groups[ $keys[1] ][ $post->ID ] = $post->post_title;
		}

		foreach ( $chosen as $post_id ) {
			$post = get_post( $post_id );
			if ( $post && ! isset( $groups[ $keys[0] ][ $post_id ] ) && ! isset( $groups[ $keys[1] ][ $post_id ] ) ) {
				$group                        = 'page' === $post->post_type ? $keys[0] : $keys[1];
				$groups[ $group ][ $post_id ] = 'publish' === $post->post_status
					? $post->post_title
					/* translators: %s: title of a page or post that is not published. */
					: sprintf( __( '%s (niet gepubliceerd)', 'samen-slim-scouting' ), $post->post_title );
			}
		}

		return $groups;
	}

	/**
	 * Prints the settings form.
	 *
	 * @param array $instance Settings.
	 */
	public function form( $instance ) {
		$instance = $this->clean( $instance );
		$groups   = $this->options( $instance['items'] );
		$rows     = min( self::MAX_ITEMS, count( $instance['items'] ) + self::EMPTY_ROWS );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Titel:', 'samen-slim-scouting' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['title'] ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'subtitle' ) ); ?>"><?php esc_html_e( 'Subtitel:', 'samen-slim-scouting' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'subtitle' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'subtitle' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['subtitle'] ); ?>">
		</p>
		<fieldset>
			<legend><?php esc_html_e( 'Pagina’s en berichten, in deze volgorde:', 'samen-slim-scouting' ); ?></legend>
			<?php for ( $row = 0; $row < $rows; $row++ ) : ?>
				<?php
				$current = $instance['items'][ $row ] ?? 0;
				$id      = $this->get_field_id( 'items' ) . '-' . $row;
				?>
				<p>
					<label class="screen-reader-text" for="<?php echo esc_attr( $id ); ?>">
						<?php
						/* translators: %d: position in the list, starting at 1. */
						echo esc_html( sprintf( __( 'Link %d', 'samen-slim-scouting' ), $row + 1 ) );
						?>
					</label>
					<select class="widefat" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'items' ) ); ?>[]">
						<option value="0"><?php esc_html_e( '— Geen —', 'samen-slim-scouting' ); ?></option>
						<?php foreach ( $groups as $label => $choices ) : ?>
							<?php if ( $choices ) : ?>
								<optgroup label="<?php echo esc_attr( $label ); ?>">
									<?php foreach ( $choices as $choice_id => $choice_title ) : ?>
										<option value="<?php echo esc_attr( (string) $choice_id ); ?>" <?php selected( $current, $choice_id ); ?>><?php echo esc_html( '' === $choice_title ? '#' . $choice_id : $choice_title ); ?></option>
									<?php endforeach; ?>
								</optgroup>
							<?php endif; ?>
						<?php endforeach; ?>
					</select>
				</p>
			<?php endfor; ?>
			<p class="description"><?php esc_html_e( 'Sla op voor meer lege regels. Kies "— Geen —" om een link te verwijderen. Alleen gepubliceerde pagina’s en berichten verschijnen op de site.', 'samen-slim-scouting' ); ?></p>
		</fieldset>
		<?php
		return '';
	}

	/**
	 * Saves the settings.
	 *
	 * @param array $new_instance New settings.
	 * @param array $old_instance Previous settings.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		return $this->clean( $new_instance );
	}
}
