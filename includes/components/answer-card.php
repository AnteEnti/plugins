<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * File: includes/components/answer-card.php
 * Component: Answer Card Component v1
 *
 * Explanation:
 * This file renders the reusable Answer Card component.
 *
 * Earlier, the AnsPress answer template directly handled:
 *
 * - answer data
 * - author/avatar
 * - selected answer label
 * - answer content
 * - vote button
 * - comment button
 * - select answer button
 * - post action buttons
 * - comments output
 *
 * That made templates/anspress/answer.php too heavy.
 *
 * Now the flow is:
 *
 * templates/anspress/answer.php
 * ↓
 * anteenti_tqaui_render_answer_card()
 * ↓
 * includes/components/answer-card.php
 * ↓
 * includes/connectors/answer-card-connector.php
 * ↓
 * WordPress + AnsPress data
 *
 * Important:
 * This component keeps the same class names used by the current CSS:
 *
 * - anteenti-answer-card
 * - anteenti-answer-card__inner
 * - anteenti-answer-card__top
 * - anteenti-answer-card__content
 * - anteenti-answer-card__footer
 *
 * So the design should remain stable after switching to component mode.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'anteenti_tqaui_get_answer_card_supported_variants' ) ) {
	/**
	 * Get supported Answer Card variants.
	 *
	 * @return array
	 */
	function anteenti_tqaui_get_answer_card_supported_variants() {
		return array(
			'default',
			'compact',
			'profile',
		);
	}
}

if ( ! function_exists( 'anteenti_tqaui_normalize_answer_card_args' ) ) {
	/**
	 * Normalize Answer Card component arguments.
	 *
	 * @param array $args Component arguments.
	 * @return array
	 */
	function anteenti_tqaui_normalize_answer_card_args( $args = array() ) {
		$defaults = array(
			'variant'       => 'default',
			'show_votes'    => true,
			'show_comments' => true,
			'show_actions'  => true,
			'show_comment_list' => true,
		);

		$args = wp_parse_args( $args, $defaults );

		$supported_variants = anteenti_tqaui_get_answer_card_supported_variants();

		if ( empty( $args['variant'] ) || ! in_array( $args['variant'], $supported_variants, true ) ) {
			$args['variant'] = 'default';
		}

		if ( 'compact' === $args['variant'] ) {
			$args['show_comment_list'] = false;
		}

		if ( 'profile' === $args['variant'] ) {
			$args['show_votes']        = false;
			$args['show_actions']      = false;
			$args['show_comment_list'] = false;
		}

		return $args;
	}
}

if ( ! function_exists( 'anteenti_tqaui_render_answer_card' ) ) {
	/**
	 * Render Answer Card Component.
	 *
	 * @param int   $answer_id Answer post ID.
	 * @param array $args      Optional display arguments.
	 * @return string
	 */
	function anteenti_tqaui_render_answer_card( $answer_id = 0, $args = array() ) {
		$answer_id = absint( $answer_id );

		if ( ! $answer_id ) {
			$answer_id = get_the_ID();
		}

		if ( ! $answer_id ) {
			return '';
		}

		if ( ! function_exists( 'anteenti_tqaui_get_answer_card_data' ) ) {
			return '';
		}

		$answer = anteenti_tqaui_get_answer_card_data( $answer_id );

		if ( empty( $answer ) || ! is_array( $answer ) ) {
			return '';
		}

		$args = anteenti_tqaui_normalize_answer_card_args( $args );

		$card_classes = array(
			'answer',
			'anteenti-answer-card',
			'anteenti-answer-card--v1',
			'anteenti-answer-card--' . sanitize_html_class( $args['variant'] ),
		);

		if ( ! empty( $answer['is_selected'] ) ) {
			$card_classes[] = 'best-answer';
			$card_classes[] = 'anteenti-answer-card--best';
		}

		ob_start();
		?>

		<article
			id="post-<?php echo esc_attr( $answer['id'] ); ?>"
			class="<?php echo esc_attr( implode( ' ', array_map( 'sanitize_html_class', $card_classes ) ) ); ?>"
			apid="<?php echo esc_attr( $answer['id'] ); ?>"
			ap="answer"
			data-anteenti-component="answer-card"
			data-anteenti-component-version="v1"
			data-anteenti-answer-card-variant="<?php echo esc_attr( $args['variant'] ); ?>"
		>

			<div
				class="anteenti-answer-card__inner ap-content"
				itemprop="suggestedAnswer<?php echo ! empty( $answer['is_selected'] ) ? ' acceptedAnswer' : ''; ?>"
				itemscope
				itemtype="https://schema.org/Answer"
			>

				<?php if ( ! empty( $answer['is_selected'] ) ) : ?>
					<div class="anteenti-answer-card__best-label">
						<span aria-hidden="true">✓</span>
						<?php esc_html_e( 'ధృవీకరించిన సమాధానం', 'anteenti-telugu-qa-ui' ); ?>
					</div>
				<?php endif; ?>

				<div class="anteenti-answer-card__top">
					<a class="anteenti-answer-card__author" href="<?php echo esc_url( $answer['author_url'] ); ?>">
						<span class="anteenti-answer-card__avatar">
							<?php echo wp_kses_post( $answer['avatar_html'] ); ?>
						</span>

						<span>
							<strong><?php echo esc_html( $answer['author_name'] ); ?></strong>
							<small><?php echo esc_html( $answer['posted_time'] ); ?></small>
						</span>
					</a>
				</div>

				<meta itemprop="@id" content="<?php echo esc_attr( $answer['id'] ); ?>" />
				<meta itemprop="url" content="<?php echo esc_url( $answer['url'] ); ?>" />

				<div class="anteenti-answer-card__content ap-answer-content ap-q-content" itemprop="text" ap-content>
					<?php
					/*
					 * The answer content must be rendered here because AnsPress
					 * answer.php is called inside the answer loop.
					 */
					the_content();
					?>
				</div>

				<?php if ( ! empty( $args['show_votes'] ) || ! empty( $args['show_comments'] ) || ! empty( $args['show_actions'] ) ) : ?>
					<div class="anteenti-answer-card__footer">
						<div class="anteenti-answer-card__left-actions">
							<?php if ( ! empty( $args['show_votes'] ) && function_exists( 'ap_vote_btn' ) ) : ?>
								<span class="anteenti-answer-card__vote">
									<?php ap_vote_btn(); ?>
								</span>
							<?php endif; ?>

							<?php if ( ! empty( $args['show_comments'] ) ) : ?>
								<a
									href="#"
									class="anteenti-answer-card__comment ap-btn-newcomment"
									aponce="false"
									apajaxbtn
									apquery='{"action":"comment_modal","post_id":<?php echo esc_attr( $answer['id'] ); ?>}'
								>
									<?php echo esc_html( $answer['comment_count'] ); ?>
									<?php esc_html_e( 'కామెంట్లు', 'anteenti-telugu-qa-ui' ); ?>
								</a>
							<?php endif; ?>
						</div>

						<?php if ( ! empty( $args['show_actions'] ) ) : ?>
							<div class="anteenti-answer-card__right-actions">
								<?php if ( function_exists( 'ap_select_answer_btn_html' ) ) : ?>
									<span class="anteenti-answer-card__select">
										<?php echo ap_select_answer_btn_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</span>
								<?php endif; ?>

								<?php
								if ( function_exists( 'ap_post_actions_buttons' ) ) {
									ap_post_actions_buttons();
								}

								do_action( 'ap_answer_footer' );
								?>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php
				if ( ! empty( $args['show_comment_list'] ) && function_exists( 'ap_post_comments' ) ) {
					ap_post_comments();
				}
				?>

			</div>
		</article>

		<?php
		$output = ob_get_clean();

		return $output;
	}
}