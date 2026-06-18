<?php
/**
 * AnteEnti Telugu Q&A UI - Single Question Template.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$question_id = get_the_ID();

$author_id   = (int) get_post_field( 'post_author', $question_id );
$author_name = $author_id ? get_the_author_meta( 'display_name', $author_id ) : __( 'Anonymous', 'anteenti-telugu-qa-ui' );
$author_link = function_exists( 'ap_user_link' ) ? ap_user_link( $author_id ) : get_author_posts_url( $author_id );

$answers_count = function_exists( 'ap_get_answers_count' ) ? (int) ap_get_answers_count( $question_id ) : 0;

$views_count = 0;
if ( function_exists( 'ap_get_post_field' ) ) {
	$views_count = (int) ap_get_post_field( 'views', $question_id );
}

$votes_count = function_exists( 'ap_get_votes_net' ) ? (int) ap_get_votes_net( $question_id ) : 0;

$categories = get_the_terms( $question_id, 'question_category' );
$tags       = get_the_terms( $question_id, 'question_tag' );

$has_selected_answer = function_exists( 'ap_have_answer_selected' ) ? ap_have_answer_selected( $question_id ) : false;
?>

<section class="anteenti-home-layout anteenti-single-layout" aria-label="<?php esc_attr_e( 'Single question layout', 'anteenti-telugu-qa-ui' ); ?>">

	<?php
	if ( function_exists( 'anteenti_qa_render_left_sidebar' ) ) {
		anteenti_qa_render_left_sidebar();
	}
	?>

	<div class="anteenti-home-feed anteenti-single-feed">

		<div id="ap-single" class="ap-q anteenti-single-question-page clearfix" itemscope itemtype="https://schema.org/QAPage">

			<div class="ap-question-lr ap-row anteenti-single-question-row" itemscope itemtype="https://schema.org/Question" itemprop="mainEntity">
				<meta itemprop="@id" content="<?php echo esc_attr( $question_id ); ?>" />
				<meta itemprop="name" content="<?php echo esc_attr( get_the_title( $question_id ) ); ?>" />

				<div class="ap-q-left ap-col-12 anteenti-single-question-main">

					<article class="anteenti-single-question-card" ap="question" apid="<?php echo esc_attr( $question_id ); ?>">

						<div class="anteenti-single-question-card__crumbs">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'హోమ్', 'anteenti-telugu-qa-ui' ); ?></a>
							<span aria-hidden="true">›</span>

							<?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
								<a href="<?php echo esc_url( get_term_link( $categories[0] ) ); ?>">
									<?php echo esc_html( $categories[0]->name ); ?>
								</a>
							<?php else : ?>
								<span><?php esc_html_e( 'ప్రశ్న', 'anteenti-telugu-qa-ui' ); ?></span>
							<?php endif; ?>
						</div>

						<div class="anteenti-single-question-card__type">
							<span aria-hidden="true">❓</span>
							<span><?php esc_html_e( 'ప్రశ్న', 'anteenti-telugu-qa-ui' ); ?></span>
						</div>

						<h1 class="anteenti-single-question-card__title" itemprop="name">
							<?php echo esc_html( get_the_title( $question_id ) ); ?>
						</h1>

						<div class="anteenti-single-question-card__content question-content ap-q-content" itemprop="text">
							<?php the_content(); ?>
						</div>

						<div class="anteenti-single-question-card__topics">
							<?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
								<?php foreach ( array_slice( $categories, 0, 2 ) as $category ) : ?>
									<a class="anteenti-single-question-card__pill" href="<?php echo esc_url( get_term_link( $category ) ); ?>">
										<?php echo esc_html( $category->name ); ?>
									</a>
								<?php endforeach; ?>
							<?php endif; ?>

							<?php if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) : ?>
								<?php foreach ( array_slice( $tags, 0, 3 ) as $tag ) : ?>
									<a class="anteenti-single-question-card__pill" href="<?php echo esc_url( get_term_link( $tag ) ); ?>">
										<?php echo esc_html( $tag->name ); ?>
									</a>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>

						<div class="anteenti-single-question-card__author-row">
							<a class="anteenti-single-question-card__author" href="<?php echo esc_url( $author_link ); ?>">
								<span class="anteenti-single-question-card__avatar">
									<?php echo get_avatar( $author_id, 34 ); ?>
								</span>

								<span>
									<strong><?php echo esc_html( $author_name ); ?></strong>
									<small>
										<?php
										echo esc_html(
											sprintf(
												__( 'Posted %s', 'anteenti-telugu-qa-ui' ),
												function_exists( 'ap_human_time' ) ? ap_human_time( ap_get_time( $question_id, 'U' ) ) : human_time_diff( get_the_time( 'U', $question_id ), current_time( 'timestamp' ) ) . ' ago'
											)
										);
										?>
									</small>
								</span>
							</a>

							<?php if ( $has_selected_answer ) : ?>
								<span class="anteenti-single-question-card__verified">
									<span aria-hidden="true">✓</span>
									<?php esc_html_e( 'ధృవీకరించిన సమాధానం', 'anteenti-telugu-qa-ui' ); ?>
								</span>
							<?php endif; ?>
						</div>

						<div class="anteenti-single-question-card__bottom">
	<div class="anteenti-single-question-card__meta-line">

		<div class="anteenti-single-question-card__stats">
			<span>
				<strong itemprop="answerCount"><?php echo esc_html( $answers_count ); ?></strong>
				<?php esc_html_e( 'సమాధానాలు', 'anteenti-telugu-qa-ui' ); ?>
			</span>

			<span>
				<strong><?php echo esc_html( $views_count ); ?></strong>
				<?php esc_html_e( 'వీక్షణలు', 'anteenti-telugu-qa-ui' ); ?>
			</span>
		</div>

		<div class="anteenti-single-question-card__vote">
			<span class="anteenti-vote-label">
				<?php esc_html_e( 'ఓటు', 'anteenti-telugu-qa-ui' ); ?>
			</span>
			<?php ap_vote_btn(); ?>
		</div>

	</div>

	<a class="anteenti-single-question-card__answer-btn" href="#answer-form-c">
		<?php esc_html_e( 'సమాధానం ఇవ్వండి', 'anteenti-telugu-qa-ui' ); ?>
	</a>
</div>

						<div class="anteenti-single-question-card__footer">
							<?php ap_post_actions_buttons(); ?>
							<?php do_action( 'ap_post_footer' ); ?>
						</div>

						<?php ap_post_comments(); ?>

					</article>

					<?php do_action( 'ap_before_answers' ); ?>

					<div class="anteenti-single-answers-section">
						<?php ap_answers(); ?>
					</div>

					<div class="anteenti-single-answer-form-section">
						<?php ap_get_template_part( 'answer-form' ); ?>
					</div>

				</div>
			</div>
		</div>
	</div>

	<?php
	if ( function_exists( 'anteenti_qa_render_right_sidebar' ) ) {
		anteenti_qa_render_right_sidebar();
	}
	?>

</section>