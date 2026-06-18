<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * Badge Component
 *
 * Purpose:
 * Renders small achievement/activity badges.
 *
 * Current use:
 * - Temporary component testing
 *
 * Future use:
 * - GamiPress achievement badges
 * - Activity badges
 * - Profile badges
 *
 * Data rule:
 * This component does not fetch data directly.
 * It only receives prepared data and returns HTML.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'anteenti_qa_ui_render_badge' ) ) {
	/**
	 * Render a Badge UI component.
	 *
	 * Supported args:
	 * - label: Badge title/name.
	 * - type: Badge type such as activity, achievement, system.
	 * - icon: Emoji/text fallback icon.
	 * - image: Optional image URL.
	 * - url: Optional badge link.
	 * - class: Optional extra CSS class.
	 *
	 * @param array $args Badge data.
	 * @return string
	 */
	function anteenti_qa_ui_render_badge( $args = array() ) {
		$defaults = array(
			'label' => '',
			'type'  => 'activity',
			'icon'  => '🏅',
			'image' => '',
			'url'   => '',
			'class' => '',
		);

		$args = wp_parse_args( $args, $defaults );

		$label = sanitize_text_field( $args['label'] );
		$type  = sanitize_html_class( $args['type'] );
		$icon  = sanitize_text_field( $args['icon'] );
		$image = esc_url( $args['image'] );
		$url   = esc_url( $args['url'] );
		$class = sanitize_html_class( $args['class'] );

		if ( empty( $label ) ) {
			return '';
		}

		$classes = trim( 'anteenti-badge anteenti-badge--' . $type . ' ' . $class );

		ob_start();

		if ( ! empty( $url ) ) {
			?>
			<a class="<?php echo esc_attr( $classes ); ?>" href="<?php echo esc_url( $url ); ?>">
				<?php echo anteenti_qa_ui_render_badge_visual( $label, $icon, $image ); ?>
				<span class="anteenti-badge__label"><?php echo esc_html( $label ); ?></span>
			</a>
			<?php
		} else {
			?>
			<span class="<?php echo esc_attr( $classes ); ?>">
				<?php echo anteenti_qa_ui_render_badge_visual( $label, $icon, $image ); ?>
				<span class="anteenti-badge__label"><?php echo esc_html( $label ); ?></span>
			</span>
			<?php
		}

		return ob_get_clean();
	}
}

if ( ! function_exists( 'anteenti_qa_ui_render_badge_visual' ) ) {
	/**
	 * Render badge visual.
	 *
	 * If image URL exists, image is shown.
	 * Otherwise emoji/text icon is shown as fallback.
	 *
	 * @param string $label Badge label for alt text.
	 * @param string $icon  Fallback icon.
	 * @param string $image Badge image URL.
	 * @return string
	 */
	function anteenti_qa_ui_render_badge_visual( $label, $icon, $image ) {
		ob_start();

		if ( ! empty( $image ) ) {
			?>
			<span class="anteenti-badge__image-wrap">
				<img
					class="anteenti-badge__image"
					src="<?php echo esc_url( $image ); ?>"
					alt="<?php echo esc_attr( $label ); ?>"
					loading="lazy"
				/>
			</span>
			<?php
		} else {
			?>
			<span class="anteenti-badge__icon"><?php echo esc_html( $icon ); ?></span>
			<?php
		}

		return ob_get_clean();
	}
}