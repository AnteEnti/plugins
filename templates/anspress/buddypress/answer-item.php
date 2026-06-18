<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * File: templates/anspress/buddypress/answer-item.php
 * Template Override: AnsPress BuddyPress Answer Item
 *
 * Explanation:
 * This file is used when showing a user's answers in the profile/BuddyPress area.
 *
 * Earlier, this file directly handled:
 *
 * - answer title
 * - permalink
 * - excerpt
 * - vote count
 * - posted time
 * - best answer state
 * - full profile answer card markup
 *
 * Now this file acts as a bridge to the reusable Answer Card Component.
 *
 * New flow:
 *
 * BuddyPress / AnsPress user answer list
 * ↓
 * this template
 * ↓
 * anteenti_tqaui_render_answer_card()
 * ↓
 * includes/components/answer-card.php
 * ↓
 * includes/connectors/answer-card-connector.php
 *
 * Why this is better:
 * The same Answer Card Component can now be reused across:
 *
 * - single question page
 * - profile answer list
 * - future user activity sections
 * - future best answer sections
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

if ( function_exists( 'anteenti_tqaui_render_answer_card' ) ) {
	echo anteenti_tqaui_render_answer_card(
		$answer_id,
		array(
			'variant' => 'profile',
		)
	); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
