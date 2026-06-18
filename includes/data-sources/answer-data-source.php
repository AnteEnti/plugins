<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * Answer Data Source
 *
 * Purpose:
 * Provides safe, reusable functions for reading answer-related data.
 *
 * Data Source files should not render HTML.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'anteenti_qa_ui_get_answer_id' ) ) {
	/**
	 * Safely resolve an answer ID.
	 *
	 * @param int|WP_Post|null $answer Optional answer object or ID.
	 * @return int
	 */
	function anteenti_qa_ui_get_answer_id( $answer = null ) {
		if ( $answer instanceof WP_Post ) {
			return absint( $answer->ID );
		}

		if ( is_numeric( $answer ) ) {
			return absint( $answer );
		}

		$current_id = get_the_ID();

		return $current_id ? absint( $current_id ) : 0;
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_answer_content' ) ) {
	/**
	 * Get answer content.
	 *
	 * @param int|WP_Post|null $answer Optional answer object or ID.
	 * @return string
	 */
	function anteenti_qa_ui_get_answer_content( $answer = null ) {
		$answer_id = anteenti_qa_ui_get_answer_id( $answer );

		if ( ! $answer_id ) {
			return '';
		}

		return apply_filters( 'the_content', get_post_field( 'post_content', $answer_id ) );
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_answer_excerpt' ) ) {
	/**
	 * Get answer excerpt.
	 *
	 * @param int|WP_Post|null $answer Optional answer object or ID.
	 * @param int              $length Word limit.
	 * @return string
	 */
	function anteenti_qa_ui_get_answer_excerpt( $answer = null, $length = 32 ) {
		$answer_id = anteenti_qa_ui_get_answer_id( $answer );

		if ( ! $answer_id ) {
			return '';
		}

		$content = get_post_field( 'post_content', $answer_id );

		if ( empty( $content ) ) {
			return '';
		}

		$content = wp_strip_all_tags( strip_shortcodes( $content ) );

		return wp_trim_words( $content, absint( $length ), '...' );
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_answer_author_id' ) ) {
	/**
	 * Get answer author ID.
	 *
	 * @param int|WP_Post|null $answer Optional answer object or ID.
	 * @return int
	 */
	function anteenti_qa_ui_get_answer_author_id( $answer = null ) {
		$answer_id = anteenti_qa_ui_get_answer_id( $answer );

		if ( ! $answer_id ) {
			return 0;
		}

		return absint( get_post_field( 'post_author', $answer_id ) );
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_answer_author_name' ) ) {
	/**
	 * Get answer author display name.
	 *
	 * @param int|WP_Post|null $answer Optional answer object or ID.
	 * @return string
	 */
	function anteenti_qa_ui_get_answer_author_name( $answer = null ) {
		$author_id = anteenti_qa_ui_get_answer_author_id( $answer );

		if ( ! $author_id ) {
			return '';
		}

		$user = get_userdata( $author_id );

		return $user ? $user->display_name : '';
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_answer_date' ) ) {
	/**
	 * Get answer published date.
	 *
	 * @param int|WP_Post|null $answer Optional answer object or ID.
	 * @return string
	 */
	function anteenti_qa_ui_get_answer_date( $answer = null ) {
		$answer_id = anteenti_qa_ui_get_answer_id( $answer );

		if ( ! $answer_id ) {
			return '';
		}

		return get_the_date( '', $answer_id );
	}
}