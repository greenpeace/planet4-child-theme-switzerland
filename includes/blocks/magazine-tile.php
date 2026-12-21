<?php

/**
 * Register the server-side renderer for magazine tile blocks.
 *
 * @param array  $args Block registration arguments.
 * @param string $name Block name.
 * @return array
 */
function gpch_magazine_tile_block_args( $args, $name ) {
	if ( 'planet4-child-theme-switzerland/magazine-tile' === $name ) {
		$args['render_callback'] = 'gpch_render_magazine_tile';
	}
	return $args;
}

add_filter( 'register_block_type_args', 'gpch_magazine_tile_block_args', 10, 2 );

/**
 * Register the issue-specific editor choices endpoint.
 *
 * @return void
 */
function gpch_magazine_register_block_routes() {
	register_rest_route(
		'gpch/v1',
		'/magazine-issues/(?P<id>\d+)/tiles',
		array(
			'methods'             => 'GET',
			'permission_callback' => function ( $request ) {
				$id = (int) $request['id'];
				return 'gpch_magazine_issue' === get_post_type( $id ) && current_user_can( 'edit_post', $id );
			},
			'callback'            => 'gpch_magazine_tile_choices',
		)
	);
}

add_action( 'rest_api_init', 'gpch_magazine_register_block_routes' );

/**
 * Return the articles assigned to this issue and published Calls to Action.
 *
 * @param WP_REST_Request $request The request.
 * @return array
 */
function gpch_magazine_tile_choices( $request ) {
	$issue_id = (int) $request['id'];
	// The editor's admin language may differ from the issue's language, which must determine the available tiles.
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
	$language = apply_filters( 'wpml_post_language_details', null, $issue_id );
	$code     = is_array( $language ) ? ( $language['language_code'] ?? null ) : null;
	if ( ! is_string( $code ) || '' === $code ) {
		return gpch_magazine_tile_choices_for_issue( $issue_id );
	}

	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
	do_action( 'wpml_switch_language', $code );
	try {
		return gpch_magazine_tile_choices_for_issue( $issue_id );
	} finally {
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
		do_action( 'wpml_switch_language', null );
	}
}

/**
 * Get editor choices for an issue in the current language.
 *
 * @param int $issue_id The magazine issue ID.
 * @return array
 */
function gpch_magazine_tile_choices_for_issue( $issue_id ) {
	$articles = get_posts(
		array(
			'post_type'        => 'gpch_magazinearticle',
			'post_status'      => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page'   => -1,
			'meta_key'         => 'magazine_issue',
			'meta_value'       => $issue_id,
			'orderby'          => 'title',
			'order'            => 'ASC',
			'suppress_filters' => false,
		)
	);
	$ctas     = get_posts(
		array(
			'post_type'        => 'gpch_cta',
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'orderby'          => 'title',
			'order'            => 'ASC',
			'suppress_filters' => false,
		)
	);
	$choices  = array();
	foreach ( array_merge( $articles, $ctas ) as $post ) {
		if ( 'publish' !== $post->post_status && ( ! current_user_can( 'edit_post', $post->ID ) || ( 'private' === $post->post_status && ! current_user_can( 'read_post', $post->ID ) ) ) ) {
			continue;
		}
		$is_cta = 'gpch_cta' === $post->post_type;
		$action = $is_cta ? get_field( 'cta_action_text', $post->ID ) : '';
		$link   = $is_cta ? get_field( 'cta_link', $post->ID ) : null;
		if ( $is_cta && ! gpch_magazine_cta_is_valid( $link, $action ) ) {
			continue;
		}
		$terms     = $is_cta ? false : get_the_terms( $post->ID, 'gpch_magazine_section' );
		$image     = get_the_post_thumbnail_url( $post, 'large' );
		$choices[] = array(
			'id'       => $post->ID,
			'type'     => $is_cta ? 'cta' : 'article',
			'title'    => html_entity_decode( get_the_title( $post ), ENT_QUOTES | ENT_HTML5, get_bloginfo( 'charset' ) ),
			'status'   => $post->post_status,
			'image'    => $image ? $image : '',
			'sections' => is_array( $terms ) ? wp_list_pluck( $terms, 'name' ) : array(),
			'action'   => $action,
		);
	}
	return $choices;
}

/**
 * Check that a CTA has a usable destination and action text.
 *
 * @param mixed $link CTA link field.
 * @param mixed $action CTA action text.
 * @return bool
 */
function gpch_magazine_cta_is_valid( $link, $action ) {
	return is_array( $link ) && isset( $link['url'] ) && is_string( $link['url'] )
		&& '' !== esc_url_raw( $link['url'], array( 'http', 'https' ) )
		&& is_string( $action ) && '' !== trim( $action );
}

/**
 * Render a single issue tile, enforcing issue membership and visibility.
 *
 * @param array    $attributes Block attributes.
 * @param string   $content Block content.
 * @param WP_Block $block Block instance.
 * @return string
 */
function gpch_render_magazine_tile( $attributes, $content, $block ) {
	$issue_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : 0;
	if ( 'gpch_magazine_issue' !== get_post_type( $issue_id ) ) {
		return '';
	}
	$preview = is_preview() && current_user_can( 'edit_post', $issue_id );
	$id      = isset( $attributes['postId'] ) ? absint( $attributes['postId'] ) : 0;
	$type    = $attributes['type'] ?? 'article';
	$post    = $id ? get_post( $id ) : null;
	$is_cta  = 'cta' === $type;
	$valid   = in_array( $type, array( 'article', 'cta' ), true ) && $post
		&& $post->post_type === ( $is_cta ? 'gpch_cta' : 'gpch_magazinearticle' )
		&& ( $is_cta || (int) get_post_meta( $id, 'magazine_issue', true ) === $issue_id );
	$url     = '';
	$action  = '';
	$target  = '_self';
	if ( $valid && $is_cta && 'publish' === $post->post_status ) {
		$link   = get_field( 'cta_link', $id );
		$action = get_field( 'cta_action_text', $id );
		if ( gpch_magazine_cta_is_valid( $link, $action ) ) {
			$url    = esc_url_raw( $link['url'], array( 'http', 'https' ) );
			$target = isset( $link['target'] ) && '_blank' === $link['target'] ? '_blank' : '_self';
		}
	} elseif ( $valid && ! $is_cta ) {
		if ( 'publish' === $post->post_status ) {
			$url = get_permalink( $id );
		} elseif ( $preview && in_array( $post->post_status, array( 'draft', 'pending', 'future', 'private' ), true )
			&& current_user_can( 'edit_post', $id ) && ( 'private' !== $post->post_status || current_user_can( 'read_post', $id ) ) ) {
			$url = get_preview_post_link( $id );
		}
	}
	if ( ! $url ) {
		return $preview ? '<div role="status">' . esc_html__( 'This magazine tile is unavailable. Check its selection and publication status.', 'planet4-child-theme-switzerland' ) . '</div>' : '';
	}

	// When changing tile markup, also check the editor preview in src/blocks/magazine-tile/index.js.
	$size  = $attributes['size'] ?? '1x1';
	$size  = in_array( $size, array( '1x1', '1x2', '2x2' ), true ) ? $size : '1x1';
	$title = get_the_title( $post );
	$image = get_the_post_thumbnail_url( $post, 'large' );
	$class = 'magazine-grid-item magazine-grid-item--' . $size . ( $is_cta ? ' magazine-grid-item--cta' : '' );
	$html  = '<a href="' . esc_url( $url ) . '" class="' . esc_attr( $class ) . '"';
	$html .= ' data-ga-category="Magazine" data-ga-action="' . esc_attr( $is_cta ? 'Call to Action' : 'View Article' ) . '" data-ga-label="' . esc_attr( $title ) . '"';
	if ( $image ) {
		$html .= ' style="' . esc_attr( "background-image: url('" . esc_url( $image ) . "')" ) . '"';
	}
	if ( $is_cta ) {
		$html .= ' target="' . esc_attr( $target ) . '"' . ( '_blank' === $target ? ' rel="noopener noreferrer"' : '' );
	}
	$html .= '>';
	if ( ! $is_cta ) {
		$terms = get_the_terms( $id, 'gpch_magazine_section' );
		$html .= '<span class="magazine-grid-item-sections">';
		foreach ( is_array( $terms ) ? $terms : array() as $term ) {
			$html .= '<span class="magazine-grid-item-section">' . esc_html( $term->name ) . '</span>';
		}
		$html .= '</span>';
	}
	$html .= '<span class="magazine-grid-item-title">' . esc_html( $title ) . '</span>';
	$html .= $is_cta
		? '<span class="magazine-grid-item-action">' . esc_html( $action ) . '</span>'
		: '<svg class="magazine-grid-item-arrow" viewBox="0 0 28 28" aria-hidden="true" focusable="false"><circle cx="14" cy="14" r="13" /><path d="M7 14h13m-5-5 5 5-5 5" /></svg>';
	return $html . '</a>';
}
