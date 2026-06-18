<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * File: templates/anspress/question-list-item.php
 * Template Override: AnsPress Question List Item
 *
 * Explanation:
 * This file is now a bridge between AnsPress and our reusable
 * Question Card Component v1.
 *
 * Current flow:
 *
 * AnsPress question list loop
 * ↓
 * This template override
 * ↓
 * anteenti_tqaui_render_question_card()
 * ↓
 * includes/components/question-card.php
 * ↓
 * includes/connectors/question-card-connector.php
 *
 * Step 6 update:
 * This file now supports safe local testing for component variants.
 *
 * Normal page:
 * /questions/
 *
 * Uses:
 * default variant
 *
 * Test URLs:
 * /questions/?anteenti_card_variant=compact
 * /questions/?anteenti_card_variant=featured
 * /questions/?anteenti_card_variant=profile
 * /questions/?anteenti_card_variant=related
 *
 * This does not permanently change the design.
 * It only changes the rendered variant when the URL parameter is present.
 *
 * Why this is useful:
 * We can test component architecture without editing multiple templates,
 * without changing live behavior, and without touching AnsPress core,
 * BuddyPress core, WordPress core, or the Neve theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$question_id = get_the_ID();

$question_card_variant = 'default';

/**
 * Temporary local testing variant switch.
 *
 * Example:
 * /questions/?anteenti_card_variant=compact
 */
if ( isset( $_GET['anteenti_card_variant'] ) ) {
	$requested_variant = sanitize_key( wp_unslash( $_GET['anteenti_card_variant'] ) );

	if (
		function_exists( 'anteenti_tqaui_get_question_card_supported_variants' ) &&
		in_array( $requested_variant, anteenti_tqaui_get_question_card_supported_variants(), true )
	) {
		$question_card_variant = $requested_variant;
	}
}

if ( function_exists( 'anteenti_tqaui_render_question_card' ) ) {
	echo anteenti_tqaui_render_question_card(
		$question_id,
		array(
			'variant' => $question_card_variant,
		)
	); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

