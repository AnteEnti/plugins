<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * File: includes/components/profile-card.php
 * Component: Profile Card Component v1
 *
 * Explanation:
 * This file renders the reusable Profile Card / Profile Hero component.
 *
 * Earlier, the profile hero HTML was rendered directly inside:
 *
 * includes/buddypress-profile.php
 *
 * That made the BuddyPress module responsible for both logic and UI markup.
 *
 * New flow:
 *
 * BuddyPress profile page
 * ↓
 * includes/buddypress-profile.php
 * ↓
 * anteenti_tqaui_render_profile_card()
 * ↓
 * includes/components/profile-card.php
 * ↓
 * includes/connectors/profile-card-connector.php
 *
 * This component keeps the same existing CSS class names:
 *
 * - anteenti-profile-hero
 * - anteenti-profile-inner
 * - anteenti-profile-avatar
 * - anteenti-profile-info
 * - anteenti-profile-stats
 * - anteenti-profile-chips
 *
 * So the current profile design should remain stable.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'anteenti_tqaui_render_profile_card' ) ) {
	/**
	 * Render Profile Card Component.
	 *
	 * @param int   $user_id User ID.
	 * @param array $args    Optional component arguments.
	 * @return string
	 */
	function anteenti_tqaui_render_profile_card( $user_id = 0, $args = array() ) {
		$user_id = absint( $user_id );

		if ( ! function_exists( 'anteenti_tqaui_get_profile_card_data' ) ) {
			return '';
		}

		$profile = anteenti_tqaui_get_profile_card_data( $user_id );

		if ( empty( $profile ) || ! is_array( $profile ) ) {
			return '';
		}

		ob_start();
		?>

		<div
			class="anteenti-profile-hero anteenti-profile-hero--v1"
			data-anteenti-component="profile-card"
			data-anteenti-component-version="v1"
			data-anteenti-profile-user-id="<?php echo esc_attr( $profile['user_id'] ); ?>"
		>

			<div class="anteenti-profile-pattern"></div>

			<div class="anteenti-profile-inner">

				<div class="anteenti-profile-avatar-wrap">
					<a href="<?php echo esc_url( $profile['user_domain'] ); ?>" class="anteenti-profile-avatar-link">
						<?php echo wp_kses_post( $profile['avatar_html'] ); ?>
					</a>
				</div>

				<div class="anteenti-profile-info">

					<h1 class="anteenti-profile-name">
						<?php echo esc_html( $profile['display_name'] ); ?>
					</h1>

					<?php if ( ! empty( $profile['username'] ) ) : ?>
						<div class="anteenti-profile-username">
							@<?php echo esc_html( $profile['username'] ); ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $profile['bio'] ) ) : ?>
						<p class="anteenti-profile-bio">
							<?php echo esc_html( $profile['bio'] ); ?>
						</p>
					<?php endif; ?>

					<?php if ( ! empty( $profile['meta_items'] ) ) : ?>
						<div class="anteenti-profile-meta">
							<?php foreach ( $profile['meta_items'] as $meta_item ) : ?>
								<span><?php echo esc_html( $meta_item ); ?></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

				</div>

				<div class="anteenti-profile-actions">
					<?php if ( ! empty( $profile['is_my_profile'] ) ) : ?>

						<a class="anteenti-profile-btn anteenti-profile-btn-primary" href="<?php echo esc_url( $profile['edit_profile_url'] ); ?>">
							Edit Profile
						</a>

					<?php else : ?>

						<a class="anteenti-profile-btn anteenti-profile-btn-primary" href="#">
							Follow
						</a>

						<?php if ( ! empty( $profile['message_url'] ) ) : ?>
							<a class="anteenti-profile-btn anteenti-profile-btn-outline" href="<?php echo esc_url( $profile['message_url'] ); ?>">
								Message
							</a>
						<?php endif; ?>

					<?php endif; ?>
				</div>

			</div>

			<div class="anteenti-profile-stats">
				<div class="anteenti-profile-stat">
					<strong><?php echo esc_html( number_format_i18n( $profile['question_count'] ) ); ?></strong>
					<span>ప్రశ్నలు</span>
				</div>

				<div class="anteenti-profile-stat">
					<strong><?php echo esc_html( number_format_i18n( $profile['answer_count'] ) ); ?></strong>
					<span>జవాబులు</span>
				</div>

				<div class="anteenti-profile-stat">
					<strong><?php echo esc_html( number_format_i18n( $profile['reputation'] ) ); ?></strong>
					<span>రిప్యూటేషన్</span>
				</div>

				<div class="anteenti-profile-stat">
					<strong><?php echo esc_html( number_format_i18n( $profile['follower_count'] ) ); ?></strong>
					<span>ఫాలోవర్స్</span>
				</div>
			</div>

			<?php if ( ! empty( $profile['chips'] ) ) : ?>
				<div class="anteenti-profile-chips">
					<?php foreach ( $profile['chips'] as $chip ) : ?>
						<span><?php echo esc_html( $chip ); ?></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

		</div>

		<?php
		return ob_get_clean();
	}
}