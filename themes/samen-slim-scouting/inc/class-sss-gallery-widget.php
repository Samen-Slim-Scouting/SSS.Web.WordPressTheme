<?php
/**
 * Widget "Galerij": a title, a subtitle and thumbnails that link to the
 * full image. Markup: as in the original theme, with the differences in
 * docs/markup-parity.md (A41). The images are chosen with the media library
 * (src/js/widgets.js).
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
 * Gallery widget.
 */
class SSS_Gallery_Widget extends WP_Widget {

	/**
	 * Most images in one widget.
	 */
	const MAX_IMAGES = 40;

	/**
	 * Registers the widget.
	 */
	public function __construct() {
		parent::__construct(
			'sss_gallery',
			__( 'Galerij', 'samen-slim-scouting' ),
			array(
				'description'                 => __( 'Kleine afbeeldingen met een subtitel; een klik opent de afbeelding.', 'samen-slim-scouting' ),
				'customize_selective_refresh' => true,
			)
		);
	}

	/**
	 * Cleans the settings of the widget. The images come from the form as
	 * a comma-separated list of attachment IDs.
	 *
	 * @param mixed $instance Raw settings.
	 * @return array{title: string, subtitle: string, images: array<int, int>}
	 */
	private function clean( $instance ): array {
		$instance = is_array( $instance ) ? $instance : array();
		$images   = $instance['images'] ?? array();
		$images   = is_string( $images ) ? explode( ',', $images ) : ( is_array( $images ) ? $images : array() );
		$images   = array_values( array_unique( array_filter( array_map( 'absint', $images ) ) ) );

		return array(
			'title'    => isset( $instance['title'] ) && is_scalar( $instance['title'] ) ? sanitize_text_field( (string) $instance['title'] ) : '',
			'subtitle' => isset( $instance['subtitle'] ) && is_scalar( $instance['subtitle'] ) ? sanitize_text_field( (string) $instance['subtitle'] ) : '',
			'images'   => array_slice( array_values( array_filter( $images, 'wp_attachment_is_image' ) ), 0, self::MAX_IMAGES ),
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

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup of the widget area.
		if ( '' !== $title ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup of the widget area.
		}
		if ( '' !== $instance['subtitle'] ) {
			echo '<p>' . esc_html( $instance['subtitle'] ) . '</p>';
		}

		$items = '';
		foreach ( $instance['images'] as $image_id ) {
			$thumb = wp_get_attachment_image_src( $image_id, 'thumbnail' );
			$full  = wp_get_attachment_url( $image_id );
			if ( ! $thumb || ! $full ) {
				continue;
			}
			// The image is the only content of the link: without alt text the title names it.
			$alt    = trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) );
			$alt    = '' !== $alt ? $alt : get_the_title( $image_id );
			$items .= sprintf(
				'<li class="col-3"><a href="%1$s" target="_blank" rel="noopener"><img alt="%2$s" class="img-fluid" src="%3$s" width="%4$d" height="%5$d" loading="lazy" /></a></li>',
				esc_url( $full ),
				esc_attr( wp_strip_all_tags( $alt ) ),
				esc_url( $thumb[0] ),
				(int) $thumb[1],
				(int) $thumb[2]
			);
		}
		if ( '' !== $items ) {
			echo '<ul class="row no-gutters footer-gallery">' . $items . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		}
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup of the widget area.
	}

	/**
	 * Prints the settings form.
	 *
	 * @param array $instance Settings.
	 */
	public function form( $instance ) {
		$instance = $this->clean( $instance );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Titel:', 'samen-slim-scouting' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['title'] ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'subtitle' ) ); ?>"><?php esc_html_e( 'Subtitel:', 'samen-slim-scouting' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'subtitle' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'subtitle' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['subtitle'] ); ?>">
		</p>
		<div class="sss-gallery-field">
			<p><?php esc_html_e( 'Afbeeldingen:', 'samen-slim-scouting' ); ?></p>
			<input class="sss-gallery-ids" type="hidden" name="<?php echo esc_attr( $this->get_field_name( 'images' ) ); ?>" value="<?php echo esc_attr( implode( ',', $instance['images'] ) ); ?>">
			<ul class="sss-gallery-preview" style="display:flex;flex-wrap:wrap;gap:4px;margin:0 0 8px;padding:0;list-style:none;">
				<?php foreach ( $instance['images'] as $image_id ) : ?>
					<li>
						<?php
						echo wp_get_attachment_image(
							$image_id,
							'thumbnail',
							false,
							array(
								'alt'   => '',
								'style' => 'display:block;width:64px;height:64px;object-fit:cover;',
							)
						);
						?>
					</li>
				<?php endforeach; ?>
			</ul>
			<p>
				<button type="button" class="button sss-gallery-choose"><?php esc_html_e( 'Afbeeldingen kiezen', 'samen-slim-scouting' ); ?></button>
				<button type="button" class="button-link button-link-delete sss-gallery-clear"<?php echo $instance['images'] ? '' : ' hidden'; ?>><?php esc_html_e( 'Alle afbeeldingen verwijderen', 'samen-slim-scouting' ); ?></button>
			</p>
		</div>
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
