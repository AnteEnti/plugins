<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * File: includes/components/question-card.php
 * Component: Question Card Component v1
 *
 * Explanation:
 * This file renders the reusable Question Card component.
 *
 * This component should not directly collect raw WordPress / AnsPress data.
 * It uses:
 *
 * anteenti_tqaui_get_question_card_data()
 *
 * from:
 *
 * includes/connectors/question-card-connector.php
 *
 * Current component flow:
 *
 * AnsPress question list template
 * ↓
 * templates/anspress/question-list-item.php
 * ↓
 * anteenti_tqaui_render_question_card()
 * ↓
 * includes/components/question-card.php
 * ↓
 * includes/connectors/question-card-connector.php
 * ↓
 * WordPress + AnsPress data
 *
 * Step 5 update:
 * This version adds controlled component variants.
 *
 * Supported variants:
 * - default
 * - compact
 * - featured
 * - profile
 * - related
 *
 * Why variants are important:
 * The same Question Card component can now be reused in different page areas
 * without creating separate duplicated templates.
 *
 * Example future usage:
 *
 * anteenti_tqaui_render_question_card( $question_id, array(
 *     'variant' => 'compact',
 * ) );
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

if ( ! function_exists( 'anteenti_tqaui_get_question_card_supported_variants' ) ) {
	/**
	 * Get supported Question Card variants.
	 *
	 * @return array
	 */
	function anteenti_tqaui_get_question_card_supported_variants() {
		return array(
			'default',
			'compact',
			'featured',
			'profile',
			'related',
		);
	}
}

if ( ! function_exists( 'anteenti_tqaui_normalize_question_card_args' ) ) {
	/**
	 * Normalize Question Card component arguments.
	 *
	 * This keeps the component controlled.
	 * Unknown variants will safely fall back to "default".
	 *
	 * @param array $args Component arguments.
	 * @return array
	 */
	function anteenti_tqaui_normalize_question_card_args( $args = array() ) {
		$defaults = array(
			'variant'      => 'default',
			'show_excerpt' => true,
			'show_topics'  => true,
			'show_stats'   => true,
			'show_cta'     => true,
		);

		$args = wp_parse_args( $args, $defaults );

		$supported_variants = anteenti_tqaui_get_question_card_supported_variants();

		if ( empty( $args['variant'] ) || ! in_array( $args['variant'], $supported_variants, true ) ) {
			$args['variant'] = 'default';
		}

		/**
		 * Variant display defaults.
		 *
		 * These are light architectural defaults.
		 * We are not doing heavy design changes yet.
		 */
		if ( 'compact' === $args['variant'] ) {
			$args['show_excerpt'] = false;
			$args['show_cta']     = false;
		}

		if ( 'related' === $args['variant'] ) {
			$args['show_excerpt'] = false;
			$args['show_topics']  = false;
			$args['show_cta']     = false;
		}

		if ( 'featured' === $args['variant'] ) {
			$args['show_excerpt'] = true;
			$args['show_topics']  = true;
			$args['show_stats']   = true;
			$args['show_cta']     = true;
		}

		if ( 'profile' === $args['variant'] ) {
			$args['show_excerpt'] = true;
			$args['show_topics']  = true;
			$args['show_stats']   = true;
			$args['show_cta']     = false;
		}

		return $args;
	}
}

if ( ! function_exists( 'anteenti_tqaui_render_question_card' ) ) {
	/**
	 * Render Question Card Component.
	 *
	 * @param int   $question_id Question post ID.
	 * @param array $args Optional display arguments.
	 * @return string
	 */
	function anteenti_tqaui_render_question_card( $question_id = 0, $args = array() ) {
		$question_id = absint( $question_id );

		if ( ! $question_id ) {
			$question_id = get_the_ID();
		}

		if ( ! $question_id ) {
			return '';
		}

		if ( ! function_exists( 'anteenti_tqaui_get_question_card_data' ) ) {
			return '';
		}

		$question = anteenti_tqaui_get_question_card_data( $question_id );

		if ( empty( $question ) || ! is_array( $question ) ) {
			return '';
		}

		$args = anteenti_tqaui_normalize_question_card_args( $args );

		$card_classes = array(
			'ap-questions-item',
			'clearfix',
			'anteenti-question-card',
			'anteenti-question-card--v1',
			'anteenti-question-card--' . sanitize_html_class( $args['variant'] ),
		);

		if ( ! empty( $question['has_selected_answer'] ) ) {
			$card_classes[] = 'anteenti-question-card--verified';
		}

		ob_start();
		?>

		<article
			id="question-<?php echo esc_attr( $question['id'] ); ?>"
			<?php post_class( $card_classes, $question['id'] ); ?>
			data-anteenti-component="question-card"
			data-anteenti-component-version="v1"
			data-anteenti-question-card-variant="<?php echo esc_attr( $args['variant'] ); ?>"
			itemtype="https://schema.org/Question"
			itemscope
		>

			<div class="anteenti-question-card__top">
				<a class="anteenti-question-card__author" href="<?php echo esc_url( $question['author_url'] ); ?>">
					<span class="anteenti-question-card__avatar">
						<?php echo wp_kses_post( $question['avatar_html'] ); ?>
					</span>

					<span class="anteenti-question-card__author-name" itemprop="author" itemscope itemtype="https://schema.org/Person">
						<span itemprop="name"><?php echo esc_html( $question['author_name'] ); ?></span>
					</span>
				</a>

				<?php if ( ! empty( $question['has_selected_answer'] ) ) : ?>
					<span class="anteenti-question-card__verified">
						<span class="anteenti-question-card__verified-dot" aria-hidden="true">✓</span>
						<?php esc_html_e( 'ధృవీకరించిన సమాధానం', 'anteenti-telugu-qa-ui' ); ?>
					</span>
				<?php endif; ?>
			</div>

			<div class="anteenti-question-card__type">
				<span class="anteenti-question-card__type-icon" aria-hidden="true">❓</span>
				<span class="anteenti-question-card__type-text">
					<?php esc_html_e( 'ప్రశ్న', 'anteenti-telugu-qa-ui' ); ?>
				</span>
			</div>

			<h2 class="anteenti-question-card__title" itemprop="name">
				<a class="anteenti-question-card__title-link" itemprop="url" href="<?php echo esc_url( $question['url'] ); ?>" rel="bookmark">
					<?php echo esc_html( $question['title'] ); ?>
				</a>
			</h2>

			<?php if ( ! empty( $args['show_excerpt'] ) && ! empty( $question['excerpt'] ) ) : ?>
				<p class="anteenti-question-card__excerpt">
					<?php echo esc_html( $question['excerpt'] ); ?>
				</p>
			<?php endif; ?>

<?php if ( ! empty( $args['show_topics'] ) ) : ?>
	<div class="anteenti-question-card__topics">
		<?php
		/**
		 * Question Card → Pill Component connection
		 *
		 * Explanation:
		 * The Question Card no longer renders category/tag pill HTML directly.
		 *
		 * Earlier, this file manually printed:
		 * - category pill anchor
		 * - tag pill anchor
		 * - empty topic pill span
		 *
		 * Now those UI pieces are passed to:
		 *
		 * anteenti_tqaui_render_pill()
		 *
		 * This makes category pills and tag pills reusable in other components later,
		 * such as Answer Card, Profile Card, Related Question Card,
		 * Tag Archive Header, and Category Archive Header.
		 */
		?>

		<?php if ( ! empty( $question['categories'] ) ) : ?>
			<?php foreach ( array_slice( $question['categories'], 0, 1 ) as $category ) : ?>
				<?php
				if ( function_exists( 'anteenti_tqaui_render_pill' ) ) {
					echo anteenti_tqaui_render_pill(
						array(
							'type'        => 'category',
							'label'       => $category['name'],
							'url'         => $category['url'],
							'context'     => 'question-card',
							'extra_class' => 'anteenti-question-card__pill anteenti-question-card__pill--category',
						)
					); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				} else {
					?>
					<a class="anteenti-question-card__pill anteenti-question-card__pill--category" href="<?php echo esc_url( $category['url'] ); ?>">
						<?php echo esc_html( $category['name'] ); ?>
					</a>
					<?php
				}
				?>
			<?php endforeach; ?>
		<?php else : ?>
			<?php
			if ( function_exists( 'anteenti_tqaui_render_pill' ) ) {
				echo anteenti_tqaui_render_pill(
					array(
						'type'        => 'empty',
						'label'       => __( 'Topic', 'anteenti-telugu-qa-ui' ),
						'context'     => 'question-card',
						'extra_class' => 'anteenti-question-card__pill anteenti-question-card__pill--empty',
					)
				); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} else {
				?>
				<span class="anteenti-question-card__pill anteenti-question-card__pill--empty">
					<?php esc_html_e( 'Topic', 'anteenti-telugu-qa-ui' ); ?>
				</span>
				<?php
			}
			?>
		<?php endif; ?>

		<?php if ( ! empty( $question['tags'] ) ) : ?>
			<?php foreach ( array_slice( $question['tags'], 0, 1 ) as $tag ) : ?>
				<?php
				if ( function_exists( 'anteenti_tqaui_render_pill' ) ) {
					echo anteenti_tqaui_render_pill(
						array(
							'type'        => 'tag',
							'label'       => $tag['name'],
							'url'         => $tag['url'],
							'context'     => 'question-card',
							'extra_class' => 'anteenti-question-card__pill anteenti-question-card__pill--tag',
						)
					); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				} else {
					?>
					<a class="anteenti-question-card__pill anteenti-question-card__pill--tag" href="<?php echo esc_url( $tag['url'] ); ?>">
						<?php echo esc_html( $tag['name'] ); ?>
					</a>
					<?php
				}
				?>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
<?php endif; ?>

			<?php if ( ! empty( $args['show_stats'] ) || ! empty( $args['show_cta'] ) ) : ?>
				<div class="anteenti-question-card__bottom">
<?php if ( ! empty( $args['show_stats'] ) ) : ?>
	<?php
	/**
	 * Question Card → Meta Row connection
	 *
	 * Explanation:
	 * The Question Card no longer renders the stats row directly.
	 *
	 * Earlier, this file manually printed:
	 * - answers count
	 * - votes count
	 * - views count
	 *
	 * Now those items are passed to:
	 *
	 * anteenti_tqaui_render_meta_row()
	 *
	 * This makes the stats row reusable in other components later,
	 * such as Answer Card, Profile Card, Related Question Card,
	 * Tag Archive Card, and Category Archive Card.
	 */

	$meta_items = array(
		array(
			'type'  => 'answers',
			'value' => $question['answers_count'],
			'label' => __( 'సమాధానాలు', 'anteenti-telugu-qa-ui' ),
		),
	);

	if ( empty( $question['voting_disabled'] ) ) {
		$meta_items[] = array(
			'type'  => 'votes',
			'value' => $question['votes_count'],
			'label' => __( 'ఓట్లు', 'anteenti-telugu-qa-ui' ),
		);
	}

	$meta_items[] = array(
		'type'  => 'views',
		'value' => $question['views_count'],
		'label' => __( 'వీక్షణలు', 'anteenti-telugu-qa-ui' ),
	);
	?>

	<?php if ( function_exists( 'anteenti_tqaui_render_meta_row' ) ) : ?>
		<?php
		echo anteenti_tqaui_render_meta_row(
			$meta_items,
			array(
				'context'    => 'question-card',
				'aria_label' => __( 'Question stats', 'anteenti-telugu-qa-ui' ),
			)
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		?>
	<?php else : ?>
		<div class="anteenti-question-card__stats" aria-label="<?php esc_attr_e( 'Question stats', 'anteenti-telugu-qa-ui' ); ?>">
			<?php foreach ( $meta_items as $meta_item ) : ?>
				<span class="anteenti-question-card__stat">
					<span class="anteenti-question-card__stat-value"><?php echo esc_html( $meta_item['value'] ); ?></span>
					<span class="anteenti-question-card__stat-label"><?php echo esc_html( $meta_item['label'] ); ?></span>
				</span>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
<?php endif; ?>

					<?php if ( ! empty( $args['show_cta'] ) ) : ?>
						<a class="anteenti-question-card__cta" href="<?php echo esc_url( $question['answer_url'] ); ?>">
							<?php esc_html_e( 'సమాధానం చదవండి', 'anteenti-telugu-qa-ui' ); ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>

		</article>

		<?php
		$output = ob_get_clean();
		return $output;
	}
}