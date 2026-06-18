<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * Profile Data Source
 *
 * Purpose:
 * Provides safe, reusable functions for reading user/profile data.
 *
 * Future use:
 * - BuddyPress profile cards
 * - Author cards
 * - GamiPress rank/badge connectors
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'anteenti_qa_ui_get_user_id' ) ) {
	/**
	 * Safely resolve a user ID.
	 *
	 * @param int|WP_User|null $user Optional user object or ID.
	 * @return int
	 */
	function anteenti_qa_ui_get_user_id( $user = null ) {
		if ( $user instanceof WP_User ) {
			return absint( $user->ID );
		}

		if ( is_numeric( $user ) ) {
			return absint( $user );
		}

		return get_current_user_id() ? absint( get_current_user_id() ) : 0;
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_user_display_name' ) ) {
	/**
	 * Get user display name.
	 *
	 * @param int|WP_User|null $user Optional user object or ID.
	 * @return string
	 */
	function anteenti_qa_ui_get_user_display_name( $user = null ) {
		$user_id = anteenti_qa_ui_get_user_id( $user );

		if ( ! $user_id ) {
			return '';
		}

		$user_data = get_userdata( $user_id );

		return $user_data ? $user_data->display_name : '';
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_user_profile_url' ) ) {
	/**
	 * Get user profile URL.
	 *
	 * BuddyPress profile URL is preferred when BuddyPress is active.
	 *
	 * @param int|WP_User|null $user Optional user object or ID.
	 * @return string
	 */
	function anteenti_qa_ui_get_user_profile_url( $user = null ) {
		$user_id = anteenti_qa_ui_get_user_id( $user );

		if ( ! $user_id ) {
			return '';
		}

		if ( function_exists( 'bp_core_get_user_domain' ) ) {
			return bp_core_get_user_domain( $user_id );
		}

		return get_author_posts_url( $user_id );
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_user_avatar' ) ) {
	/**
	 * Get user avatar HTML.
	 *
	 * @param int|WP_User|null $user Optional user object or ID.
	 * @param int              $size Avatar size.
	 * @return string
	 */
	function anteenti_qa_ui_get_user_avatar( $user = null, $size = 96 ) {
		$user_id = anteenti_qa_ui_get_user_id( $user );

		if ( ! $user_id ) {
			return '';
		}

		return get_avatar( $user_id, absint( $size ) );
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_user_registered_date' ) ) {
	/**
	 * Get user registered date.
	 *
	 * @param int|WP_User|null $user Optional user object or ID.
	 * @return string
	 */
	function anteenti_qa_ui_get_user_registered_date( $user = null ) {
		$user_id = anteenti_qa_ui_get_user_id( $user );

		if ( ! $user_id ) {
			return '';
		}

		$user_data = get_userdata( $user_id );

		if ( ! $user_data || empty( $user_data->user_registered ) ) {
			return '';
		}

		return date_i18n( get_option( 'date_format' ), strtotime( $user_data->user_registered ) );
	}
}