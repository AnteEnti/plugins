<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * Architecture Map
 *
 * Purpose:
 * This file documents the component architecture of the custom plugin.
 *
 * Important:
 * - This file does not run frontend logic.
 * - This file does not render HTML.
 * - This file does not enqueue CSS/JS.
 * - This file is only a developer reference.
 *
 * Current Architecture:
 *
 * Pages
 * ↓
 * Templates
 * ↓
 * Connectors
 * ↓
 * Data Sources
 * ↓
 * Components
 *
 * Practical Rendering Flow:
 *
 * WordPress / AnsPress / BuddyPress page loads
 * ↓
 * Template override acts as a bridge
 * ↓
 * Template calls render component function
 * ↓
 * Component asks connector for prepared data
 * ↓
 * Connector asks data source functions for raw data
 * ↓
 * Component returns final HTML
 *
 * Main Plugin:
 * wp-content/plugins/anteenti-telugu-qa-ui/anteenti-telugu-qa-ui.php
 *
 * Loader:
 * includes/component-loader.php
 *
 * Data Sources:
 * includes/data-sources/question-data-source.php
 * includes/data-sources/answer-data-source.php
 * includes/data-sources/profile-data-source.php
 * includes/data-sources/anspress-data-source.php
 *
 * Connectors:
 * includes/connectors/question-card-connector.php
 * includes/connectors/answer-card-connector.php
 * includes/connectors/profile-card-connector.php
 * includes/connectors/component-test-connector.php
 *
 * Components:
 * includes/components/question-card.php
 * includes/components/answer-card.php
 * includes/components/profile-card.php
 * includes/components/meta-row.php
 * includes/components/pill.php
 * includes/components/badge.php
 * includes/components/rank.php
 *
 * Component CSS:
 * assets/css/components/question-card.css
 * assets/css/components/answer-card.css
 * assets/css/components/profile-card.css
 * assets/css/components/meta-row.css
 * assets/css/components/pill.css
 * assets/css/components/badge.css
 * assets/css/components/rank.css
 *
 * Development/Test CSS:
 * assets/css/dev/component-test.css
 *
 * Template Bridges:
 * templates/anspress/question-list-item.php
 * templates/anspress/answer.php
 * templates/anspress/buddypress/question-item.php
 * templates/anspress/buddypress/answer-item.php
 *
 * BuddyPress Profile Module:
 * includes/buddypress-profile.php
 *
 * Current Stable Component Flows:
 *
 * Question Flow:
 * question-list-item.php
 * ↓
 * anteenti_tqaui_render_question_card()
 * ↓
 * question-card.php
 * ↓
 * anteenti_tqaui_get_question_card_data()
 * ↓
 * question-card-connector.php
 * ↓
 * question-data-source.php + anspress-data-source.php
 *
 * Answer Flow:
 * answer.php / buddypress/answer-item.php
 * ↓
 * anteenti_tqaui_render_answer_card()
 * ↓
 * answer-card.php
 * ↓
 * anteenti_tqaui_get_answer_card_data()
 * ↓
 * answer-card-connector.php
 * ↓
 * answer-data-source.php + anspress-data-source.php
 *
 * Profile Flow:
 * buddypress-profile.php
 * ↓
 * anteenti_tqaui_render_profile_card()
 * ↓
 * profile-card.php
 * ↓
 * anteenti_tqaui_get_profile_card_data()
 * ↓
 * profile-card-connector.php
 * ↓
 * profile-data-source.php + anspress-data-source.php
 *
 * Future Planned Flows:
 *
 * GamiPress Badge Flow:
 * GamiPress achievement/rank data
 * ↓
 * gamipress-data-source.php
 * ↓
 * badge/rank connector
 * ↓
 * badge.php / rank.php
 *
 * Archive Page Flow:
 * AnsPress taxonomy archive
 * ↓
 * archive template bridge
 * ↓
 * archive layout component
 * ↓
 * question card component
 *
 * Single Question Page Flow:
 * single-question.php
 * ↓
 * single question layout component
 * ↓
 * question detail component
 * ↓
 * answer list component
 * ↓
 * answer card component
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}