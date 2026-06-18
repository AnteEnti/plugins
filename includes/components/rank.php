<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * Rank Component
 *
 * Purpose:
 * Renders user rank labels such as:
 * కొత్త సభ్యుడు, సందేహి, అభ్యాసి, నిపుణుడు, పండితుడు, etc.
 *
 * Current use:
 * - Temporary component testing
 *
 * Future use:
 * - GamiPress ranks
 * - Profile rank display
 * - Author card rank display
 *
 * Data rule:
 * This component does not fetch data directly.
 * It only receives prepared data and returns HTML.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'anteenti_qa_ui_render_rank' ) ) {
	/**
	 * Render a Rank UI component.
	 *
	 * Supported args:
	 * - label: Rank title/name.
	 * - level: Rank level number.
	 * - icon: Emoji/text fallback icon.
	 * - image: Optional image URL.
	 * - url: Optional rank link.
	 * - class: Optional extra CSS class.
	 *
	 * @param array $args Rank data.
	 * @return string
	 */
	function anteenti_qa_ui_render_rank( $args = array() ) {
		$defaults = array(
			'label' => '',
			'level' => 1,
			'icon'  => '🌱',
			'image' => '',
			'url'   => '',
			'class' => '',
		);

		$args = wp_parse_args( $args, $defaults );

		$label = sanitize_text_field( $args['label'] );
		$level = absint( $args['level'] );
		$icon  = sanitize_text_field( $args['icon'] );
		$image = esc_url( $args['image'] );
		$url   = esc_url( $args['url'] );
		$class = sanitize_html_class( $args['class'] );

		if ( empty( $label ) ) {
			return '';
		}

		if ( $level < 1 ) {
			$level = 1;
		}

		$classes = trim( 'anteenti-rank anteenti-rank--level-' . $level . ' ' . $class );

		ob_start();

		if ( ! empty( $url ) ) {
			?>
			<a class="<?php echo esc_attr( $classes ); ?>" href="<?php echo esc_url( $url ); ?>">
				<?php echo anteenti_qa_ui_render_rank_visual( $label, $icon, $image ); ?>
				<span class="anteenti-rank__content">
					<span class="anteenti-rank__label"><?php echo esc_html( $label ); ?></span>
					<span class="anteenti-rank__level"><?php echo esc_html( 'Level ' . $level ); ?></span>
				</span>
			</a>
			<?php
		} else {
			?>
			<span class="<?php echo esc_attr( $classes ); ?>">
				<?php echo anteenti_qa_ui_render_rank_visual( $label, $icon, $image ); ?>
				<span class="anteenti-rank__content">
					<span class="anteenti-rank__label"><?php echo esc_html( $label ); ?></span>
					<span class="anteenti-rank__level"><?php echo esc_html( 'Level ' . $level ); ?></span>
				</span>
			</span>
			<?php
		}

		return ob_get_clean();
	}
}

if ( ! function_exists( 'anteenti_qa_ui_render_rank_visual' ) ) {
	/**
	 * Render rank visual.
	 *
	 * If image URL exists, image is shown.
	 * Otherwise emoji/text icon is shown as fallback.
	 *
	 * @param string $label Rank label for alt text.
	 * @param string $icon  Fallback icon.
	 * @param string $image Rank image URL.
	 * @return string
	 */
	function anteenti_qa_ui_render_rank_visual( $label, $icon, $image ) {
		ob_start();

		if ( ! empty( $image ) ) {
			?>
			<span class="anteenti-rank__image-wrap">
				<img
					class="anteenti-rank__image"
					src="<?php echo esc_url( $image ); ?>"
					alt="<?php echo esc_attr( $label ); ?>"
					loading="lazy"
				/>
			</span>
			<?php
		} else {
			?>
			<span class="anteenti-rank__icon"><?php echo esc_html( $icon ); ?></span>
			<?php
		}

		return ob_get_clean();
	}
}