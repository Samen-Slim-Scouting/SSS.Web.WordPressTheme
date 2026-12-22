<?php
/**
 * Widget "Maandkalender": a month calendar of the calendar items, like the
 * calendar widget plugin used with the original theme. Days with an item
 * link to the day archive; the arrows browse by month (?vm=&vj=).
 * Markup: docs/expected-markup/24-calendar-widget-reference.html, with the
 * English names from docs/class-mapping.md.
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
 * Month calendar widget.
 */
class SSS_Month_Calendar_Widget extends WP_Widget {

	/**
	 * Months can be browsed this many years back and ahead.
	 */
	const YEAR_RANGE = 2;

	/**
	 * Registers the widget.
	 */
	public function __construct() {
		parent::__construct(
			'sss_month_calendar',
			__( 'Maandkalender', 'samen-slim-scouting' ),
			array(
				'description'                 => __( 'Een maandkalender met de kalenderitems; dagen met een activiteit zijn een link.', 'samen-slim-scouting' ),
				'customize_selective_refresh' => true,
			)
		);
	}

	/**
	 * Cleans the settings of the widget.
	 *
	 * @param mixed $instance Raw settings.
	 * @return array{title: string}
	 */
	private function clean( $instance ): array {
		$instance = is_array( $instance ) ? $instance : array();

		return array(
			'title' => isset( $instance['title'] ) && is_scalar( $instance['title'] ) ? sanitize_text_field( (string) $instance['title'] ) : '',
		);
	}

	/**
	 * The month to show: from ?vm= and ?vj=, within the year range, or the
	 * current month in the site's time zone.
	 *
	 * @return array{0: int, 1: int} Year and month.
	 */
	public static function requested_month(): array {
		$this_year = (int) wp_date( 'Y' );
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only navigation, no data is changed.
		$year  = isset( $_GET['vj'] ) ? absint( wp_unslash( $_GET['vj'] ) ) : 0;
		$month = isset( $_GET['vm'] ) ? absint( wp_unslash( $_GET['vm'] ) ) : 0;
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		if ( $year < $this_year - self::YEAR_RANGE || $year > $this_year + self::YEAR_RANGE ) {
			$year = $this_year;
		}
		if ( $month < 1 || $month > 12 ) {
			$month = (int) wp_date( 'n' );
		}

		return array( $year, $month );
	}

	/**
	 * Link to another month, keeping the other query arguments of the page.
	 *
	 * @param int $year  Year.
	 * @param int $month Month, 1 to 12; 0 and 13 roll over to the next year.
	 * @return string Empty when the month is outside the year range.
	 */
	private function month_url( int $year, int $month ): string {
		if ( $month < 1 ) {
			$month = 12;
			--$year;
		} elseif ( $month > 12 ) {
			$month = 1;
			++$year;
		}

		$this_year = (int) wp_date( 'Y' );
		if ( $year < $this_year - self::YEAR_RANGE || $year > $this_year + self::YEAR_RANGE ) {
			return '';
		}

		return add_query_arg(
			array(
				'vm' => $month,
				'vj' => $year,
			)
		);
	}

	/**
	 * Prints one arrow of the navigation bar.
	 *
	 * @param string $url   Target, or empty at the end of the range.
	 * @param string $css   Class: previous or next.
	 * @param string $icon  Font Awesome icon.
	 * @param string $label Text for screen readers.
	 */
	private function arrow( string $url, string $css, string $icon, string $label ): string {
		$icon_html = '<i class="fas ' . esc_attr( $icon ) . '" aria-hidden="true"></i>';

		if ( '' === $url ) {
			return '<span class="' . esc_attr( $css ) . '">' . $icon_html . '</span>';
		}

		return '<a class="' . esc_attr( $css ) . '" href="' . esc_url( $url ) . '" rel="nofollow" aria-label="' . esc_attr( $label ) . '">' . $icon_html . '</a>';
	}

	/**
	 * Builds the calendar of one month.
	 *
	 * @param int $year  Year.
	 * @param int $month Month, 1 to 12.
	 */
	public function calendar( int $year, int $month ): string {
		$timezone = wp_timezone();
		$first    = new DateTimeImmutable( sprintf( '%04d-%02d-01', $year, $month ), $timezone );
		$length   = (int) $first->format( 't' );
		$lead     = (int) $first->format( 'N' ) - 1;
		$cells    = (int) ( ceil( ( $lead + $length ) / 7 ) * 7 );
		$today    = wp_date( 'Ymd' );
		$days     = sss_event_days( $year, $month );
		$next     = 0;

		foreach ( array_keys( $days ) as $day ) {
			if ( sprintf( '%04d%02d%02d', $year, $month, $day ) > $today && ( 0 === $next || $day < $next ) ) {
				$next = $day;
			}
		}

		$period = wp_date( 'F Y', $first->getTimestamp() );
		$period = mb_strtoupper( mb_substr( $period, 0, 1 ) ) . mb_substr( $period, 1 );

		$html  = '<div class="calendar-nav">';
		$html .= $this->arrow( $this->month_url( $year, $month - 1 ), 'previous', 'fa-angle-left', __( 'Vorige maand', 'samen-slim-scouting' ) );
		$html .= '<div class="period">' . esc_html( $period ) . '</div>';
		$html .= $this->arrow( $this->month_url( $year, $month + 1 ), 'next', 'fa-angle-right', __( 'Volgende maand', 'samen-slim-scouting' ) );
		$html .= '</div>';

		$labels = array(
			_x( 'Ma', 'abbreviation of Monday', 'samen-slim-scouting' ),
			_x( 'Di', 'abbreviation of Tuesday', 'samen-slim-scouting' ),
			_x( 'Wo', 'abbreviation of Wednesday', 'samen-slim-scouting' ),
			_x( 'Do', 'abbreviation of Thursday', 'samen-slim-scouting' ),
			_x( 'Vr', 'abbreviation of Friday', 'samen-slim-scouting' ),
			_x( 'Za', 'abbreviation of Saturday', 'samen-slim-scouting' ),
			_x( 'Zo', 'abbreviation of Sunday', 'samen-slim-scouting' ),
		);

		$html .= '<div class="calendar"><ul class="day-labels">';
		foreach ( $labels as $index => $label ) {
			$week  = 0 === $index ? ' start-week' : ( 6 === $index ? ' end-week' : '' );
			$html .= '<li class="title' . $week . '">' . esc_html( $label ) . '</li>';
		}
		$html .= '</ul><ul class="dates">';

		for ( $cell = 0; $cell < $cells; $cell++ ) {
			$classes = array( 'date' );
			if ( 0 === $cell % 7 ) {
				$classes[] = 'start-week';
			} elseif ( 6 === $cell % 7 ) {
				$classes[] = 'end-week';
			}

			$day = $cell - $lead + 1;
			if ( $day < 1 || $day > $length ) {
				$classes[] = 'empty';
				$html     .= '<li class="' . esc_attr( implode( ' ', $classes ) ) . '"></li>';
				continue;
			}

			$date = sprintf( '%04d%02d%02d', $year, $month, $day );
			if ( $day === $next ) {
				$classes[] = 'next-event';
			}
			if ( $date === $today ) {
				$classes[] = 'today';
			} else {
				$classes[] = $date < $today ? 'past' : 'future';
			}

			if ( isset( $days[ $day ] ) ) {
				$label = sprintf(
					/* translators: 1: a date, for example 23 december 2026; 2: number of activities. */
					_n( '%1$s: %2$d activiteit', '%1$s: %2$d activiteiten', $days[ $day ], 'samen-slim-scouting' ),
					wp_date( 'j F Y', $first->setDate( $year, $month, $day )->getTimestamp() ),
					$days[ $day ]
				);
				$content = '<a class="event" href="' . esc_url( sss_event_day_url( $year, $month, $day ) ) . '" aria-label="' . esc_attr( $label ) . '">' . $day . '</a>';
			} else {
				$content = '<span>' . $day . '</span>';
			}

			$html .= '<li class="' . esc_attr( implode( ' ', $classes ) ) . '">' . $content . '</li>';
		}

		return $html . '</ul></div>';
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

		list( $year, $month ) = self::requested_month();

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup of the widget area.
		if ( '' !== $title ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup of the widget area.
		}
		echo '<div class="month-calendar"><div class="calendar-wrap"><div class="container-calendar">';
		echo $this->calendar( $year, $month ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in calendar().
		echo '</div></div></div>';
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
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Titel (optioneel):', 'samen-slim-scouting' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['title'] ); ?>">
		</p>
		<p class="description"><?php esc_html_e( 'De kalender toont de kalenderitems van de maand. Bezoekers bladeren met de pijlen tot twee jaar terug en vooruit.', 'samen-slim-scouting' ); ?></p>
		<?php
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

