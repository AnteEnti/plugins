<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * File: templates/anspress/buddypress/question-item.php
 * Template Override: AnsPress BuddyPress Question Item
 *
 * Explanation:
 * This file is used when showing a user's questions in the profile/BuddyPress area.
 *
 * Earlier, this file directly handled:
 *
 * - question title
 * - permalink
 * - excerpt
 * - answer count
 * - vote count
 * - posted time
 * - category/tag HTML
 * - full profile question card markup
 *
 * Now this file acts as a bridge to the reusable Question Card Component.
 *
 * New flow:
 *
 * BuddyPress / AnsPress user question list
 * ↓
 * this template
 * ↓
 * anteenti_tqaui_render_question_card()
 * ↓
 * includes/components/question-card.php
 * ↓
 * includes/connectors/question-card-connector.php
 *
 * Why this is better:
 * The same Question Card Component can now be reused across:
 *
 * - main Questions page
 * - home feed
 * - search results
 * - tag archive
 * - category archive
 * - profile question list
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

$question_id = get_the_ID();

if ( function_exists( 'anteenti_tqaui_render_question_card' ) ) {
	echo anteenti_tqaui_render_question_card(
		$question_id,
		array(
			'variant' => 'profile',
		)
	); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
