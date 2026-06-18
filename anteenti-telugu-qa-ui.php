<?php
/**
 * Plugin Name: AnteEnti Telugu Q&A UI
 * Description: Custom Telugu-first UI layer for AnsPress + Neve without editing theme or plugin core files.
 * Version: 1.0.2
 * Author: AnteEnti
 * Text Domain: anteenti-telugu-qa-ui
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ANTEENTI_TQAUI_VERSION', '1.0.2' );
define( 'ANTEENTI_TQAUI_PATH', plugin_dir_path( __FILE__ ) );
define( 'ANTEENTI_TQAUI_URL', plugin_dir_url( __FILE__ ) );


/**
 * PHP 7.4-safe replacement for str_starts_with().
 */
function anteenti_tqaui_starts_with( $haystack, $needle ) {
	if ( '' === $needle ) {
		return true;
	}

	return 0 === strpos( $haystack, $needle );
}


/**
 * Get current request path safely.
 */
function anteenti_tqaui_get_current_path() {
	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return '';
	}

	$path = parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );

	if ( empty( $path ) ) {
		return '';
	}

	return trim( $path, '/' );
}


/**
 * Check whether current page belongs to AnsPress, BuddyPress profile,
 * search, or our known Q&A URL structure.
 */
function anteenti_tqaui_is_qa_area() {
	$is_qa = false;

	/**
	 * Search page is part of our Q&A experience because
	 * bottom navigation search points to /?s=
	 */
	if ( is_search() ) {
		$is_qa = true;
	}

	if ( function_exists( 'is_anspress' ) && is_anspress() ) {
		$is_qa = true;
	}

	if ( function_exists( 'ap_current_page' ) && '' !== ap_current_page() ) {
		$is_qa = true;
	}

	if ( is_singular( 'question' ) ) {
		$is_qa = true;
	}

	if ( function_exists( 'bp_is_user' ) && bp_is_user() ) {
		$is_qa = true;
	}

	$current_path = anteenti_tqaui_get_current_path();

	$qa_paths = array(
		'questions',
		'questions/ask',
		'questions/categories',
	);

	if ( in_array( $current_path, $qa_paths, true ) ) {
		$is_qa = true;
	}

	if (
		anteenti_tqaui_starts_with( $current_path, 'questions/question/' ) ||
		anteenti_tqaui_starts_with( $current_path, 'questions/profile/' ) ||
		anteenti_tqaui_starts_with( $current_path, 'questions/tags/' ) ||
		anteenti_tqaui_starts_with( $current_path, 'questions/categories/' ) ||
		anteenti_tqaui_starts_with( $current_path, 'members/' )
	) {
		$is_qa = true;
	}

	return apply_filters( 'anteenti_tqaui_is_qa_area', $is_qa );
}


/**
 * Detect the current Q&A page type.
 */
function anteenti_tqaui_get_page_type() {
	$current_path = anteenti_tqaui_get_current_path();

	if ( is_search() ) {
		return 'search';
	}

	if ( is_front_page() || '' === $current_path ) {
		return 'home';
	}

	/**
	 * BuddyPress member profile pages.
	 *
	 * Examples:
	 * /members/username/
	 * /members/username/qa/
	 * /members/username/profile/
	 */
	if (
		anteenti_tqaui_starts_with( $current_path, 'members/' ) ||
		( function_exists( 'bp_is_user' ) && bp_is_user() )
	) {
		return 'profile';
	}

	if ( function_exists( 'ap_current_page' ) ) {
		$ap_page = ap_current_page();

		if ( 'ask' === $ap_page ) {
			return 'ask';
		}

		if ( 'question' === $ap_page ) {
			return 'single-question';
		}

		if ( 'profile' === $ap_page ) {
			return 'profile';
		}

		if ( 'tags' === $ap_page ) {
			return 'tags';
		}

		if ( 'categories' === $ap_page ) {
			return 'categories';
		}
	}

	if ( is_singular( 'question' ) || anteenti_tqaui_starts_with( $current_path, 'questions/question/' ) ) {
		return 'single-question';
	}

	if ( 'questions/ask' === $current_path ) {
		return 'ask';
	}

	if ( anteenti_tqaui_starts_with( $current_path, 'questions/profile/' ) ) {
		return 'profile';
	}

	if ( anteenti_tqaui_starts_with( $current_path, 'questions/tags/' ) ) {
		return 'tags';
	}

	if ( anteenti_tqaui_starts_with( $current_path, 'questions/categories' ) ) {
		return 'categories';
	}

	if ( 'questions' === $current_path ) {
		return 'questions';
	}

	return 'general';
}


/**
 * Helper to enqueue CSS file with cache-busting.
 */
function anteenti_tqaui_enqueue_style_file( $handle, $relative_path, $dependencies = array() ) {
	$file_path = ANTEENTI_TQAUI_PATH . $relative_path;
	$file_url  = ANTEENTI_TQAUI_URL . $relative_path;

	if ( file_exists( $file_path ) ) {
		wp_enqueue_style(
			$handle,
			$file_url,
			$dependencies,
			filemtime( $file_path )
		);
	}
}


/**
 * Helper to enqueue JS file with cache-busting.
 */
function anteenti_tqaui_enqueue_script_file( $handle, $relative_path, $dependencies = array() ) {
	$file_path = ANTEENTI_TQAUI_PATH . $relative_path;
	$file_url  = ANTEENTI_TQAUI_URL . $relative_path;

	if ( file_exists( $file_path ) ) {
		wp_enqueue_script(
			$handle,
			$file_url,
			$dependencies,
			filemtime( $file_path ),
			true
		);
	}
}


/**
 * Enqueue frontend assets.
 */
function anteenti_tqaui_enqueue_assets() {
	if ( is_admin() ) {
		return;
	}

	if ( ! anteenti_tqaui_is_qa_area() ) {
		return;
	}

	$page_type = anteenti_tqaui_get_page_type();

	wp_enqueue_style(
		'anteenti-anek-telugu-font',
		'https://fonts.googleapis.com/css2?family=Anek+Telugu:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	anteenti_tqaui_enqueue_style_file(
		'anteenti-tqaui-base',
		'assets/css/base.css',
		array( 'anteenti-anek-telugu-font' )
	);

	anteenti_tqaui_enqueue_style_file(
		'anteenti-tqaui-header-nav',
		'assets/css/header-nav.css',
		array( 'anteenti-tqaui-base' )
	);

	anteenti_tqaui_enqueue_style_file(
		'anteenti-tqaui-question-cards',
		'assets/css/question-cards.css',
		array( 'anteenti-tqaui-base' )
	);

	/**
	 * AnteEnti Component CSS Loader v1
	 *
	 * Explanation:
	 * These files load CSS for reusable UI components.
	 *
	 * Current component CSS files:
	 * - Question Card Component v1
	 * - Answer Card Component v1
	 * - Profile Card Component v1
	 * - Meta Row Component v1
	 * - Pill Component v1
	 * - Badge Component v1
	 * - Rank Component v1
	 */
	anteenti_tqaui_enqueue_style_file(
		'anteenti-tqaui-component-question-card',
		'assets/css/components/question-card.css',
		array( 'anteenti-tqaui-question-cards' )
	);

	anteenti_tqaui_enqueue_style_file(
		'anteenti-tqaui-component-answer-card',
		'assets/css/components/answer-card.css',
		array( 'anteenti-tqaui-component-question-card' )
	);

	anteenti_tqaui_enqueue_style_file(
		'anteenti-tqaui-component-profile-card',
		'assets/css/components/profile-card.css',
		array( 'anteenti-tqaui-component-answer-card' )
	);

	anteenti_tqaui_enqueue_style_file(
		'anteenti-tqaui-component-meta-row',
		'assets/css/components/meta-row.css',
		array( 'anteenti-tqaui-component-profile-card' )
	);

	anteenti_tqaui_enqueue_style_file(
		'anteenti-tqaui-component-pill',
		'assets/css/components/pill.css',
		array( 'anteenti-tqaui-component-meta-row' )
	);

	anteenti_tqaui_enqueue_style_file(
		'anteenti-tqaui-component-badge',
		'assets/css/components/badge.css',
		array( 'anteenti-tqaui-component-pill' )
	);

	anteenti_tqaui_enqueue_style_file(
		'anteenti-tqaui-component-rank',
		'assets/css/components/rank.css',
		array( 'anteenti-tqaui-component-badge' )
	);

	anteenti_tqaui_enqueue_style_file(
		'anteenti-tqaui-mobile-nav',
		'assets/css/mobile-nav.css',
		array( 'anteenti-tqaui-base' )
	);

	anteenti_tqaui_enqueue_style_file(
		'anteenti-tqaui-footer',
		'assets/css/footer.css',
		array( 'anteenti-tqaui-base' )
	);

	/**
	 * Archive styles for Tags and Categories pages.
	 */
	if ( 'tags' === $page_type || 'categories' === $page_type ) {
		anteenti_tqaui_enqueue_style_file(
			'anteenti-tqaui-archive',
			'assets/css/archive.css',
			array( 'anteenti-tqaui-base', 'anteenti-tqaui-question-cards' )
		);
	}

	/**
	 * Search page styles.
	 */
	if ( 'search' === $page_type ) {
		anteenti_tqaui_enqueue_style_file(
			'anteenti-tqaui-search',
			'assets/css/search.css',
			array( 'anteenti-tqaui-base', 'anteenti-tqaui-question-cards' )
		);
	}

	if ( 'home' === $page_type || 'questions' === $page_type || 'single-question' === $page_type ) {
		anteenti_tqaui_enqueue_style_file(
			'anteenti-tqaui-home',
			'assets/css/home.css',
			array( 'anteenti-tqaui-base', 'anteenti-tqaui-question-cards' )
		);
	}

	if ( 'single-question' === $page_type ) {
		anteenti_tqaui_enqueue_style_file(
			'anteenti-tqaui-single-question',
			'assets/css/single-question.css',
			array( 'anteenti-tqaui-base', 'anteenti-tqaui-question-cards', 'anteenti-tqaui-component-answer-card' )
		);
	}

	if ( 'ask' === $page_type ) {
		anteenti_tqaui_enqueue_style_file(
			'anteenti-tqaui-ask-form',
			'assets/css/ask-form.css',
			array( 'anteenti-tqaui-base' )
		);

		anteenti_tqaui_enqueue_script_file(
			'anteenti-tqaui-ask-form',
			'assets/js/ask-form.js',
			array( 'anteenti-tqaui-context' )
		);
	}

	if ( 'profile' === $page_type ) {
		anteenti_tqaui_enqueue_style_file(
			'anteenti-tqaui-profile',
			'assets/css/profile.css',
			array( 'anteenti-tqaui-base', 'anteenti-tqaui-component-profile-card' )
		);

		anteenti_tqaui_enqueue_style_file(
			'anteenti-tqaui-bp-profile',
			'assets/css/bp-profile.css',
			array( 'anteenti-tqaui-base', 'anteenti-tqaui-component-profile-card' )
		);
	}

	wp_register_script(
		'anteenti-tqaui-context',
		false,
		array(),
		ANTEENTI_TQAUI_VERSION,
		true
	);

	wp_enqueue_script( 'anteenti-tqaui-context' );

	wp_localize_script(
		'anteenti-tqaui-context',
		'AnteEntiQAUI',
		array(
			'isQaArea' => anteenti_tqaui_is_qa_area(),
			'pageType' => $page_type,
			'homeUrl'  => home_url( '/' ),
			'askUrl'   => home_url( '/questions/ask/' ),
		)
	);

	anteenti_tqaui_enqueue_script_file(
		'anteenti-tqaui-mobile-nav',
		'assets/js/mobile-nav.js',
		array( 'anteenti-tqaui-context' )
	);
}
add_action( 'wp_enqueue_scripts', 'anteenti_tqaui_enqueue_assets', 20 );


/**
 * AnteEnti Component CSS Loader Console Log
 *
 * Explanation:
 * This temporary console log confirms that component CSS files are being
 * enqueued from the main plugin file.
 */
function anteenti_tqaui_component_css_console_log() {
	if ( is_admin() ) {
		return;
	}

	if ( ! anteenti_tqaui_is_qa_area() ) {
		return;
	}
	?>
	<script>
		console.log('AnteEnti Component CSS v1 loaded: Question Card, Answer Card, Profile Card, Meta Row, Pill, Badge, and Rank.');
	</script>
	<?php
}
add_action( 'wp_footer', 'anteenti_tqaui_component_css_console_log', 101 );


/**
 * Add safe body classes.
 */
function anteenti_tqaui_body_classes( $classes ) {
	if ( ! anteenti_tqaui_is_qa_area() ) {
		return $classes;
	}

	$page_type = anteenti_tqaui_get_page_type();

	$classes[] = 'anteenti-qa-ui';
	$classes[] = 'anteenti-qa-page-' . sanitize_html_class( $page_type );

	return $classes;
}
add_filter( 'body_class', 'anteenti_tqaui_body_classes' );


/**
 * Get AnsPress question category taxonomy safely.
 *
 * Architecture note:
 * This function is kept as a backward-compatible wrapper because older
 * templates and page-shell functions may still call:
 *
 * anteenti_tqaui_get_question_category_taxonomy()
 *
 * The actual taxonomy detection now lives in:
 *
 * includes/data-sources/taxonomy-data-source.php
 *
 * Current flow:
 *
 * Main plugin wrapper
 * ↓
 * Taxonomy Data Source
 * ↓
 * WordPress taxonomy_exists()
 *
 * @return string Taxonomy name, or empty string if not found.
 */
function anteenti_tqaui_get_question_category_taxonomy() {
	if ( function_exists( 'anteenti_tqaui_taxonomy_data_source_get_question_category_taxonomy' ) ) {
		return anteenti_tqaui_taxonomy_data_source_get_question_category_taxonomy();
	}

	/*
	 * Safe fallback.
	 *
	 * This protects the site if the data-source file is not loaded for any
	 * reason. Once the architecture is fully stable, this fallback can remain
	 * because it is harmless.
	 */
	if ( taxonomy_exists( 'question_category' ) ) {
		return 'question_category';
	}

	if ( taxonomy_exists( 'questions_category' ) ) {
		return 'questions_category';
	}

	return '';
}


/**
 * Get AnsPress question tag taxonomy safely.
 *
 * Architecture note:
 * This function is kept as a backward-compatible wrapper because older
 * templates and page-shell functions may still call:
 *
 * anteenti_tqaui_get_question_tag_taxonomy()
 *
 * The actual taxonomy detection now lives in:
 *
 * includes/data-sources/taxonomy-data-source.php
 *
 * Current flow:
 *
 * Main plugin wrapper
 * ↓
 * Taxonomy Data Source
 * ↓
 * WordPress taxonomy_exists()
 *
 * @return string Taxonomy name, or empty string if not found.
 */
function anteenti_tqaui_get_question_tag_taxonomy() {
	if ( function_exists( 'anteenti_tqaui_taxonomy_data_source_get_question_tag_taxonomy' ) ) {
		return anteenti_tqaui_taxonomy_data_source_get_question_tag_taxonomy();
	}

	/*
	 * Safe fallback.
	 *
	 * This protects the site if the data-source file is not loaded for any
	 * reason. Once the architecture is fully stable, this fallback can remain
	 * because it is harmless.
	 */
	if ( taxonomy_exists( 'question_tag' ) ) {
		return 'question_tag';
	}

	if ( taxonomy_exists( 'questions_tag' ) ) {
		return 'questions_tag';
	}

	return '';
}


/**
 * Render topic category cards.
 *
 * Architecture note:
 * This renderer now asks the Taxonomy Data Source for category terms.
 * The HTML output is intentionally kept the same to avoid layout changes.
 *
 * @return string
 */
function anteenti_tqaui_render_topic_cards() {
	if ( function_exists( 'anteenti_tqaui_taxonomy_data_source_get_question_categories' ) ) {
		$terms = anteenti_tqaui_taxonomy_data_source_get_question_categories(
			array(
				'hide_empty' => false,
				'number'     => 6,
			)
		);
	} else {
		$taxonomy = anteenti_tqaui_get_question_category_taxonomy();

		if ( empty( $taxonomy ) ) {
			return '';
		}

		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => false,
				'number'     => 6,
			)
		);

		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return '';
		}
	}

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return '';
	}

	$output = '<div class="anteenti-topic-grid">';

	foreach ( $terms as $term ) {
		if ( function_exists( 'anteenti_tqaui_taxonomy_data_source_get_term_link' ) ) {
			$term_link = anteenti_tqaui_taxonomy_data_source_get_term_link( $term );
		} else {
			$term_link = get_term_link( $term );
		}

		if ( empty( $term_link ) || is_wp_error( $term_link ) ) {
			continue;
		}

		$output .= '<a class="anteenti-topic-card" href="' . esc_url( $term_link ) . '">';
		$output .= '<span class="anteenti-topic-icon" aria-hidden="true">ప్ర</span>';
		$output .= '<span class="anteenti-topic-name">' . esc_html( $term->name ) . '</span>';
		$output .= '<span class="anteenti-topic-count">' . esc_html( $term->count ) . ' ప్రశ్నలు</span>';
		$output .= '</a>';
	}

	$output .= '</div>';

	return $output;
}

/**
 * Render left sidebar.
 *
 * Architecture note:
 * This renderer now asks the Taxonomy Data Source for category terms.
 * The HTML output is intentionally kept the same to avoid layout changes.
 *
 * @return string
 */
function anteenti_tqaui_render_left_sidebar() {
	if ( function_exists( 'anteenti_tqaui_taxonomy_data_source_get_question_categories' ) ) {
		$terms = anteenti_tqaui_taxonomy_data_source_get_question_categories(
			array(
				'hide_empty' => false,
				'number'     => 8,
			)
		);
	} else {
		$taxonomy = anteenti_tqaui_get_question_category_taxonomy();
		$terms    = array();

		if ( ! empty( $taxonomy ) ) {
			$terms = get_terms(
				array(
					'taxonomy'   => $taxonomy,
					'hide_empty' => false,
					'number'     => 8,
				)
			);

			if ( empty( $terms ) || is_wp_error( $terms ) ) {
				$terms = array();
			}
		}
	}

	$output  = '<aside class="anteenti-home-left" aria-label="Question filters">';
	$output .= '<div class="anteenti-sidebar-card">';
	$output .= '<h3 class="anteenti-sidebar-title">ప్రశ్నల వడపోత</h3>';
	$output .= '<ul class="anteenti-sidebar-list">';
	$output .= '<li><a class="anteenti-sidebar-link" href="' . esc_url( home_url( '/' ) ) . '"><span>అన్ని ప్రశ్నలు</span></a></li>';
	$output .= '<li><a class="anteenti-sidebar-link" href="' . esc_url( home_url( '/questions/?sort=active' ) ) . '"><span>చురుకైనవి</span></a></li>';
	$output .= '<li><a class="anteenti-sidebar-link" href="' . esc_url( home_url( '/questions/?sort=newest' ) ) . '"><span>కొత్తవి</span></a></li>';
	$output .= '<li><a class="anteenti-sidebar-link" href="' . esc_url( home_url( '/questions/?sort=unanswered' ) ) . '"><span>సమాధానం లేనివి</span></a></li>';
	$output .= '</ul>';
	$output .= '</div>';

	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		$output .= '<div class="anteenti-sidebar-card">';
		$output .= '<h3 class="anteenti-sidebar-title">విభాగాలు</h3>';
		$output .= '<ul class="anteenti-sidebar-list">';

		foreach ( $terms as $term ) {
			if ( function_exists( 'anteenti_tqaui_taxonomy_data_source_get_term_link' ) ) {
				$term_link = anteenti_tqaui_taxonomy_data_source_get_term_link( $term );
			} else {
				$term_link = get_term_link( $term );
			}

			if ( empty( $term_link ) || is_wp_error( $term_link ) ) {
				continue;
			}

			$output .= '<li>';
			$output .= '<a class="anteenti-sidebar-link" href="' . esc_url( $term_link ) . '">';
			$output .= '<span>' . esc_html( $term->name ) . '</span>';
			$output .= '<span class="anteenti-sidebar-count">' . esc_html( $term->count ) . '</span>';
			$output .= '</a>';
			$output .= '</li>';
		}

		$output .= '</ul>';
		$output .= '</div>';
	}

	$output .= '</aside>';

	return $output;
}

/**
 * Render right sidebar.
 *
 * Architecture note:
 * This renderer now asks the Taxonomy Data Source for tag terms.
 * The HTML output is intentionally kept the same to avoid layout changes.
 *
 * @return string
 */
function anteenti_tqaui_render_right_sidebar() {
	if ( function_exists( 'anteenti_tqaui_taxonomy_data_source_get_question_tags' ) ) {
		$tags = anteenti_tqaui_taxonomy_data_source_get_question_tags(
			array(
				'hide_empty' => false,
				'number'     => 10,
			)
		);
	} else {
		$tag_taxonomy = anteenti_tqaui_get_question_tag_taxonomy();
		$tags         = array();

		if ( ! empty( $tag_taxonomy ) ) {
			$tags = get_terms(
				array(
					'taxonomy'   => $tag_taxonomy,
					'hide_empty' => false,
					'number'     => 10,
				)
			);

			if ( empty( $tags ) || is_wp_error( $tags ) ) {
				$tags = array();
			}
		}
	}

	$output  = '<aside class="anteenti-home-right" aria-label="Trending questions and topics">';

	$output .= '<div class="anteenti-sidebar-card">';
	$output .= '<h3 class="anteenti-sidebar-title">ట్రెండింగ్ ప్రశ్నలు</h3>';
	$output .= '<ul class="anteenti-sidebar-list">';
	$output .= '<li><a class="anteenti-sidebar-link" href="' . esc_url( home_url( '/' ) ) . '"><span>ఈ రోజు ఎక్కువగా చూసినవి</span></a></li>';
	$output .= '<li><a class="anteenti-sidebar-link" href="' . esc_url( home_url( '/' ) ) . '"><span>కొత్త చర్చలు</span></a></li>';
	$output .= '<li><a class="anteenti-sidebar-link" href="' . esc_url( home_url( '/' ) ) . '"><span>సమాధానం కావాల్సినవి</span></a></li>';
	$output .= '</ul>';
	$output .= '</div>';

	if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
		$output .= '<div class="anteenti-sidebar-card">';
		$output .= '<h3 class="anteenti-sidebar-title">ప్రసిద్ధ టాపిక్స్</h3>';
		$output .= '<ul class="anteenti-sidebar-list">';

		foreach ( $tags as $tag ) {
			if ( function_exists( 'anteenti_tqaui_taxonomy_data_source_get_term_link' ) ) {
				$tag_link = anteenti_tqaui_taxonomy_data_source_get_term_link( $tag );
			} else {
				$tag_link = get_term_link( $tag );
			}

			if ( empty( $tag_link ) || is_wp_error( $tag_link ) ) {
				continue;
			}

			$output .= '<li>';
			$output .= '<a class="anteenti-sidebar-link" href="' . esc_url( $tag_link ) . '">';
			$output .= '<span>#' . esc_html( $tag->name ) . '</span>';
			$output .= '<span class="anteenti-sidebar-count">' . esc_html( $tag->count ) . '</span>';
			$output .= '</a>';
			$output .= '</li>';
		}

		$output .= '</ul>';
		$output .= '</div>';
	}

	$output .= '<div class="anteenti-sidebar-card">';
	$output .= '<h3 class="anteenti-sidebar-title">టాప్ కాంట్రిబ్యూటర్స్</h3>';
	$output .= '<p class="anteenti-card-text">ఇక్కడ తర్వాత ఎక్కువగా సమాధానాలు ఇచ్చిన సభ్యులను చూపించవచ్చు.</p>';
	$output .= '</div>';

	$output .= '</aside>';

	return $output;
}

/**
 * Render AnsPress questions feed safely.
 */
function anteenti_tqaui_render_anspress_feed() {
	if ( shortcode_exists( 'anspress' ) ) {
		return do_shortcode( '[anspress]' );
	}

	return '<div class="anteenti-card"><p class="anteenti-card-text">AnsPress shortcode కనబడలేదు. దయచేసి AnsPress plugin active గా ఉందో లేదో చూడండి.</p></div>';
}


/**
 * Homepage shell shortcode.
 *
 * Usage:
 * [anteenti_qa_home]
 */
function anteenti_tqaui_home_shortcode() {
	ob_start();
	?>

	<main class="anteenti-home">
		<div class="anteenti-home-inner">

			<section class="anteenti-home-hero" aria-label="Telugu questions and answers introduction">
				<div class="anteenti-home-hero-content">

					<div class="anteenti-home-eyebrow">
						తెలుగు ప్రజల కోసం ప్రశ్నలు & సమాధానాలు
					</div>

					<h1 class="anteenti-home-title">
						మీ సందేహానికి తెలుగులో స్పష్టమైన సమాధానం
					</h1>

					<p class="anteenti-home-description">
						రోజువారీ జీవితం, విద్య, ఉద్యోగం, టెక్నాలజీ, డబ్బు, ఆరోగ్యం, సంప్రదాయం — ఏ విషయమైనా తెలుగులో అడగండి, తెలుగులోనే సమాధానాలు పొందండి.
					</p>

					<div class="anteenti-home-actions">
						<a class="anteenti-btn anteenti-btn-action" href="<?php echo esc_url( home_url( '/questions/ask/' ) ); ?>">
							ప్రశ్న అడగండి
						</a>

						<a class="anteenti-btn anteenti-btn-outline" href="<?php echo esc_url( home_url( '/questions/categories/' ) ); ?>">
							విభాగాలు చూడండి
						</a>
					</div>

					<form id="anteenti-search" class="anteenti-home-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<span class="anteenti-home-search-icon" aria-hidden="true">⌕</span>

						<input
							class="anteenti-home-search-input"
							type="search"
							name="s"
							placeholder="మీ ప్రశ్నను ఇక్కడ వెతకండి..."
							value="<?php echo esc_attr( get_search_query() ); ?>"
						/>

						<input type="hidden" name="post_type" value="question" />
					</form>

				</div>
			</section>

			<section class="anteenti-topic-section" aria-label="Popular Telugu question categories">
				<div class="anteenti-topic-header">
					<h2 class="anteenti-topic-title">ప్రధాన విభాగాలు</h2>

					<a class="anteenti-topic-view-all" href="<?php echo esc_url( home_url( '/questions/categories/' ) ); ?>">
						అన్నీ చూడండి
					</a>
				</div>

				<?php echo anteenti_tqaui_render_topic_cards(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

			</section>

			<section class="anteenti-home-layout" aria-label="Questions feed layout">

				<?php echo anteenti_tqaui_render_left_sidebar(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

				<div class="anteenti-home-feed">
					<div class="anteenti-feed-header">
						<h2 class="anteenti-feed-title">తాజా ప్రశ్నలు</h2>

						<div class="anteenti-feed-filter">
							<a class="anteenti-btn anteenti-btn-soft" href="<?php echo esc_url( home_url( '/questions/?sort=newest' ) ); ?>">
								కొత్తవి
							</a>

							<a class="anteenti-btn anteenti-btn-outline" href="<?php echo esc_url( home_url( '/questions/?sort=active' ) ); ?>">
								చురుకైనవి
							</a>
						</div>
					</div>

					<?php echo anteenti_tqaui_render_anspress_feed(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>

				<?php echo anteenti_tqaui_render_right_sidebar(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

			</section>

		</div>
	</main>

	<?php
	return ob_get_clean();
}
add_shortcode( 'anteenti_qa_home', 'anteenti_tqaui_home_shortcode' );


/**
 * Render mobile bottom navigation.
 */
function anteenti_tqaui_render_mobile_bottom_nav() {
	if ( is_admin() ) {
		return;
	}

	if ( ! anteenti_tqaui_is_qa_area() ) {
		return;
	}

	$page_type = anteenti_tqaui_get_page_type();

	$home_active    = in_array( $page_type, array( 'home', 'questions' ), true ) ? ' is-active' : '';
	$search_active  = 'search' === $page_type ? ' is-active' : '';
	$ask_active     = 'ask' === $page_type ? ' is-active' : '';
	$topics_active  = in_array( $page_type, array( 'tags', 'categories' ), true ) ? ' is-active' : '';
	$profile_active = 'profile' === $page_type ? ' is-active' : '';

	$profile_url = home_url( '/members/' );

	if ( is_user_logged_in() ) {
		$current_user = wp_get_current_user();

		if ( $current_user && ! empty( $current_user->user_nicename ) ) {
			$profile_url = home_url( '/members/' . $current_user->user_nicename . '/' );
		}
	}
	?>
	<nav class="anteenti-mobile-bottom-nav" aria-label="Mobile Q&A navigation" data-anteenti-bottom-nav="true">
		<a class="anteenti-mobile-nav-item<?php echo esc_attr( $home_active ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="anteenti-mobile-nav-icon" aria-hidden="true">🏠</span>
			<span class="anteenti-mobile-nav-label">హోమ్</span>
		</a>

		<a class="anteenti-mobile-nav-item<?php echo esc_attr( $search_active ); ?>" href="<?php echo esc_url( home_url( '/#anteenti-search' ) ); ?>">
			<span class="anteenti-mobile-nav-icon" aria-hidden="true">🔎</span>
			<span class="anteenti-mobile-nav-label">వెతుకు</span>
		</a>

		<a class="anteenti-mobile-nav-item anteenti-mobile-nav-ask<?php echo esc_attr( $ask_active ); ?>" href="<?php echo esc_url( home_url( '/questions/ask/' ) ); ?>">
			<span class="anteenti-mobile-nav-icon" aria-hidden="true">✍️</span>
			<span class="anteenti-mobile-nav-label">అడుగు</span>
		</a>

		<a class="anteenti-mobile-nav-item<?php echo esc_attr( $topics_active ); ?>" href="<?php echo esc_url( home_url( '/questions/categories/' ) ); ?>">
			<span class="anteenti-mobile-nav-icon" aria-hidden="true">📚</span>
			<span class="anteenti-mobile-nav-label">విభాగాలు</span>
		</a>

		<a class="anteenti-mobile-nav-item<?php echo esc_attr( $profile_active ); ?>" href="<?php echo esc_url( $profile_url ); ?>">
			<span class="anteenti-mobile-nav-icon" aria-hidden="true">👤</span>
			<span class="anteenti-mobile-nav-label">ప్రొఫైల్</span>
		</a>
	</nav>
	<?php
}
add_action( 'wp_footer', 'anteenti_tqaui_render_mobile_bottom_nav', 30 );


/**
 * Prevent empty WordPress search pages like /?s=
 * from rendering strange mixed content.
 */
function anteenti_tqaui_redirect_empty_search() {
	if ( is_admin() ) {
		return;
	}

	if ( ! is_search() ) {
		return;
	}

	$search_query = get_search_query();

	if ( '' === trim( $search_query ) ) {
		wp_safe_redirect( home_url( '/#anteenti-search' ) );
		exit;
	}
}
add_action( 'template_redirect', 'anteenti_tqaui_redirect_empty_search' );


/**
 * Keep frontend search focused on AnsPress question posts only.
 */
function anteenti_tqaui_limit_search_to_questions( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( ! $query->is_search() ) {
		return;
	}

	$search_query = get_search_query();

	if ( '' === trim( $search_query ) ) {
		return;
	}

	$query->set( 'post_type', array( 'question' ) );
}
add_action( 'pre_get_posts', 'anteenti_tqaui_limit_search_to_questions' );


/**
 * Override selected AnsPress templates with AnteEnti UI templates.
 */
function anteenti_tqaui_override_anspress_templates( $template_path ) {
	$template_name = basename( $template_path );

	/**
	 * Normal AnsPress templates.
	 */
	$allowed_templates = array(
		'question-list-item.php',
		'single-question.php',
		'answer.php',
	);

	if ( in_array( $template_name, $allowed_templates, true ) ) {
		$custom_template = ANTEENTI_TQAUI_PATH . 'templates/anspress/' . $template_name;

		if ( file_exists( $custom_template ) ) {
			return $custom_template;
		}
	}

	/**
	 * BuddyPress AnsPress templates.
	 */
	if ( false !== strpos( $template_path, 'buddypress/question-item.php' ) ) {
		$custom_template = ANTEENTI_TQAUI_PATH . 'templates/anspress/buddypress/question-item.php';

		if ( file_exists( $custom_template ) ) {
			return $custom_template;
		}
	}

	if ( false !== strpos( $template_path, 'buddypress/answer-item.php' ) ) {
		$custom_template = ANTEENTI_TQAUI_PATH . 'templates/anspress/buddypress/answer-item.php';

		if ( file_exists( $custom_template ) ) {
			return $custom_template;
		}
	}

	return $template_path;
}
add_filter( 'ap_get_theme_location', 'anteenti_tqaui_override_anspress_templates', 20 );


/**
 * Compatibility wrapper for single question template.
 */
function anteenti_qa_render_left_sidebar() {
	if ( function_exists( 'anteenti_tqaui_render_left_sidebar' ) ) {
		echo anteenti_tqaui_render_left_sidebar(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}


/**
 * Compatibility wrapper for single question template.
 */
function anteenti_qa_render_right_sidebar() {
	if ( function_exists( 'anteenti_tqaui_render_right_sidebar' ) ) {
		echo anteenti_tqaui_render_right_sidebar(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}


/**
 * AnteEnti Component Architecture Loader v1
 *
 * Explanation:
 * This loads the dedicated component loader file.
 *
 * The actual component file loading now lives in:
 *
 * includes/component-loader.php
 */
$anteenti_component_loader = ANTEENTI_TQAUI_PATH . 'includes/component-loader.php';

if ( file_exists( $anteenti_component_loader ) ) {
	require_once $anteenti_component_loader;
}


/**
 * BuddyPress profile redesign module.
 */
$anteenti_bp_profile_module = ANTEENTI_TQAUI_PATH . 'includes/buddypress-profile.php';

if ( file_exists( $anteenti_bp_profile_module ) ) {
	require_once $anteenti_bp_profile_module;
}