<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * Question Card Connector v3
 *
 * Purpose:
 * Prepares clean, card-ready data for the Question Card component.
 *
 * Architecture role:
 * Question Data Source -> collects raw WordPress question data
 * AnsPress Data Source -> collects AnsPress-specific question data
 * Connector            -> prepares card-ready data
 * Component            -> renders HTML
 *
 * Important:
 * - Keep this function name unchanged because existing templates use it.
 * - This file should not output final card HTML directly.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get question card data.
 *
 * This function is used by AnsPress templates and profile templates.
 *
 * @param int|WP_Post|null $question Question post ID or object.
 * @return array
 */
if ( ! function_exists( 'anteenti_tqaui_get_question_card_data' ) ) {
	function anteenti_tqaui_get_question_card_data( $question = 0 ) {
		$question_id = 0;

		if ( function_exists( 'anteenti_qa_ui_get_question_id' ) ) {
			$question_id = anteenti_qa_ui_get_question_id( $question );
		} else {
			if ( $question instanceof WP_Post ) {
				$question_id = absint( $question->ID );
			} elseif ( is_numeric( $question ) ) {
				$question_id = absint( $question );
			}

			if ( ! $question_id ) {
				$question_id = absint( get_the_ID() );
			}
		}

		if ( ! $question_id ) {
			return array();
		}

		/**
		 * AnsPress permission check.
		 */
		if ( function_exists( 'anteenti_qa_ui_ap_can_view_question' ) ) {
			if ( ! anteenti_qa_ui_ap_can_view_question( $question_id ) ) {
				return array();
			}
		} elseif ( function_exists( 'ap_user_can_view_post' ) && ! ap_user_can_view_post( $question_id ) ) {
			return array();
		}

		/**
		 * Basic question data from Question Data Source.
		 */
		$question_title = function_exists( 'anteenti_qa_ui_get_question_title' )
			? anteenti_qa_ui_get_question_title( $question_id )
			: get_the_title( $question_id );

		$question_link = function_exists( 'anteenti_qa_ui_get_question_permalink' )
			? anteenti_qa_ui_get_question_permalink( $question_id )
			: get_permalink( $question_id );

		if ( empty( $question_link ) ) {
			$question_link = '#';
		}

		$excerpt = function_exists( 'anteenti_qa_ui_get_question_excerpt' )
			? anteenti_qa_ui_get_question_excerpt( $question_id, 18 )
			: '';

		if ( empty( $excerpt ) ) {
			$content = get_post_field( 'post_content', $question_id );
			$excerpt = wp_strip_all_tags( strip_shortcodes( $content ) );
			$excerpt = trim( preg_replace( '/\s+/', ' ', $excerpt ) );
			$excerpt = wp_trim_words( $excerpt, 18, '...' );
		}

		/**
		 * Answer URL from AnsPress Data Source.
		 */
		$answer_link = function_exists( 'anteenti_qa_ui_ap_get_answer_url' )
			? anteenti_qa_ui_ap_get_answer_url( $question_id )
			: $question_link . '#answers';

		/**
		 * Author data.
		 */
		$author_id = function_exists( 'anteenti_qa_ui_get_question_author_id' )
			? anteenti_qa_ui_get_question_author_id( $question_id )
			: absint( get_post_field( 'post_author', $question_id ) );

		$author_name = function_exists( 'anteenti_qa_ui_get_question_author_name' )
			? anteenti_qa_ui_get_question_author_name( $question_id )
			: '';

		if ( empty( $author_name ) ) {
			$author_name = __( 'Anonymous', 'anteenti-telugu-qa-ui' );
		}

		$author_link = function_exists( 'anteenti_qa_ui_ap_get_user_url' )
			? anteenti_qa_ui_ap_get_user_url( $author_id )
			: '#';

		if ( '#' === $author_link && $author_id ) {
			$author_link = get_author_posts_url( $author_id );
		}

		/**
		 * Avatar.
		 *
		 * Prefer AnsPress avatar because it may respect AnsPress profile logic.
		 */
		$avatar_size = 28;

		if ( function_exists( 'ap_get_author_avatar' ) ) {
			$avatar_html = ap_get_author_avatar( $avatar_size, $question_id );
		} else {
			$avatar_html = get_avatar( $author_id, $avatar_size );
		}

		/**
		 * AnsPress-specific counts and states.
		 */
		$answers_count = function_exists( 'anteenti_qa_ui_ap_get_answers_count' )
			? anteenti_qa_ui_ap_get_answers_count( $question_id )
			: 0;

		if ( ! $answers_count && function_exists( 'anteenti_qa_ui_get_question_comment_count' ) ) {
			$answers_count = anteenti_qa_ui_get_question_comment_count( $question_id );
		}

		$votes_count = function_exists( 'anteenti_qa_ui_ap_get_votes_count' )
			? anteenti_qa_ui_ap_get_votes_count( $question_id )
			: 0;

		$views_count = function_exists( 'anteenti_qa_ui_ap_get_question_views_count' )
			? anteenti_qa_ui_ap_get_question_views_count( $question_id )
			: 0;

		$has_selected_answer = function_exists( 'anteenti_qa_ui_ap_question_has_selected_answer' )
			? anteenti_qa_ui_ap_question_has_selected_answer( $question_id )
			: false;

		/**
		 * Taxonomies.
		 *
		 * Keep this logic here for now because the taxonomy helper functions
		 * currently live in the main plugin file.
		 */
		$category_taxonomy = '';
		$tag_taxonomy      = '';

		if ( function_exists( 'anteenti_tqaui_get_question_category_taxonomy' ) ) {
			$category_taxonomy = anteenti_tqaui_get_question_category_taxonomy();
		}

		if ( function_exists( 'anteenti_tqaui_get_question_tag_taxonomy' ) ) {
			$tag_taxonomy = anteenti_tqaui_get_question_tag_taxonomy();
		}

		$categories = anteenti_tqaui_get_question_card_terms( $question_id, $category_taxonomy );
		$tags       = anteenti_tqaui_get_question_card_terms( $question_id, $tag_taxonomy );

		/**
		 * Voting disabled.
		 */
		$voting_disabled = function_exists( 'anteenti_qa_ui_ap_is_question_voting_disabled' )
			? anteenti_qa_ui_ap_is_question_voting_disabled()
			: false;

		return array(
			'id'                  => $question_id,
			'title'               => $question_title,
			'url'                 => $question_link,
			'answer_url'          => $answer_link,
			'author_id'           => $author_id,
			'author_name'         => $author_name,
			'author_url'          => $author_link,
			'avatar_html'         => $avatar_html,
			'excerpt'             => $excerpt,
			'answers_count'       => absint( $answers_count ),
			'votes_count'         => (int) $votes_count,
			'views_count'         => absint( $views_count ),
			'has_selected_answer' => (bool) $has_selected_answer,
			'categories'          => $categories,
			'tags'                => $tags,
			'voting_disabled'     => (bool) $voting_disabled,
		);
	}
}

/**
 * Prepare taxonomy terms for Question Card.
 *
 * @param int    $question_id Question post ID.
 * @param string $taxonomy    Taxonomy name.
 * @return array
 */
if ( ! function_exists( 'anteenti_tqaui_get_question_card_terms' ) ) {
	function anteenti_tqaui_get_question_card_terms( $question_id, $taxonomy = '' ) {
		$question_id = absint( $question_id );
		$taxonomy    = sanitize_key( $taxonomy );

		if ( ! $question_id || empty( $taxonomy ) ) {
			return array();
		}

		$terms = get_the_terms( $question_id, $taxonomy );

		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return array();
		}

		$prepared_terms = array();

		foreach ( $terms as $term ) {
			$term_link = get_term_link( $term );

			if ( is_wp_error( $term_link ) ) {
				continue;
			}

			$prepared_terms[] = array(
				'id'    => absint( $term->term_id ),
				'name'  => $term->name,
				'slug'  => $term->slug,
				'url'   => $term_link,
				'count' => absint( $term->count ),
			);
		}

		return $prepared_terms;
	}
}