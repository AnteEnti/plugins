<?php
/**
 * AnteEnti custom BuddyPress member profile header.
 *
 * File path:
 * wp-content/plugins/anteenti-telugu-qa-ui/templates/buddypress/members/single/cover-image-header.php
 */

defined( 'ABSPATH' ) || exit;

$user_id      = bp_displayed_user_id();
$display_name = bp_get_displayed_user_fullname();
$username     = bp_get_displayed_user_username();
$user_domain  = bp_displayed_user_domain();

if ( empty( $display_name ) ) {
    $display_name = $username;
}

/**
 * Count user's AnsPress questions safely.
 */
$question_count = 0;

if ( post_type_exists( 'question' ) ) {
    $question_count = count_user_posts( $user_id, 'question', true );
}

/**
 * Count user's AnsPress answers safely.
 */
$answer_count = 0;

if ( post_type_exists( 'answer' ) ) {
    $answer_count = count_user_posts( $user_id, 'answer', true );
}

/**
 * Get profile/member joined date.
 */
$registered_date = '';
$user_data       = get_userdata( $user_id );

if ( $user_data && ! empty( $user_data->user_registered ) ) {
    $registered_date = date_i18n( 'F Y', strtotime( $user_data->user_registered ) );
}

/**
 * Basic fallback reputation.
 * Later we can connect this with AnsPress / GamiPress reputation.
 */
$reputation = 0;

if ( function_exists( 'ap_get_user_reputation' ) ) {
    $reputation = ap_get_user_reputation( $user_id );
}

/**
 * BuddyPress last active.
 */
$last_active = '';

if ( function_exists( 'bp_get_last_activity' ) ) {
    $last_active = bp_get_last_activity( $user_id );
}
?>

<div class="anteenti-profile-hero">

    <div class="anteenti-profile-pattern"></div>

    <div class="anteenti-profile-inner">

        <div class="anteenti-profile-avatar-wrap">
            <a href="<?php echo esc_url( $user_domain ); ?>" class="anteenti-profile-avatar-link">
                <?php
                echo bp_core_fetch_avatar(
                    array(
                        'item_id' => $user_id,
                        'type'    => 'full',
                        'width'   => 120,
                        'height'  => 120,
                        'class'   => 'anteenti-profile-avatar',
                        'alt'     => esc_attr( sprintf( 'Profile picture of %s', $display_name ) ),
                    )
                );
                ?>
            </a>
        </div>

        <div class="anteenti-profile-info">

            <h1 class="anteenti-profile-name">
                <?php echo esc_html( $display_name ); ?>
            </h1>

            <div class="anteenti-profile-username">
                @<?php echo esc_html( $username ); ?>
            </div>

            <p class="anteenti-profile-bio">
                తెలుగు ప్రశ్నలు, జవాబులు మరియు కమ్యూనిటీ చర్చల్లో పాల్గొనే సభ్యుడు.
            </p>

            <div class="anteenti-profile-meta">
                <span>📍 Telugu Community</span>

                <?php if ( ! empty( $registered_date ) ) : ?>
                    <span>📅 Joined <?php echo esc_html( $registered_date ); ?></span>
                <?php endif; ?>

                <?php if ( ! empty( $last_active ) ) : ?>
                    <span>🟢 <?php echo esc_html( $last_active ); ?></span>
                <?php endif; ?>
            </div>

        </div>

        <div class="anteenti-profile-actions">

            <?php if ( function_exists( 'bp_is_my_profile' ) && bp_is_my_profile() ) : ?>

                <a class="anteenti-profile-btn anteenti-profile-btn-primary" href="<?php echo esc_url( trailingslashit( $user_domain . 'profile/edit' ) ); ?>">
                    Edit Profile
                </a>

            <?php else : ?>

                <a class="anteenti-profile-btn anteenti-profile-btn-primary" href="#">
                    Follow
                </a>

                <?php if ( function_exists( 'bp_is_active' ) && bp_is_active( 'messages' ) ) : ?>
                    <a class="anteenti-profile-btn anteenti-profile-btn-outline" href="<?php echo esc_url( trailingslashit( $user_domain . 'messages/compose' ) ); ?>">
                        Message
                    </a>
                <?php endif; ?>

            <?php endif; ?>

        </div>

    </div>

    <div class="anteenti-profile-stats">

        <div class="anteenti-profile-stat">
            <strong><?php echo esc_html( number_format_i18n( $question_count ) ); ?></strong>
            <span>ప్రశ్నలు</span>
        </div>

        <div class="anteenti-profile-stat">
            <strong><?php echo esc_html( number_format_i18n( $answer_count ) ); ?></strong>
            <span>జవాబులు</span>
        </div>

        <div class="anteenti-profile-stat">
            <strong><?php echo esc_html( number_format_i18n( $reputation ) ); ?></strong>
            <span>రిప్యూటేషన్</span>
        </div>

        <div class="anteenti-profile-stat">
            <strong>0</strong>
            <span>ఫాలోవర్స్</span>
        </div>

    </div>

    <div class="anteenti-profile-chips">
        <span>🏆 టాప్ కాంట్రిబ్యూటర్</span>
        <span>💬 ప్రశ్నలు అడిగేవారు</span>
        <span>🌱 కమ్యూనిటీ సభ్యుడు</span>
        <span>📚 తెలుగు జ్ఞానం</span>
    </div>

</div>