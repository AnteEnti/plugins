<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * File: templates/anspress/answer.php
 * Template Override: AnsPress Answer Template
 *
 * Explanation:
 * This file is now only a bridge between AnsPress and our reusable
 * Answer Card Component v1.
 *
 * Earlier, this file directly handled:
 *
 * - answer data fetching
 * - author/avatar display
 * - selected answer label
 * - answer content
 * - vote button
 * - comment button
 * - select answer button
 * - post actions
 * - comments output
 *
 * Now this template only does one job:
 *
 * AnsPress answer loop
 * ↓
 * this bridge template
 * ↓
 * anteenti_tqaui_render_answer_card()
 * ↓
 * includes/components/answer-card.php
 * ↓
 * includes/connectors/answer-card-connector.php
 *
 * This keeps the project moving toward:
 *
 * Pages
 * ↓
 * Components
 * ↓
 * Templates
 * ↓
 * Connectors
 * ↓
 * Data Sources
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$answer_id = get_the_ID();

$answer_card_variant = 'default';

/**
 * Temporary local testing variant switch.
 *
 * Example:
 * /questions/question/sample-question/?anteenti_answer_card_variant=compact
 */
if ( isset( $_GET['anteenti_answer_card_variant'] ) ) {
	$requested_variant = sanitize_key( wp_unslash( $_GET['anteenti_answer_card_variant'] ) );

	if (
		function_exists( 'anteenti_tqaui_get_answer_card_supported_variants' ) &&
		in_array( $requested_variant, anteenti_tqaui_get_answer_card_supported_variants(), true )
	) {
		$answer_card_variant = $requested_variant;
	}
}

if ( function_exists( 'anteenti_tqaui_render_answer_card' ) ) {
	echo anteenti_tqaui_render_answer_card(
		$answer_id,
		array(
			'variant' => $answer_card_variant,
		)
	); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
