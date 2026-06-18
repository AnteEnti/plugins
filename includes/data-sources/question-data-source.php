<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * Question Data Source
 *
 * Purpose:
 * Provides safe, reusable functions for reading question-related data.
 *
 * Architecture role:
 * Data Source files should only collect raw data from WordPress, AnsPress,
 * users, taxonomies, and post meta.
 *
 * They should not render HTML.
 * They should not decide layout.
 * They should not include CSS/JS.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'anteenti_qa_ui_get_question_id' ) ) {
	/**
	 * Safely resolve a question ID.
	 *
	 * @param int|WP_Post|null $question Optional question object or ID.
	 * @return int
	 */
	function anteenti_qa_ui_get_question_id( $question = null ) {
		if ( $question instanceof WP_Post ) {
			return absint( $question->ID );
		}

		if ( is_numeric( $question ) ) {
			return absint( $question );
		}

		$current_id = get_the_ID();

		return $current_id ? absint( $current_id ) : 0;
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_question_title' ) ) {
	/**
	 * Get question title.
	 *
	 * @param int|WP_Post|null $question Optional question object or ID.
	 * @return string
	 */
	function anteenti_qa_ui_get_question_title( $question = null ) {
		$question_id = anteenti_qa_ui_get_question_id( $question );

		if ( ! $question_id ) {
			return '';
		}

		return get_the_title( $question_id );
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_question_permalink' ) ) {
	/**
	 * Get question permalink.
	 *
	 * @param int|WP_Post|null $question Optional question object or ID.
	 * @return string
	 */
	function anteenti_qa_ui_get_question_permalink( $question = null ) {
		$question_id = anteenti_qa_ui_get_question_id( $question );

		if ( ! $question_id ) {
			return '';
		}

		return get_permalink( $question_id );
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_question_excerpt' ) ) {
	/**
	 * Get a clean question excerpt.
	 *
	 * @param int|WP_Post|null $question Optional question object or ID.
	 * @param int              $length   Word limit.
	 * @return string
	 */
	function anteenti_qa_ui_get_question_excerpt( $question = null, $length = 28 ) {
		$question_id = anteenti_qa_ui_get_question_id( $question );

		if ( ! $question_id ) {
			return '';
		}

		$content = get_post_field( 'post_content', $question_id );

		if ( empty( $content ) ) {
			return '';
		}

		$content = wp_strip_all_tags( strip_shortcodes( $content ) );

		return wp_trim_words( $content, absint( $length ), '...' );
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_question_author_id' ) ) {
	/**
	 * Get question author ID.
	 *
	 * @param int|WP_Post|null $question Optional question object or ID.
	 * @return int
	 */
	function anteenti_qa_ui_get_question_author_id( $question = null ) {
		$question_id = anteenti_qa_ui_get_question_id( $question );

		if ( ! $question_id ) {
			return 0;
		}

		return absint( get_post_field( 'post_author', $question_id ) );
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_question_author_name' ) ) {
	/**
	 * Get question author display name.
	 *
	 * @param int|WP_Post|null $question Optional question object or ID.
	 * @return string
	 */
	function anteenti_qa_ui_get_question_author_name( $question = null ) {
		$author_id = anteenti_qa_ui_get_question_author_id( $question );

		if ( ! $author_id ) {
			return '';
		}

		$user = get_userdata( $author_id );

		return $user ? $user->display_name : '';
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_question_date' ) ) {
	/**
	 * Get question published date.
	 *
	 * @param int|WP_Post|null $question Optional question object or ID.
	 * @return string
	 */
	function anteenti_qa_ui_get_question_date( $question = null ) {
		$question_id = anteenti_qa_ui_get_question_id( $question );

		if ( ! $question_id ) {
			return '';
		}

		return get_the_date( '', $question_id );
	}
}

if ( ! function_exists( 'anteenti_qa_ui_get_question_comment_count' ) ) {
	/**
	 * Get question comment/answer count fallback.
	 *
	 * Later this can be replaced with AnsPress-specific answer count if needed.
	 *
	 * @param int|WP_Post|null $question Optional question object or ID.
	 * @return int
	 */
	function anteenti_qa_ui_get_question_comment_count( $question = null ) {
		$question_id = anteenti_qa_ui_get_question_id( $question );

		if ( ! $question_id ) {
			return 0;
		}

		return absint( get_comments_number( $question_id ) );
	}
}