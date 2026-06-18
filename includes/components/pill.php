<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * File: includes/components/pill.php
 * Component: Pill Component v1
 *
 * Explanation:
 * This file renders reusable pill-style links and labels.
 *
 * Current use cases:
 * - Category Pill
 * - Tag Pill
 * - Empty Topic Pill
 *
 * Earlier, category and tag pills were written directly inside:
 *
 * includes/components/question-card.php
 *
 * That made the Question Card responsible for small reusable UI elements.
 *
 * With this component, the architecture becomes:
 *
 * Question Card Component
 * ↓
 * Pill Component
 *
 * Supported pill types:
 * - category
 * - tag
 * - empty
 * - badge
 * - rank
 * - default
 *
 * Why this file exists:
 * Later, this same pill component can be reused in:
 *
 * - Question Card
 * - Answer Card
 * - Profile Card
 * - Tag Archive Header
 * - Category Archive Header
 * - Badge displays
 * - Rank displays
 *
 * This keeps the project moving toward:
 *
 * Pages
 * ↓
 * Components
 * ↓
 * Templates
 * ↓
 * Connectors
 * ↓
 * Data Sources
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'anteenti_tqaui_get_supported_pill_types' ) ) {
	/**
	 * Get supported Pill component types.
	 *
	 * @return array
	 */
	function anteenti_tqaui_get_supported_pill_types() {
		return array(
			'default',
			'category',
			'tag',
			'empty',
			'badge',
			'rank',
		);
	}
}

if ( ! function_exists( 'anteenti_tqaui_normalize_pill_args' ) ) {
	/**
	 * Normalize Pill component arguments.
	 *
	 * @param array $args Pill arguments.
	 * @return array
	 */
	function anteenti_tqaui_normalize_pill_args( $args = array() ) {
		$defaults = array(
			'type'       => 'default',
			'label'      => '',
			'url'        => '',
			'context'    => 'general',
			'extra_class' => '',
		);

		$args = wp_parse_args( $args, $defaults );

		$supported_types = anteenti_tqaui_get_supported_pill_types();

		if ( empty( $args['type'] ) || ! in_array( $args['type'], $supported_types, true ) ) {
			$args['type'] = 'default';
		}

		$args['label']      = is_string( $args['label'] ) ? trim( $args['label'] ) : '';
		$args['url']        = is_string( $args['url'] ) ? trim( $args['url'] ) : '';
		$args['context']    = sanitize_html_class( $args['context'] );
		$args['extra_class'] = sanitize_text_field( $args['extra_class'] );

		return $args;
	}
}

if ( ! function_exists( 'anteenti_tqaui_render_pill' ) ) {
	/**
	 * Render Pill Component.
	 *
	 * @param array $args Pill arguments.
	 * @return string
	 */
	function anteenti_tqaui_render_pill( $args = array() ) {
		$args = anteenti_tqaui_normalize_pill_args( $args );

		if ( '' === $args['label'] ) {
			return '';
		}

		$pill_classes = array(
			'anteenti-pill',
			'anteenti-pill--v1',
			'anteenti-pill--' . sanitize_html_class( $args['type'] ),
			'anteenti-pill--context-' . sanitize_html_class( $args['context'] ),
		);

		if ( ! empty( $args['extra_class'] ) ) {
			$extra_classes = explode( ' ', $args['extra_class'] );

			foreach ( $extra_classes as $extra_class ) {
				$extra_class = sanitize_html_class( $extra_class );

				if ( ! empty( $extra_class ) ) {
					$pill_classes[] = $extra_class;
				}
			}
		}

		$class_attribute = implode( ' ', array_map( 'sanitize_html_class', $pill_classes ) );

		ob_start();

		if ( ! empty( $args['url'] ) ) :
			?>
			<a
				class="<?php echo esc_attr( $class_attribute ); ?>"
				href="<?php echo esc_url( $args['url'] ); ?>"
				data-anteenti-component="pill"
				data-anteenti-component-version="v1"
				data-anteenti-pill-type="<?php echo esc_attr( $args['type'] ); ?>"
				data-anteenti-pill-context="<?php echo esc_attr( $args['context'] ); ?>"
			>
				<?php echo esc_html( $args['label'] ); ?>
			</a>
			<?php
		else :
			?>
			<span
				class="<?php echo esc_attr( $class_attribute ); ?>"
				data-anteenti-component="pill"
				data-anteenti-component-version="v1"
				data-anteenti-pill-type="<?php echo esc_attr( $args['type'] ); ?>"
				data-anteenti-pill-context="<?php echo esc_attr( $args['context'] ); ?>"
			>
				<?php echo esc_html( $args['label'] ); ?>
			</span>
			<?php
		endif;

		$output = ob_get_clean();

		return $output;
	}
}