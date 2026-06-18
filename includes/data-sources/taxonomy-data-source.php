<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * File:
 * includes/data-sources/taxonomy-data-source.php
 *
 * Data Source:
 * Taxonomy Data Source v1
 *
 * Explanation:
 * This file is responsible for fetching taxonomy-related data.
 *
 * It currently supports:
 *
 * - AnsPress question category taxonomy detection
 * - AnsPress question tag taxonomy detection
 * - Fetching question categories
 * - Fetching question tags
 *
 * Why this file exists:
 * Earlier, taxonomy helper logic lived directly inside:
 *
 * anteenti-telugu-qa-ui.php
 *
 * Moving taxonomy lookup logic here keeps the main plugin file cleaner
 * and supports the new architecture:
 *
 * Pages
 * ↓
 * Templates
 * ↓
 * Components
 * ↓
 * Connectors
 * ↓
 * Data Sources
 *
 * Important:
 * This file intentionally uses new data-source function names.
 * The older wrapper functions in the main plugin file should not be
 * removed until the next step.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Get the active AnsPress question category taxonomy.
 *
 * AnsPress installs can use slightly different taxonomy names depending
 * on plugin version or migration history.
 *
 * @return string Taxonomy name, or empty string if not found.
 */
function anteenti_tqaui_taxonomy_data_source_get_question_category_taxonomy() {
	if ( taxonomy_exists( 'question_category' ) ) {
		return 'question_category';
	}

	if ( taxonomy_exists( 'questions_category' ) ) {
		return 'questions_category';
	}

	return '';
}


/**
 * Get the active AnsPress question tag taxonomy.
 *
 * AnsPress installs can use slightly different taxonomy names depending
 * on plugin version or migration history.
 *
 * @return string Taxonomy name, or empty string if not found.
 */
function anteenti_tqaui_taxonomy_data_source_get_question_tag_taxonomy() {
	if ( taxonomy_exists( 'question_tag' ) ) {
		return 'question_tag';
	}

	if ( taxonomy_exists( 'questions_tag' ) ) {
		return 'questions_tag';
	}

	return '';
}


/**
 * Get question category terms safely.
 *
 * @param array $args Optional get_terms arguments.
 *
 * @return array List of WP_Term objects, or empty array.
 */
function anteenti_tqaui_taxonomy_data_source_get_question_categories( $args = array() ) {
	$taxonomy = anteenti_tqaui_taxonomy_data_source_get_question_category_taxonomy();

	if ( empty( $taxonomy ) ) {
		return array();
	}

	$default_args = array(
		'taxonomy'   => $taxonomy,
		'hide_empty' => false,
	);

	$query_args = wp_parse_args( $args, $default_args );

	$terms = get_terms( $query_args );

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return array();
	}

	return $terms;
}


/**
 * Get question tag terms safely.
 *
 * @param array $args Optional get_terms arguments.
 *
 * @return array List of WP_Term objects, or empty array.
 */
function anteenti_tqaui_taxonomy_data_source_get_question_tags( $args = array() ) {
	$taxonomy = anteenti_tqaui_taxonomy_data_source_get_question_tag_taxonomy();

	if ( empty( $taxonomy ) ) {
		return array();
	}

	$default_args = array(
		'taxonomy'   => $taxonomy,
		'hide_empty' => false,
	);

	$query_args = wp_parse_args( $args, $default_args );

	$terms = get_terms( $query_args );

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return array();
	}

	return $terms;
}


/**
 * Get a safe term link.
 *
 * @param WP_Term|int|string $term     Term object, ID, or slug.
 * @param string            $taxonomy Optional taxonomy name.
 *
 * @return string Term link, or empty string.
 */
function anteenti_tqaui_taxonomy_data_source_get_term_link( $term, $taxonomy = '' ) {
	$term_link = get_term_link( $term, $taxonomy );

	if ( empty( $term_link ) || is_wp_error( $term_link ) ) {
		return '';
	}

	return $term_link;
}