<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * AnsPress Data Source
 *
 * Purpose:
 * Provides safe reusable functions for reading AnsPress-specific data.
 *
 * Architecture role:
 * Data Source files collect raw/plugin data.
 * They should not render final HTML.
 * They should not decide layout.
 *
 * This file safely wraps AnsPress functions so connectors do not need
 * to directly depend on AnsPress everywhere.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'anteenti_qa_ui_ap_can_view_question' ) ) {
	/**
	 * Check whether current user can view a question.
	 *
	 * @param int $question_id Question post ID.
	 * @return bool
	 */
	function anteenti_qa_ui_ap_can_view_question( $question_id ) {
		$question_id = absint( $question_id );

		if ( ! $question_id ) {
			return false;
		}

		if ( function_exists( 'ap_user_can_view_post' ) ) {
			return (bool) ap_user_can_view_post( $question_id );
		}

		return true;
	}
}

if ( ! function_exists( 'anteenti_qa_ui_ap_can_read_answer' ) ) {
	/**
	 * Check whether current user can read an answer.
	 *
	 * Note:
	 * Some AnsPress permission functions rely on loop/global context.
	 *
	 * @param int $answer_id Answer post ID.
	 * @return bool
	 */
	function anteenti_qa_ui_ap_can_read_answer( $answer_id = 0 ) {
		$answer_id = absint( $answer_id );

		if ( function_exists( 'ap_user_can_read_answer' ) ) {
			return (bool) ap_user_can_read_answer();
		}

		return true;
	}
}

if ( ! function_exists( 'anteenti_qa_ui_ap_get_answers_count' ) ) {
	/**
	 * Get AnsPress answer count for a question.
	 *
	 * @param int $question_id Question post ID.
	 * @return int
	 */
	function anteenti_qa_ui_ap_get_answers_count( $question_id ) {
		$question_id = absint( $question_id );

		if ( ! $question_id ) {
			return 0;
		}

		if ( function_exists( 'ap_get_answers_count' ) ) {
			return absint( ap_get_answers_count( $question_id ) );
		}

		return absint( get_comments_number( $question_id ) );
	}
}

if ( ! function_exists( 'anteenti_qa_ui_ap_get_votes_count' ) ) {
	/**
	 * Get AnsPress net vote count for a post.
	 *
	 * @param int $post_id Question/answer post ID.
	 * @return int
	 */
	function anteenti_qa_ui_ap_get_votes_count( $post_id ) {
		$post_id = absint( $post_id );

		if ( ! $post_id ) {
			return 0;
		}

		if ( function_exists( 'ap_get_votes_net' ) ) {
			return (int) ap_get_votes_net( $post_id );
		}

		return 0;
	}
}

if ( ! function_exists( 'anteenti_qa_ui_ap_get_question_views_count' ) ) {
	/**
	 * Get AnsPress question views count.
	 *
	 * @param int $question_id Question post ID.
	 * @return int
	 */
	function anteenti_qa_ui_ap_get_question_views_count( $question_id ) {
		$question_id = absint( $question_id );

		if ( ! $question_id ) {
			return 0;
		}

		$views_count = 0;

		if ( function_exists( 'ap_get_post_field' ) ) {
			$views_count = absint( ap_get_post_field( 'views', $question_id ) );
		}

		if ( function_exists( 'ap_get_views' ) ) {
			$table_views = absint( ap_get_views( $question_id, 'question' ) );
			$views_count = max( $views_count, $table_views );
		}

		return $views_count;
	}
}

if ( ! function_exists( 'anteenti_qa_ui_ap_question_has_selected_answer' ) ) {
	/**
	 * Check whether a question has a selected/best answer.
	 *
	 * @param int $question_id Question post ID.
	 * @return bool
	 */
	function anteenti_qa_ui_ap_question_has_selected_answer( $question_id ) {
		$question_id = absint( $question_id );

		if ( ! $question_id ) {
			return false;
		}

		if ( function_exists( 'ap_have_answer_selected' ) ) {
			return (bool) ap_have_answer_selected( $question_id );
		}

		return false;
	}
}

if ( ! function_exists( 'anteenti_qa_ui_ap_is_selected_answer' ) ) {
	/**
	 * Check whether current answer is selected/best answer.
	 *
	 * Note:
	 * AnsPress ap_is_selected() may depend on loop/global context.
	 *
	 * @param int $answer_id Answer post ID.
	 * @return bool
	 */
	function anteenti_qa_ui_ap_is_selected_answer( $answer_id = 0 ) {
		if ( function_exists( 'ap_is_selected' ) ) {
			return (bool) ap_is_selected();
		}

		return false;
	}
}

if ( ! function_exists( 'anteenti_qa_ui_ap_get_user_url' ) ) {
	/**
	 * Get AnsPress user profile URL if available.
	 *
	 * @param int $user_id User ID.
	 * @return string
	 */
	function anteenti_qa_ui_ap_get_user_url( $user_id ) {
		$user_id = absint( $user_id );

		if ( ! $user_id ) {
			return '#';
		}

		if ( function_exists( 'ap_user_link' ) ) {
			$user_url = ap_user_link( $user_id );

			if ( ! empty( $user_url ) ) {
				return $user_url;
			}
		}

		return get_author_posts_url( $user_id );
	}
}

if ( ! function_exists( 'anteenti_qa_ui_ap_get_answer_url' ) ) {
	/**
	 * Get answer section URL for a question.
	 *
	 * @param int $question_id Question post ID.
	 * @return string
	 */
	function anteenti_qa_ui_ap_get_answer_url( $question_id ) {
		$question_id = absint( $question_id );

		if ( ! $question_id ) {
			return '#';
		}

		$question_link = get_permalink( $question_id );

		if ( empty( $question_link ) ) {
			$question_link = '#';
		}

		$answer_link = $question_link . '#answers';

		if ( function_exists( 'ap_answers_link' ) ) {
			$possible_answer_link = ap_answers_link();

			if ( ! empty( $possible_answer_link ) ) {
				$answer_link = $possible_answer_link;
			}
		}

		return $answer_link;
	}
}

if ( ! function_exists( 'anteenti_qa_ui_ap_get_posted_time_text' ) ) {
	/**
	 * Get AnsPress-style posted time text.
	 *
	 * @param int $post_id Question/answer post ID.
	 * @return string
	 */
	function anteenti_qa_ui_ap_get_posted_time_text( $post_id ) {
		$post_id = absint( $post_id );

		if ( ! $post_id ) {
			return '';
		}

		if ( function_exists( 'ap_human_time' ) && function_exists( 'ap_get_time' ) ) {
			return sprintf(
				/* translators: %s: human readable posted time. */
				__( 'Posted %s', 'anteenti-telugu-qa-ui' ),
				ap_human_time( ap_get_time( $post_id, 'U' ) )
			);
		}

		return sprintf(
			/* translators: %s: human readable posted time. */
			__( 'Posted %s ago', 'anteenti-telugu-qa-ui' ),
			human_time_diff( get_the_time( 'U', $post_id ), current_time( 'timestamp' ) )
		);
	}
}

if ( ! function_exists( 'anteenti_qa_ui_ap_get_user_reputation' ) ) {
	/**
	 * Get AnsPress user reputation.
	 *
	 * @param int $user_id User ID.
	 * @return int
	 */
	function anteenti_qa_ui_ap_get_user_reputation( $user_id ) {
		$user_id = absint( $user_id );

		if ( ! $user_id ) {
			return 0;
		}

		if ( function_exists( 'ap_get_user_reputation' ) ) {
			return absint( ap_get_user_reputation( $user_id ) );
		}

		return 0;
	}
}

if ( ! function_exists( 'anteenti_qa_ui_ap_is_question_voting_disabled' ) ) {
	/**
	 * Check whether question voting is disabled in AnsPress settings.
	 *
	 * @return bool
	 */
	function anteenti_qa_ui_ap_is_question_voting_disabled() {
		if ( function_exists( 'ap_opt' ) && ap_opt( 'disable_voting_on_question' ) ) {
			return true;
		}

		return false;
	}
}