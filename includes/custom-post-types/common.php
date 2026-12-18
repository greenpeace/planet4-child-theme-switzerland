<?php

/**
 * Map GPCH custom post types to the master theme's Timber Post class,
 * so templates can use its methods (e.g. get_author_override(), author).
 *
 * @param array $classmap The existing Timber post classmap.
 *
 * @return array
 */
function gpch_timber_post_classmap( $classmap ) {
	$classmap['gpch_magazinearticle'] = \P4\MasterTheme\Post::class;
	$classmap['gpch_magazine_issue']  = \P4\MasterTheme\Post::class;
	$classmap['gpch_event']           = \P4\MasterTheme\Post::class;

	return $classmap;
}

/**
 * Load the master theme's post styles on custom single templates it doesn't recognize as "post".
 *
 * @return void
 */
function gpch_enqueue_post_type_styles() {
	if ( ! is_single() || ! in_array( get_post_type(), [ 'gpch_magazinearticle', 'gpch_event' ], true ) ) {
		return;
	}

	$css_file = get_template_directory() . '/assets/build/post.min.css';

	if ( ! file_exists( $css_file ) ) {
		return;
	}

	wp_enqueue_style(
		'post-type--post',
		get_template_directory_uri() . '/assets/build/post.min.css',
		[ 'parent-style' ],
		filectime( $css_file )
	);
}


/**
 * Create meta box for custom post types
 *
 * Uses the post meta boxes of Planet4 in custom post types
 */
function gpch_create_custom_post_type_metabox() {
	if ( function_exists( 'new_cmb2_box' ) ) {
		$prefix = 'p4_';

		$p4_post = new_cmb2_box(
			[
				'id'           => $prefix . 'gpch_custom_post_type_metabox',
				'title'        => __( 'Post Articles Element Fields', 'planet4-child-theme-switzerland' ),
				'object_types' => [ 'gpch_magazinearticle' ], // at the moment only for Magazine Articles
			]
		);

		$p4_post->add_field(
			[
				'name' => __( 'Author Override', 'planet4-child-theme-switzerland' ),
				'desc' => __( 'Enter author name if you want to override the author', 'planet4-child-theme-switzerland' ),
				'id'   => $prefix . 'author_override',
				'type' => 'text_medium',
			]
		);

	}
}
