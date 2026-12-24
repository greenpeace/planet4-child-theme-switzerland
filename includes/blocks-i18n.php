<?php
/**
 * Register JS translation loading for the food quiz frontend view script.
 *
 * @return void
 */
function gpch_set_food_quiz_script_translations() {
	if ( is_admin() ) {
		return;
	}

	$handle = 'planet4-child-theme-switzerland-food-quiz-view-script';

	if ( ! wp_script_is( $handle, 'registered' ) ) {
		return;
	}

	wp_set_script_translations(
		$handle,
		'planet4-child-theme-switzerland',
		get_stylesheet_directory() . '/languages'
	);
}

add_action( 'init', 'gpch_set_food_quiz_script_translations', 20 );

/**
 * Register JS translation loading for the year-end campaign frontend view script.
 *
 * @return void
 */
function gpch_set_year_end_campaign_2026_script_translations() {
	if ( is_admin() ) {
		return;
	}

	$handle = 'planet4-child-theme-switzerland-year-end-campaign-2026-view-script';

	if ( ! wp_script_is( $handle, 'registered' ) ) {
		return;
	}

	wp_set_script_translations(
		$handle,
		'planet4-child-theme-switzerland',
		get_stylesheet_directory() . '/languages'
	);
}

add_action( 'init', 'gpch_set_year_end_campaign_2026_script_translations', 20 );

/**
 * Load the Events editor translations from the theme.
 *
 * @return void
 */
function gpch_set_events_script_translations() {
	wp_set_script_translations(
		'planet4-child-theme-switzerland-events-editor-script',
		'planet4-child-theme-switzerland',
		get_stylesheet_directory() . '/languages'
	);
}
add_action( 'init', 'gpch_set_events_script_translations', 20 );

/**
 * Load Form Progress metadata and frontend translations for Swiss locales.
 *
 * @return void
 */
function gpch_load_form_progress_translations() {
	$locale   = determine_locale();
	$language = strtolower( substr( $locale, 0, 2 ) );
	if ( ! in_array( $language, [ 'de', 'fr', 'it' ], true ) ) {
		return;
	}
	load_textdomain(
		'planet4-child-theme-switzerland-form-progress',
		get_stylesheet_directory() . '/languages/planet4-child-theme-switzerland-' . $language . '.mo',
		$locale
	);
}
add_action( 'init', 'gpch_load_form_progress_translations', 9 );

/**
 * Load the Form Progress editor translations from the theme.
 *
 * @return void
 */
function gpch_set_form_progress_script_translations() {
	wp_set_script_translations(
		'planet4-child-theme-switzerland-form-progress-editor-script',
		'planet4-child-theme-switzerland',
		get_stylesheet_directory() . '/languages'
	);
}
add_action( 'init', 'gpch_set_form_progress_script_translations', 20 );
