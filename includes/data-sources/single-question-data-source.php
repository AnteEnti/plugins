<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * File:
 * includes/data-sources/single-question-data-source.php
 *
 * Data Source:
 * Single Question Data Source v1
 *
 * Explanation:
 * This file fetches raw data needed for the single question page.
 *
 * It does not render HTML.
 * It does not control CSS.
 * It does not replace the current single-question.php template yet.
 *
 * Why this file exists:
 * The current single question template directly collects data from
 * WordPress, AnsPress, and taxonomy functions.
 *
 * This file begins moving that logic into the Data Sources layer.
 *
 * Target architecture:
 *
 * Single Question Page
 * ↓
 * Single Question Template
 * ↓
 * Single Question Card Component
 * ↓
 * Single Question Card Connector
 * ↓
 * Single Question Data Source
 * ↓
 * WordPress / AnsPress / Taxonomy Data Source
 *
 * Current status:
 * This file is safe to add because no template uses it yet.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


if ( ! function_exists( 'anteenti_tqaui_single_question_data_source_get_question_id' ) ) {
	/**
	 * Get the current question ID safely.
	 *
	 * @param int|null $question_id Optional question ID.
	 *
	 * @return int
	 */
	function anteenti_tqaui_single_question_data_source_get_question_id( $question_id = null ) {
		if ( ! empty( $question_id ) ) {
			return absint( $question_id );
		}

		return absint( get_the_ID() );
	}
}


if ( ! function_exists( 'anteenti_tqaui_single_question_data_source_get_title' ) ) {
	/**
	 * Get question title.
	 *
	 * @param int|null $question_id Optional question ID.
	 *
	 * @return string
	 */
	function anteenti_tqaui_single_question_data_source_get_title( $question_id = null ) {
		$question_id = anteenti_tqaui_single_question_data_source_get_question_id( $question_id );

		if ( empty( $question_id ) ) {
			return '';
		}

		return get_the_title( $question_id );
	}
}


if ( ! function_exists( 'anteenti_tqaui_single_question_data_source_get_author' ) ) {
	/**
	 * Get question author data.
	 *
	 * @param int|null $question_id Optional question ID.
	 *
	 * @return array
	 */
	function anteenti_tqaui_single_question_data_source_get_author( $question_id = null ) {
		$question_id = anteenti_tqaui_single_question_data_source_get_question_id( $question_id );

		if ( empty( $question_id ) ) {
			return array(
				'id'     => 0,
				'name'   => __( 'Anonymous', 'anteenti-telugu-qa-ui' ),
				'url'    => '',
				'avatar' => '',
			);
		}

		$author_id = absint( get_post_field( 'post_author', $question_id ) );

		if ( empty( $author_id ) ) {
			return array(
				'id'     => 0,
				'name'   => __( 'Anonymous', 'anteenti-telugu-qa-ui' ),
				'url'    => '',
				'avatar' => '',
			);
		}

		$author_name = get_the_author_meta( 'display_name', $author_id );
		$author_url  = function_exists( 'ap_user_link' ) ? ap_user_link( $author_id ) : get_author_posts_url( $author_id );
		$avatar      = get_avatar( $author_id, 34 );

		return array(
			'id'     => $author_id,
			'name'   => $author_name ? $author_name : __( 'Anonymous', 'anteenti-telugu-qa-ui' ),
			'url'    => $author_url,
			'avatar' => $avatar,
		);
	}
}


if ( ! function_exists( 'anteenti_tqaui_single_question_data_source_get_counts' ) ) {
	/**
	 * Get question counts.
	 *
	 * @param int|null $question_id Optional question ID.
	 *
	 * @return array
	 */
	function anteenti_tqaui_single_question_data_source_get_counts( $question_id = null ) {
		$question_id = anteenti_tqaui_single_question_data_source_get_question_id( $question_id );

		if ( empty( $question_id ) ) {
			return array(
				'answers' => 0,
				'views'   => 0,
				'votes'   => 0,
			);
		}

		$answers_count = function_exists( 'ap_get_answers_count' ) ? absint( ap_get_answers_count( $question_id ) ) : 0;

		$views_count = 0;
		if ( function_exists( 'ap_get_post_field' ) ) {
			$views_count = absint( ap_get_post_field( 'views', $question_id ) );
		}

		$votes_count = function_exists( 'ap_get_votes_net' ) ? intval( ap_get_votes_net( $question_id ) ) : 0;

		return array(
			'answers' => $answers_count,
			'views'   => $views_count,
			'votes'   => $votes_count,
		);
	}
}


if ( ! function_exists( 'anteenti_tqaui_single_question_data_source_get_categories' ) ) {
	/**
	 * Get question categories.
	 *
	 * @param int|null $question_id Optional question ID.
	 *
	 * @return array
	 */
	function anteenti_tqaui_single_question_data_source_get_categories( $question_id = null ) {
		$question_id = anteenti_tqaui_single_question_data_source_get_question_id( $question_id );

		if ( empty( $question_id ) ) {
			return array();
		}

		if ( function_exists( 'anteenti_tqaui_taxonomy_data_source_get_question_category_taxonomy' ) ) {
			$taxonomy = anteenti_tqaui_taxonomy_data_source_get_question_category_taxonomy();
		} elseif ( function_exists( 'anteenti_tqaui_get_question_category_taxonomy' ) ) {
			$taxonomy = anteenti_tqaui_get_question_category_taxonomy();
		} else {
			$taxonomy = taxonomy_exists( 'question_category' ) ? 'question_category' : '';
		}

		if ( empty( $taxonomy ) ) {
			return array();
		}

		$terms = get_the_terms( $question_id, $taxonomy );

		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return array();
		}

		return $terms;
	}
}


if ( ! function_exists( 'anteenti_tqaui_single_question_data_source_get_tags' ) ) {
	/**
	 * Get question tags.
	 *
	 * @param int|null $question_id Optional question ID.
	 *
	 * @return array
	 */
	function anteenti_tqaui_single_question_data_source_get_tags( $question_id = null ) {
		$question_id = anteenti_tqaui_single_question_data_source_get_question_id( $question_id );

		if ( empty( $question_id ) ) {
			return array();
		}

		if ( function_exists( 'anteenti_tqaui_taxonomy_data_source_get_question_tag_taxonomy' ) ) {
			$taxonomy = anteenti_tqaui_taxonomy_data_source_get_question_tag_taxonomy();
		} elseif ( function_exists( 'anteenti_tqaui_get_question_tag_taxonomy' ) ) {
			$taxonomy = anteenti_tqaui_get_question_tag_taxonomy();
		} else {
			$taxonomy = taxonomy_exists( 'question_tag' ) ? 'question_tag' : '';
		}

		if ( empty( $taxonomy ) ) {
			return array();
		}

		$terms = get_the_terms( $question_id, $taxonomy );

		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return array();
		}

		return $terms;
	}
}


if ( ! function_exists( 'anteenti_tqaui_single_question_data_source_get_posted_time_text' ) ) {
	/**
	 * Get human-readable posted time text.
	 *
	 * @param int|null $question_id Optional question ID.
	 *
	 * @return string
	 */
	function anteenti_tqaui_single_question_data_source_get_posted_time_text( $question_id = null ) {
		$question_id = anteenti_tqaui_single_question_data_source_get_question_id( $question_id );

		if ( empty( $question_id ) ) {
			return '';
		}

		if ( function_exists( 'ap_human_time' ) && function_exists( 'ap_get_time' ) ) {
			return sprintf(
				__( 'Posted %s', 'anteenti-telugu-qa-ui' ),
				ap_human_time( ap_get_time( $question_id, 'U' ) )
			);
		}

		return sprintf(
			__( 'Posted %s', 'anteenti-telugu-qa-ui' ),
			human_time_diff( get_the_time( 'U', $question_id ), current_time( 'timestamp' ) ) . ' ago'
		);
	}
}


if ( ! function_exists( 'anteenti_tqaui_single_question_data_source_has_selected_answer' ) ) {
	/**
	 * Check whether the question has a selected answer.
	 *
	 * @param int|null $question_id Optional question ID.
	 *
	 * @return bool
	 */
	function anteenti_tqaui_single_question_data_source_has_selected_answer( $question_id = null ) {
		$question_id = anteenti_tqaui_single_question_data_source_get_question_id( $question_id );

		if ( empty( $question_id ) ) {
			return false;
		}

		if ( function_exists( 'ap_have_answer_selected' ) ) {
			return (bool) ap_have_answer_selected( $question_id );
		}

		return false;
	}
}


if ( ! function_exists( 'anteenti_tqaui_single_question_data_source_get_summary' ) ) {
	/**
	 * Get a complete single question data summary.
	 *
	 * This function prepares raw data only.
	 * It does not render the final HTML.
	 *
	 * @param int|null $question_id Optional question ID.
	 *
	 * @return array
	 */
	function anteenti_tqaui_single_question_data_source_get_summary( $question_id = null ) {
		$question_id = anteenti_tqaui_single_question_data_source_get_question_id( $question_id );

		if ( empty( $question_id ) ) {
			return array();
		}

		return array(
			'id'                  => $question_id,
			'title'               => anteenti_tqaui_single_question_data_source_get_title( $question_id ),
			'author'              => anteenti_tqaui_single_question_data_source_get_author( $question_id ),
			'counts'              => anteenti_tqaui_single_question_data_source_get_counts( $question_id ),
			'categories'          => anteenti_tqaui_single_question_data_source_get_categories( $question_id ),
			'tags'                => anteenti_tqaui_single_question_data_source_get_tags( $question_id ),
			'posted_time_text'    => anteenti_tqaui_single_question_data_source_get_posted_time_text( $question_id ),
			'has_selected_answer' => anteenti_tqaui_single_question_data_source_has_selected_answer( $question_id ),
		);
	}
}