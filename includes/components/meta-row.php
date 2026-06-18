<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * File: includes/components/meta-row.php
 * Component: Meta Row Component v1
 *
 * Explanation:
 * This file renders a reusable Meta Row component.
 *
 * The Meta Row is responsible for displaying small numerical/meta information
 * such as:
 *
 * - answers count
 * - votes count
 * - views count
 *
 * Current use case:
 * This component will be used inside the Question Card Component v1.
 *
 * Future use cases:
 * The same Meta Row can later be reused inside:
 *
 * - Answer Card Component
 * - Profile Question Card
 * - Related Question Card
 * - Search Result Card
 * - Category Archive Cards
 * - Tag Archive Cards
 *
 * Why this file exists:
 * Earlier, the meta row HTML was written directly inside:
 *
 * includes/components/question-card.php
 *
 * That makes the Question Card responsible for too many small UI pieces.
 *
 * With this component, the architecture becomes:
 *
 * Question Card Component
 * ↓
 * Meta Row Component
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

if ( ! function_exists( 'anteenti_tqaui_render_meta_row' ) ) {
	/**
	 * Render Meta Row Component.
	 *
	 * @param array $items Meta items.
	 * @param array $args  Optional component arguments.
	 * @return string
	 */
	function anteenti_tqaui_render_meta_row( $items = array(), $args = array() ) {
		if ( empty( $items ) || ! is_array( $items ) ) {
			return '';
		}

		$defaults = array(
			'context'    => 'question-card',
			'aria_label' => __( 'Content stats', 'anteenti-telugu-qa-ui' ),
		);

		$args = wp_parse_args( $args, $defaults );

		$context_class = sanitize_html_class( $args['context'] );

		ob_start();
		?>

		<div
			class="anteenti-meta-row anteenti-meta-row--v1 anteenti-meta-row--<?php echo esc_attr( $context_class ); ?>"
			data-anteenti-component="meta-row"
			data-anteenti-component-version="v1"
			data-anteenti-meta-row-context="<?php echo esc_attr( $context_class ); ?>"
			aria-label="<?php echo esc_attr( $args['aria_label'] ); ?>"
		>
			<?php foreach ( $items as $item ) : ?>
				<?php
				if ( empty( $item ) || ! is_array( $item ) ) {
					continue;
				}

				$value = isset( $item['value'] ) ? $item['value'] : '';
				$label = isset( $item['label'] ) ? $item['label'] : '';
				$type  = isset( $item['type'] ) ? sanitize_html_class( $item['type'] ) : 'default';

				if ( '' === $label ) {
					continue;
				}
				?>

				<span class="anteenti-meta-row__item anteenti-meta-row__item--<?php echo esc_attr( $type ); ?>">
					<span class="anteenti-meta-row__value">
						<?php echo esc_html( $value ); ?>
					</span>

					<span class="anteenti-meta-row__label">
						<?php echo esc_html( $label ); ?>
					</span>
				</span>
			<?php endforeach; ?>
		</div>

		<?php
		$output = ob_get_clean();
		return $output;
	}
}