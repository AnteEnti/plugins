<?php
/**
 * AnteEnti Telugu Q&A UI
 *
 * Component Test Connector
 *
 * Purpose:
 * This temporary connector creates a visual test area for reusable components.
 *
 * Current test:
 * - Badge Component
 * - Rank Component
 *
 * Important:
 * This file is only for development testing.
 * Later, after Badge/Rank are connected to real GamiPress data,
 * this shortcode can be removed safely.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Define plugin URL safely for this test connector.
 *
 * This is needed because the component test page may be a normal WordPress page,
 * not an AnsPress/BuddyPress page. So the normal Q&A CSS loading may not run there.
 */
if ( ! defined( 'ANTEENTI_QA_UI_PLUGIN_URL' ) ) {
	define( 'ANTEENTI_QA_UI_PLUGIN_URL', plugin_dir_url( dirname( __DIR__, 2 ) . '/anteenti-telugu-qa-ui.php' ) );
}

/**
 * Check if the current page content has the component test shortcode.
 *
 * @return bool
 */
if ( ! function_exists( 'anteenti_qa_ui_current_page_has_component_test_shortcode' ) ) {
	function anteenti_qa_ui_current_page_has_component_test_shortcode() {
		if ( is_admin() ) {
			return false;
		}

		global $post;

		if ( ! $post || empty( $post->post_content ) ) {
			return false;
		}

		return has_shortcode( $post->post_content, 'anteenti_component_test' );
	}
}

/**
 * Load component CSS files for the temporary component test page.
 *
 * Why this exists:
 * The main plugin may load component CSS only on Q&A pages.
 * But the test shortcode can be placed on a normal WordPress page.
 * So this function loads the needed CSS only when the shortcode is present.
 */
if ( ! function_exists( 'anteenti_qa_ui_enqueue_component_test_assets' ) ) {
	function anteenti_qa_ui_enqueue_component_test_assets() {
		if ( ! anteenti_qa_ui_current_page_has_component_test_shortcode() ) {
			return;
		}

		wp_enqueue_style(
			'anteenti-component-badge-test',
			ANTEENTI_QA_UI_PLUGIN_URL . 'assets/css/components/badge.css',
			array(),
			'1.0.0'
		);

		wp_enqueue_style(
			'anteenti-component-rank-test',
			ANTEENTI_QA_UI_PLUGIN_URL . 'assets/css/components/rank.css',
			array( 'anteenti-component-badge-test' ),
			'1.0.0'
		);

		wp_enqueue_style(
			'anteenti-component-test-dev',
			ANTEENTI_QA_UI_PLUGIN_URL . 'assets/css/dev/component-test.css',
			array( 'anteenti-component-badge-test', 'anteenti-component-rank-test' ),
			'1.0.0'
		);

		wp_add_inline_script(
			'jquery-core',
			"console.log('AnteEnti Component Test CSS loaded: Badge, Rank, and Dev Test CSS.');"
		);
	}
	add_action( 'wp_enqueue_scripts', 'anteenti_qa_ui_enqueue_component_test_assets', 20 );
}

/**
 * Render temporary component test area.
 *
 * Shortcode:
 * [anteenti_component_test]
 *
 * @return string
 */
if ( ! function_exists( 'anteenti_qa_ui_render_component_test_shortcode' ) ) {
	function anteenti_qa_ui_render_component_test_shortcode() {
		ob_start();

		?>
		<div class="anteenti-component-test-shell">

			<div class="anteenti-component-test-header">
				<h2>AnteEnti Component Test</h2>
				<p>Temporary testing area for Badge and Rank components.</p>
			</div>

			<div class="anteenti-component-test-section">
				<h3>Badge Component Test</h3>

				<div class="anteenti-component-test-row">
					<?php
					if ( function_exists( 'anteenti_qa_ui_render_badge' ) ) {
						echo anteenti_qa_ui_render_badge(
							array(
								'label' => 'మొదటి ప్రశ్న',
								'type'  => 'activity',
								'icon'  => '❓',
							)
						);

						echo anteenti_qa_ui_render_badge(
							array(
								'label' => 'ఉత్తమ సమాధానం',
								'type'  => 'activity',
								'icon'  => '✅',
							)
						);

						echo anteenti_qa_ui_render_badge(
							array(
								'label' => 'సహాయక సభ్యుడు',
								'type'  => 'activity',
								'icon'  => '🤝',
							)
						);
					} else {
						echo '<p class="anteenti-component-test-warning">Badge component function is not loaded.</p>';
					}
					?>
				</div>
			</div>

			<div class="anteenti-component-test-section">
				<h3>Rank Component Test</h3>

				<div class="anteenti-component-test-row">
					<?php
					if ( function_exists( 'anteenti_qa_ui_render_rank' ) ) {
						echo anteenti_qa_ui_render_rank(
							array(
								'label' => 'కొత్త సభ్యుడు',
								'level' => 1,
								'icon'  => '🌱',
							)
						);

						echo anteenti_qa_ui_render_rank(
							array(
								'label' => 'నిపుణుడు',
								'level' => 4,
								'icon'  => '📘',
							)
						);

						echo anteenti_qa_ui_render_rank(
							array(
								'label' => 'మహాజ్ఞాని',
								'level' => 9,
								'icon'  => '👑',
							)
						);
					} else {
						echo '<p class="anteenti-component-test-warning">Rank component function is not loaded.</p>';
					}
					?>
				</div>
			</div>

		</div>
		<?php

		return ob_get_clean();
	}
}

/**
 * Register temporary test shortcode.
 */
if ( ! function_exists( 'anteenti_qa_ui_register_component_test_shortcode' ) ) {
	function anteenti_qa_ui_register_component_test_shortcode() {
		add_shortcode( 'anteenti_component_test', 'anteenti_qa_ui_render_component_test_shortcode' );
	}
	add_action( 'init', 'anteenti_qa_ui_register_component_test_shortcode' );
}