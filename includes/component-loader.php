<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * Component Loader
 *
 * Purpose:
 * This file loads all reusable UI components and their connectors
 * in one safe, predictable place.
 *
 * Loading order:
 * 1. Components
 * 2. Connectors
 *
 * Important:
 * - Do not place page-specific layout code here.
 * - Do not place CSS enqueue code here.
 * - Do not directly output cards here.
 * - This file only makes component/connector functions available.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Root paths for the custom plugin.
 */
if ( ! defined( 'ANTEENTI_QA_UI_PLUGIN_DIR' ) ) {
	define( 'ANTEENTI_QA_UI_PLUGIN_DIR', trailingslashit( dirname( __DIR__ ) ) );
}

/**
 * Safely load a PHP file if it exists.
 *
 * @param string $relative_path File path relative to the plugin root.
 * @return void
 */
if ( ! function_exists( 'anteenti_qa_ui_safe_require_file' ) ) {
	function anteenti_qa_ui_safe_require_file( $relative_path ) {
		$file_path = ANTEENTI_QA_UI_PLUGIN_DIR . ltrim( $relative_path, '/' );

		if ( file_exists( $file_path ) ) {
			require_once $file_path;
			return;
		}

		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( 'AnteEnti QA UI missing file: ' . $file_path );
		}
	}
}
/**
 * Load data sources.
 *
 * Data sources collect raw data from WordPress, AnsPress, BuddyPress,
 * user meta, post meta, and taxonomies.
 *
 * They do not render HTML.
 */
anteenti_qa_ui_safe_require_file( 'includes/data-sources/question-data-source.php' );
anteenti_qa_ui_safe_require_file( 'includes/data-sources/answer-data-source.php' );
anteenti_qa_ui_safe_require_file( 'includes/data-sources/profile-data-source.php' );
anteenti_qa_ui_safe_require_file( 'includes/data-sources/anspress-data-source.php' );
/**
 * Taxonomy Data Source.
 *
 * Handles AnsPress category/tag taxonomy detection and term fetching.
 */
$anteenti_taxonomy_data_source = ANTEENTI_TQAUI_PATH . 'includes/data-sources/taxonomy-data-source.php';

if ( file_exists( $anteenti_taxonomy_data_source ) ) {
	require_once $anteenti_taxonomy_data_source;
}

/**
 * Single Question Data Source.
 *
 * Prepares raw data for the future Single Question Card connector/component.
 */
$anteenti_single_question_data_source = ANTEENTI_TQAUI_PATH . 'includes/data-sources/single-question-data-source.php';

if ( file_exists( $anteenti_single_question_data_source ) ) {
	require_once $anteenti_single_question_data_source;
}
/**
 * Load reusable UI components.
 *
 * These files should only contain render/helper functions.
 * They should not fetch heavy page data directly.
 */
anteenti_qa_ui_safe_require_file( 'includes/components/pill.php' );
anteenti_qa_ui_safe_require_file( 'includes/components/meta-row.php' );
anteenti_qa_ui_safe_require_file( 'includes/components/badge.php' );
anteenti_qa_ui_safe_require_file( 'includes/components/rank.php' );
anteenti_qa_ui_safe_require_file( 'includes/components/question-card.php' );
anteenti_qa_ui_safe_require_file( 'includes/components/answer-card.php' );
anteenti_qa_ui_safe_require_file( 'includes/components/profile-card.php' );

/**
 * Load connectors.
 *
 * Connectors prepare data and pass it to components.
 * Templates should call connector functions instead of directly building cards.
 */
anteenti_qa_ui_safe_require_file( 'includes/connectors/question-card-connector.php' );
anteenti_qa_ui_safe_require_file( 'includes/connectors/answer-card-connector.php' );
anteenti_qa_ui_safe_require_file( 'includes/connectors/profile-card-connector.php' );
anteenti_qa_ui_safe_require_file( 'includes/connectors/component-test-connector.php' );

/**
 * Temporary loader confirmation.
 *
 * Keep this only during refactor testing.
 * Later, we will remove this console message after the architecture is stable.
 */
if ( ! function_exists( 'anteenti_qa_ui_component_loader_console_confirmation' ) ) {
	function anteenti_qa_ui_component_loader_console_confirmation() {
		?>
		<script>
			console.log('AnteEnti Data Sources loaded: Question, Answer, Profile, and AnsPress.');
			console.log('AnteEnti Component Loader file executed successfully. Question Card, Answer Card, Profile Card, Meta Row, Pill, Badge, Rank, and connectors are loaded.');
		</script>
		<?php
	}
	add_action( 'wp_footer', 'anteenti_qa_ui_component_loader_console_confirmation', 99 );
}