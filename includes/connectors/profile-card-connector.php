<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * File: includes/connectors/profile-card-connector.php
 * Connector: Profile Card Connector v3
 *
 * Purpose:
 * Prepares clean, card-ready data for the Profile Card Component.
 *
 * Architecture role:
 * Profile Data Source  -> collects raw WordPress/BuddyPress user data
 * AnsPress Data Source -> collects AnsPress-specific user data
 * Connector            -> prepares profile-card-ready data
 * Component            -> renders HTML
 *
 * Important:
 * - Keep anteenti_tqaui_get_profile_card_data() unchanged because existing profile rendering uses it.
 * - This file should not render final profile card HTML directly.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'anteenti_tqaui_profile_card_get_field' ) ) {
	/**
	 * Get BuddyPress xProfile field safely.
	 *
	 * @param string $field_name Field name.
	 * @param int    $user_id    User ID.
	 * @return string
	 */
	function anteenti_tqaui_profile_card_get_field( $field_name, $user_id ) {
		$user_id    = absint( $user_id );
		$field_name = sanitize_text_field( $field_name );

		if ( ! $user_id || empty( $field_name ) || ! function_exists( 'xprofile_get_field_data' ) ) {
			return '';
		}

		$value = xprofile_get_field_data( $field_name, $user_id );

		if ( is_array( $value ) ) {
			$value = implode( ', ', array_filter( $value ) );
		}

		return trim( wp_strip_all_tags( (string) $value ) );
	}
}

if ( ! function_exists( 'anteenti_tqaui_profile_card_get_field_array' ) ) {
	/**
	 * Get BuddyPress xProfile field safely as array.
	 *
	 * @param string $field_name Field name.
	 * @param int    $user_id    User ID.
	 * @return array
	 */
	function anteenti_tqaui_profile_card_get_field_array( $field_name, $user_id ) {
		$user_id    = absint( $user_id );
		$field_name = sanitize_text_field( $field_name );

		if ( ! $user_id || empty( $field_name ) || ! function_exists( 'xprofile_get_field_data' ) ) {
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

if ( ! function_exists( 'anteenti_tqaui_get_profile_card_data' ) ) {
	/**
	 * Get Profile Card data.
	 *
	 * @param int|WP_User|null $user User ID or user object.
	 * @return array
	 */
	function anteenti_tqaui_get_profile_card_data( $user = 0 ) {
		$user_id = 0;

		/**
		 * Resolve user ID.
		 *
		 * Priority:
		 * 1. Given user ID/object
		 * 2. BuddyPress displayed user
		 * 3. Current logged-in user fallback from Profile Data Source
		 */
		if ( $user instanceof WP_User ) {
			$user_id = absint( $user->ID );
		} elseif ( is_numeric( $user ) ) {
			$user_id = absint( $user );
		}

		if ( ! $user_id && function_exists( 'bp_displayed_user_id' ) ) {
			$user_id = absint( bp_displayed_user_id() );
		}

		if ( ! $user_id && function_exists( 'anteenti_qa_ui_get_user_id' ) ) {
			$user_id = anteenti_qa_ui_get_user_id();
		}

		if ( ! $user_id ) {
			return array();
		}

		$user_data = get_userdata( $user_id );

		if ( ! $user_data ) {
			return array();
		}

		/**
		 * Basic profile data from Profile Data Source.
		 */
		$display_name = function_exists( 'anteenti_qa_ui_get_user_display_name' )
			? anteenti_qa_ui_get_user_display_name( $user_id )
			: $user_data->display_name;

		$username = $user_data->user_login;

		$user_domain = function_exists( 'anteenti_qa_ui_get_user_profile_url' )
			? anteenti_qa_ui_get_user_profile_url( $user_id )
			: get_author_posts_url( $user_id );

		/**
		 * BuddyPress displayed profile values should win on BuddyPress profile pages.
		 */
		if ( function_exists( 'bp_get_displayed_user_fullname' ) ) {
			$bp_display_name = bp_get_displayed_user_fullname();

			if ( ! empty( $bp_display_name ) ) {
				$display_name = $bp_display_name;
			}
		}

		if ( function_exists( 'bp_get_displayed_user_username' ) ) {
			$bp_username = bp_get_displayed_user_username();

			if ( ! empty( $bp_username ) ) {
				$username = $bp_username;
			}
		}

		if ( function_exists( 'bp_displayed_user_domain' ) ) {
			$bp_user_domain = bp_displayed_user_domain();

			if ( ! empty( $bp_user_domain ) ) {
				$user_domain = $bp_user_domain;
			}
		}

		/**
		 * BuddyPress xProfile fields.
		 *
		 * These stay in connector for now because they are profile-card-specific.
		 */
		$bio                = anteenti_tqaui_profile_card_get_field( 'Bio', $user_id );
		$location           = anteenti_tqaui_profile_card_get_field( 'Location', $user_id );
		$native_place       = anteenti_tqaui_profile_card_get_field( 'Native Place', $user_id );
		$profession         = anteenti_tqaui_profile_card_get_field( 'Profession', $user_id );
		$preferred_language = anteenti_tqaui_profile_card_get_field( 'Preferred Language', $user_id );
		$interested_topics  = anteenti_tqaui_profile_card_get_field_array( 'Interested Topics', $user_id );

		if ( empty( $bio ) ) {
			$bio = 'తెలుగు ప్రశ్నలు, జవాబులు మరియు కమ్యూనిటీ చర్చల్లో పాల్గొనే సభ్యుడు.';
		}

		if ( empty( $location ) ) {
			$location = 'Telugu Community';
		}

		/**
		 * AnsPress activity counts.
		 */
		$question_count = post_type_exists( 'question' ) ? count_user_posts( $user_id, 'question', true ) : 0;
		$answer_count   = post_type_exists( 'answer' ) ? count_user_posts( $user_id, 'answer', true ) : 0;

		/**
		 * AnsPress reputation from AnsPress Data Source.
		 */
		$reputation = function_exists( 'anteenti_qa_ui_ap_get_user_reputation' )
			? anteenti_qa_ui_ap_get_user_reputation( $user_id )
			: 0;

		/**
		 * Registered date.
		 *
		 * Profile Data Source returns site date format.
		 * For profile card, we want month + year display.
		 */
		$registered_date = '';

		if ( ! empty( $user_data->user_registered ) ) {
			$registered_date = date_i18n( 'F Y', strtotime( $user_data->user_registered ) );
		} elseif ( function_exists( 'anteenti_qa_ui_get_user_registered_date' ) ) {
			$registered_date = anteenti_qa_ui_get_user_registered_date( $user_id );
		}

		/**
		 * BuddyPress last active text.
		 */
		$last_active = '';

		if ( function_exists( 'bp_get_last_activity' ) ) {
			$last_active = bp_get_last_activity( $user_id );
		}

		/**
		 * Current profile owner check.
		 */
		$is_my_profile = false;

		if ( function_exists( 'bp_is_my_profile' ) ) {
			$is_my_profile = (bool) bp_is_my_profile();
		} elseif ( get_current_user_id() && get_current_user_id() === $user_id ) {
			$is_my_profile = true;
		}

		/**
		 * Profile actions.
		 */
		$edit_profile_url = '#';

		if ( ! empty( $user_domain ) ) {
			$edit_profile_url = trailingslashit( $user_domain . 'profile/edit' );
		}

		$message_url = '';

		if ( ! empty( $user_domain ) && function_exists( 'bp_is_active' ) && bp_is_active( 'messages' ) ) {
			$message_url = trailingslashit( $user_domain . 'messages/compose' );
		}

		/**
		 * Avatar.
		 *
		 * Prefer BuddyPress avatar for BuddyPress profile pages.
		 */
		$avatar_html = '';

		if ( function_exists( 'bp_core_fetch_avatar' ) ) {
			$avatar_html = bp_core_fetch_avatar(
				array(
					'item_id' => $user_id,
					'type'    => 'full',
					'width'   => 120,
					'height'  => 120,
					'class'   => 'anteenti-profile-avatar',
					'alt'     => esc_attr( sprintf( 'Profile picture of %s', $display_name ) ),
				)
			);
		} elseif ( function_exists( 'anteenti_qa_ui_get_user_avatar' ) ) {
			$avatar_html = anteenti_qa_ui_get_user_avatar( $user_id, 120 );
		} else {
			$avatar_html = get_avatar( $user_id, 120, '', $display_name, array( 'class' => 'anteenti-profile-avatar' ) );
		}

		/**
		 * Profile meta row items.
		 */
		$meta_items = array();

		if ( ! empty( $location ) ) {
			$meta_items[] = '📍 ' . $location;
		}

		if ( ! empty( $native_place ) ) {
			$meta_items[] = '🏡 ' . $native_place;
		}

		if ( ! empty( $profession ) ) {
			$meta_items[] = '💼 ' . $profession;
		}

		if ( ! empty( $registered_date ) ) {
			$meta_items[] = '📅 Joined ' . $registered_date;
		}

		if ( ! empty( $last_active ) ) {
			$meta_items[] = '🟢 ' . $last_active;
		}

		if ( ! empty( $preferred_language ) ) {
			$meta_items[] = '🌐 ' . $preferred_language;
		}

		/**
		 * Profile chips.
		 */
		$chips = array();

		if ( ! empty( $interested_topics ) ) {
			foreach ( $interested_topics as $topic ) {
				$chips[] = '🏷️ ' . $topic;
			}
		} else {
			$chips = array(
				'🏆 టాప్ కాంట్రిబ్యూటర్',
				'💬 ప్రశ్నలు అడిగేవారు',
				'🌱 కమ్యూనిటీ సభ్యుడు',
				'📚 తెలుగు జ్ఞానం',
			);
		}

		return array(
			'user_id'          => $user_id,
			'display_name'     => $display_name,
			'username'         => $username,
			'user_domain'      => $user_domain,
			'avatar_html'      => $avatar_html,
			'bio'              => $bio,
			'meta_items'       => $meta_items,
			'chips'            => $chips,
			'question_count'   => absint( $question_count ),
			'answer_count'     => absint( $answer_count ),
			'reputation'       => absint( $reputation ),
			'follower_count'   => 0,
			'is_my_profile'    => $is_my_profile,
			'edit_profile_url' => $edit_profile_url,
			'message_url'      => $message_url,
		);
	}
}