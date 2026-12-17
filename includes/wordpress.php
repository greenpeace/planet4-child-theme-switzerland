<?php

/**
 * Filter to show more search results when adding pages to the menu
 *
 * @param WP_Query $q The current WP Query object.
 *
 * @return WQ_Query $q
 */
function gpch_search_more_menu_pages( $q ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( isset( $_POST['action'] ) && $_POST['action'] === 'menu-quick-search' && isset( $_POST['menu-settings-column-nonce'] ) ) {
		if ( is_a( $q->query_vars['walker'], 'Walker_Nav_Menu_Checklist' ) ) {
			$q->query_vars['posts_per_page'] = 100;
		}
	}

	return $q;
}

add_action( 'pre_get_posts', 'gpch_search_more_menu_pages', 10, 2 );

/**
 * Ensure Timber can read the current WordPress locale's number format.
 *
 * @param object $twig Twig environment.
 * @return object
 */
function gpch_ensure_timber_number_format( $twig ) {
	global $wp_locale;

	if ( ! is_object( $wp_locale ) ) {
		return $twig;
	}

	if ( ! isset( $wp_locale->number_format ) || ! is_array( $wp_locale->number_format ) ) {
		$wp_locale->number_format = array();
	}

	if ( ! isset( $wp_locale->number_format['decimal_point'] ) ) {
		// phpcs:ignore WordPress.WP.I18n.TextDomainMismatch -- This string belongs to WordPress core.
		$decimal_point                             = __( 'number_format_decimal_point', 'default' );
		$wp_locale->number_format['decimal_point'] = 'number_format_decimal_point' === $decimal_point ? '.' : $decimal_point;
	}

	if ( ! isset( $wp_locale->number_format['thousands_sep'] ) ) {
		// phpcs:ignore WordPress.WP.I18n.TextDomainMismatch -- This string belongs to WordPress core.
		$thousands_sep                             = __( 'number_format_thousands_sep', 'default' );
		$thousands_sep                             = str_replace( ' ', '&nbsp;', $thousands_sep );
		$wp_locale->number_format['thousands_sep'] = 'number_format_thousands_sep' === $thousands_sep ? "'" : $thousands_sep;
	}

	return $twig;
}

add_filter( 'timber/loader/twig', 'gpch_ensure_timber_number_format', 0 );
