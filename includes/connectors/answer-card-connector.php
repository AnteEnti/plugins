<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * File: includes/connectors/answer-card-connector.php
 * Connector: Answer Card Connector v3
 *
 * Purpose:
 * Prepares clean, card-ready data for the Answer Card Component.
 *
 * Architecture role:
 * Answer Data Source   -> collects raw WordPress answer data
 * AnsPress Data Source -> collects AnsPress-specific answer data
 * Connector            -> prepares card-ready data
 * Component            -> renders HTML
 *
 * Important:
 * - Keep anteenti_tqaui_get_answer_card_data() unchanged because templates/components use it.
 * - This file should not render final answer card HTML directly.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'anteenti_tqaui_get_answer_card_data' ) ) {
	/**
	 * Get Answer Card data.
	 *
	 * @param int|WP_Post|null $answer Answer post ID or object.
	 * @return array
	 */
	function anteenti_tqaui_get_answer_card_data( $answer = 0 ) {
		$answer_id = 0;

		if ( function_exists( 'anteenti_qa_ui_get_answer_id' ) ) {
			$answer_id = anteenti_qa_ui_get_answer_id( $answer );
		} else {
			if ( $answer instanceof WP_Post ) {
				$answer_id = absint( $answer->ID );
			} elseif ( is_numeric( $answer ) ) {
				$answer_id = absint( $answer );
			}

			if ( ! $answer_id ) {
				$answer_id = absint( get_the_ID() );
			}
		}

		if ( ! $answer_id ) {
			return array();
		}

		/**
		 * AnsPress permission check.
		 */
		if ( function_exists( 'anteenti_qa_ui_ap_can_read_answer' ) ) {
			if ( ! anteenti_qa_ui_ap_can_read_answer( $answer_id ) ) {
				return array();
			}
		} elseif ( function_exists( 'ap_user_can_read_answer' ) && ! ap_user_can_read_answer() ) {
			return array();
		}

		/**
		 * Author data from Answer Data Source.
		 */
		$author_id = function_exists( 'anteenti_qa_ui_get_answer_author_id' )
			? anteenti_qa_ui_get_answer_author_id( $answer_id )
			: absint( get_post_field( 'post_author', $answer_id ) );

		$author_name = function_exists( 'anteenti_qa_ui_get_answer_author_name' )
			? anteenti_qa_ui_get_answer_author_name( $answer_id )
			: '';

		if ( empty( $author_name ) ) {
			$author_name = __( 'Anonymous', 'anteenti-telugu-qa-ui' );
		}

		/**
		 * Author profile URL from AnsPress Data Source.
		 */
		$author_url = function_exists( 'anteenti_qa_ui_ap_get_user_url' )
			? anteenti_qa_ui_ap_get_user_url( $author_id )
			: '#';

		if ( '#' === $author_url && $author_id ) {
			$author_url = get_author_posts_url( $author_id );
		}

		/**
		 * Avatar.
		 *
		 * Keep avatar preparation here because the card decides the required size.
		 */
		$avatar_html = get_avatar( $author_id, 34 );

		/**
		 * Selected/best answer state from AnsPress Data Source.
		 */
		$is_selected = function_exists( 'anteenti_qa_ui_ap_is_selected_answer' )
			? anteenti_qa_ui_ap_is_selected_answer( $answer_id )
			: false;

		/**
		 * Comment count.
		 */
		$comment_count = absint( get_comments_number( $answer_id ) );

		/**
		 * Posted time from AnsPress Data Source.
		 */
		$posted_time = function_exists( 'anteenti_qa_ui_ap_get_posted_time_text' )
			? anteenti_qa_ui_ap_get_posted_time_text( $answer_id )
			: '';

		if ( empty( $posted_time ) ) {
			$posted_time = sprintf(
				/* translators: %s: human readable posted time. */
				__( 'Posted %s ago', 'anteenti-telugu-qa-ui' ),
				human_time_diff( get_the_time( 'U', $answer_id ), current_time( 'timestamp' ) )
			);
		}

		/**
		 * Answer URL.
		 */
		$answer_url = get_permalink( $answer_id );

		if ( empty( $answer_url ) ) {
			$answer_url = '#';
		}

		/**
		 * Optional prepared answer text.
		 *
		 * These are future-ready keys. Existing components can ignore them
		 * if they are not using them yet.
		 */
		$answer_excerpt = function_exists( 'anteenti_qa_ui_get_answer_excerpt' )
			? anteenti_qa_ui_get_answer_excerpt( $answer_id, 32 )
			: '';

		$answer_date = function_exists( 'anteenti_qa_ui_get_answer_date' )
			? anteenti_qa_ui_get_answer_date( $answer_id )
			: get_the_date( '', $answer_id );

		return array(
			'id'             => $answer_id,
			'author_id'      => $author_id,
			'author_name'    => $author_name,
			'author_url'     => $author_url,
			'avatar_html'    => $avatar_html,
			'is_selected'    => (bool) $is_selected,
			'comment_count'  => absint( $comment_count ),
			'posted_time'    => $posted_time,
			'url'            => $answer_url,

			/*
			 * Future-ready data.
			 */
			'answer_excerpt' => $answer_excerpt,
			'answer_date'    => $answer_date,
		);
	}
}