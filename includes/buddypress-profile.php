<?php
/**
 * AnteEnti BuddyPress profile redesign module.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check if current page is a BuddyPress user profile.
 */
if ( ! function_exists( 'anteenti_bp_profile_is_user_page' ) ) {
	function anteenti_bp_profile_is_user_page() {
		return function_exists( 'bp_is_user' ) && bp_is_user();
	}
}

/**
 * Get BuddyPress xProfile field data safely.
 */
if ( ! function_exists( 'anteenti_bp_profile_get_field' ) ) {
	function anteenti_bp_profile_get_field( $field_name, $user_id ) {
		if ( ! function_exists( 'xprofile_get_field_data' ) ) {
			return '';
		}

		$value = xprofile_get_field_data( $field_name, $user_id );

		if ( is_array( $value ) ) {
			$value = implode( ', ', array_filter( $value ) );
		}

		return trim( wp_strip_all_tags( (string) $value ) );
	}
}

/**
 * Get BuddyPress xProfile checkbox values safely as array.
 */
if ( ! function_exists( 'anteenti_bp_profile_get_field_array' ) ) {
	function anteenti_bp_profile_get_field_array( $field_name, $user_id ) {
		if ( ! function_exists( 'xprofile_get_field_data' ) ) {
			return array();
		}

		$value = xprofile_get_field_data( $field_name, $user_id );

		if ( empty( $value ) ) {
			return array();
		}

		if ( is_array( $value ) ) {
			return array_filter( array_map( 'trim', $value ) );
		}

		$items = explode( ',', wp_strip_all_tags( (string) $value ) );

		return array_filter( array_map( 'trim', $items ) );
	}
}

/**
 * Load BuddyPress profile CSS and JS.
 */
if ( ! function_exists( 'anteenti_bp_profile_enqueue_assets' ) ) {
	function anteenti_bp_profile_enqueue_assets() {
		if ( ! anteenti_bp_profile_is_user_page() ) {
			return;
		}

		$css_file = ANTEENTI_TQAUI_PATH . 'assets/css/bp-profile.css';
		$css_url  = ANTEENTI_TQAUI_URL . 'assets/css/bp-profile.css';

		if ( file_exists( $css_file ) ) {
			wp_enqueue_style(
				'anteenti-bp-profile',
				$css_url,
				array(),
				filemtime( $css_file )
			);
		}

		/**
		 * Optional JS file for BuddyPress profile enhancements.
		 * Create this file only if needed:
		 * assets/js/bp-profile.js
		 */
		$js_file = ANTEENTI_TQAUI_PATH . 'assets/js/bp-profile.js';
		$js_url  = ANTEENTI_TQAUI_URL . 'assets/js/bp-profile.js';

		if ( file_exists( $js_file ) ) {
			wp_enqueue_script(
				'anteenti-bp-profile',
				$js_url,
				array(),
				filemtime( $js_file ),
				true
			);
		}
	}
}

add_action( 'wp_enqueue_scripts', 'anteenti_bp_profile_enqueue_assets', 30 );

/**
 * Render custom profile hero before BuddyPress default header.
 *
 * Component Architecture Refactor:
 * This function now works as a bridge between BuddyPress and the reusable
 * Profile Card Component.
 *
 * Old flow:
 * includes/buddypress-profile.php rendered all profile hero HTML directly.
 *
 * New flow:
 * BuddyPress profile hook
 * ↓
 * anteenti_bp_profile_render_custom_header()
 * ↓
 * anteenti_tqaui_render_profile_card()
 * ↓
 * includes/components/profile-card.php
 * ↓
 * includes/connectors/profile-card-connector.php
 */
if ( ! function_exists( 'anteenti_bp_profile_render_custom_header' ) ) {
	function anteenti_bp_profile_render_custom_header() {
		if ( ! anteenti_bp_profile_is_user_page() ) {
			return;
		}

		if ( ! function_exists( 'bp_displayed_user_id' ) ) {
			return;
		}

		$user_id = absint( bp_displayed_user_id() );

		if ( ! $user_id ) {
			return;
		}

		if ( function_exists( 'anteenti_tqaui_render_profile_card' ) ) {
			echo anteenti_tqaui_render_profile_card( $user_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
}

add_action( 'bp_before_member_header', 'anteenti_bp_profile_render_custom_header', 5 );

/**
 * Telugu labels for BuddyPress profile navigation.
 *
 * Kept inside PHP but guarded to avoid redeclare fatal errors.
 */
if ( ! function_exists( 'anteenti_bp_profile_telugu_nav_labels' ) ) {
	function anteenti_bp_profile_telugu_nav_labels() {
		if ( ! anteenti_bp_profile_is_user_page() ) {
			return;
		}
		?>
		<script>
			document.addEventListener('DOMContentLoaded', function () {
var labelMap = {
	'user-activity': 'చర్యలు',
	'user-xprofile': 'ప్రొఫైల్',
	'user-notifications': 'నోటిఫికేషన్స్',
	'user-qa': 'ప్రశ్నలు & జవాబులు',
	'user-settings': 'సెట్టింగ్స్',
	'questions': 'ప్రశ్నలు',
	'answers': 'జవాబులు',
	'public': 'చూడండి',
	'edit': 'సవరించండి',
	'change-avatar': 'ఫోటో మార్చండి',
	'change-cover-image': 'కవర్ మార్చండి',
  'notifications-my-notifications': 'చూడని నోటిఫికేషన్స్',
	'read': 'చూసినవి',
  'general': 'సాధారణం',
'notifications': 'ఈమెయిల్',
'profile': 'ప్రొఫైల్ గోప్యత',
'data': 'డేటా ఎగుమతి',
  'notification-activity-new-mention-yes': 'అవును',
'notification-activity-new-mention-no': 'కాదు',
'notification-activity-new-reply-yes': 'అవును',
'notification-activity-new-reply-no': 'కాదు',
  'just-me': 'వ్యక్తిగతం',
'activity-mentions': 'మెన్షన్లు',
'activity-favs': 'ఇష్టమైనవి'
};

				Object.keys(labelMap).forEach(function (id) {
					var item = document.getElementById(id);

					if (item) {
						item.textContent = labelMap[id];
					}
				});
			});
		</script>
		<?php
	}
}

add_action( 'wp_footer', 'anteenti_bp_profile_telugu_nav_labels', 40 );