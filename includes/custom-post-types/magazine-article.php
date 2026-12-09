<?php

/**
 * Register Custom Post Type for Magazine Article
 */
function gpch_custom_post_gpch_magazinearticle() {
	$labels = array(
		'name'                  => _x( 'Magazine Articles', 'Post Type General Name', 'planet4-child-theme-switzerland' ),
		'singular_name'         => _x( 'Magazine Article', 'Post Type Singular Name', 'planet4-child-theme-switzerland' ),
		'menu_name'             => __( 'Magazine', 'planet4-child-theme-switzerland' ),
		'name_admin_bar'        => __( 'Magazine Article', 'planet4-child-theme-switzerland' ),
		'archives'              => __( 'Magazine Article Archives', 'planet4-child-theme-switzerland' ),
		'attributes'            => __( 'Magazine Article Attributes', 'planet4-child-theme-switzerland' ),
		'all_items'             => __( 'All Magazine Articles', 'planet4-child-theme-switzerland' ),
		'add_new_item'          => __( 'Add New Magazine Article', 'planet4-child-theme-switzerland' ),
		'add_new'               => __( 'New Magazine Article', 'planet4-child-theme-switzerland' ),
		'new_item'              => __( 'New Magazine Article', 'planet4-child-theme-switzerland' ),
		'edit_item'             => __( 'Edit Magazine Article', 'planet4-child-theme-switzerland' ),
		'update_item'           => __( 'Update Magazine Article', 'planet4-child-theme-switzerland' ),
		'view_item'             => __( 'View Magazine Article', 'planet4-child-theme-switzerland' ),
		'view_items'            => __( 'View Magazine Articles', 'planet4-child-theme-switzerland' ),
		'search_items'          => __( 'Search Magazine Article', 'planet4-child-theme-switzerland' ),
		'not_found'             => __( 'Not found', 'planet4-child-theme-switzerland' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'planet4-child-theme-switzerland' ),
		'featured_image'        => __( 'Title Image', 'planet4-child-theme-switzerland' ),
		'set_featured_image'    => __( 'Set title image', 'planet4-child-theme-switzerland' ),
		'remove_featured_image' => __( 'Remove title image', 'planet4-child-theme-switzerland' ),
		'use_featured_image'    => __( 'Use as title image', 'planet4-child-theme-switzerland' ),
		'insert_into_item'      => __( 'Insert into Magazine Article', 'planet4-child-theme-switzerland' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'planet4-child-theme-switzerland' ),
		'items_list'            => __( 'Magazine Articles list', 'planet4-child-theme-switzerland' ),
		'items_list_navigation' => __( 'Magazine Articles list navigation', 'planet4-child-theme-switzerland' ),
		'filter_items_list'     => __( 'Filter Magazine Articles list', 'planet4-child-theme-switzerland' ),
	);

	$args = array(
		'label'               => __( 'Magazine Article', 'planet4-child-theme-switzerland' ),
		'description'         => __( 'Magazine Articles', 'planet4-child-theme-switzerland' ),
		'labels'              => $labels,
		'supports'            => array(
			'title',
			'editor',
			'thumbnail',
			'revisions',
			'author',
			'excerpt',
			'custom-fields',
		),
		'taxonomies'          => array( 'gpch_magazine_section', 'post_tag' ),
		'hierarchical'        => false,
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'menu_position'       => 13,
		'menu_icon'           => 'dashicons-book',
		'show_in_admin_bar'   => true,
		'show_in_nav_menus'   => false,
		'can_export'          => true,
		'has_archive'         => true,
		'exclude_from_search' => false,
		'publicly_queryable'  => true,
		'rewrite'             => array(
			'slug'       => 'magazine-article',
			'with_front' => true,
			'pages'      => false,
			'feeds'      => true,
		),
		'show_in_rest'        => true, // needed for Gutenberg editor
	);

	register_post_type( 'gpch_magazinearticle', $args );
}



/**
 * Add a custom template for GPCH Magazine Articles
 *
 * @param string $template_path The path to the template of a post of type gpch_magazinearticle.
 *
 * @return mixed|string
 */
function gpch_include_gpchmagazinearticle_template( $template_path ) {
	if ( get_post_type() === 'gpch_magazinearticle' ) {
		if ( is_single() ) {
			$template_path = get_stylesheet_directory() . '/includes/post-templates/gpch-magazinearticle-single.php';
		}
	}

	return $template_path;
}

/**
 * Replace the tags column with the magazine issue column.
 *
 * @param array $columns The article list columns.
 * @return array
 */
function gpch_magazinearticle_list_columns( $columns ) {
	$updated = array();
	foreach ( $columns as $key => $label ) {
		if ( in_array( $key, array( 'tags', 'taxonomy-post_tag' ), true ) ) {
			$updated['magazine_issue'] = __( 'Magazine Issue', 'planet4-child-theme-switzerland' );
			continue;
		}
		if ( 'date' === $key && ! isset( $updated['magazine_issue'] ) ) {
			$updated['magazine_issue'] = __( 'Magazine Issue', 'planet4-child-theme-switzerland' );
		}
		$updated[ $key ] = $label;
	}
	if ( ! isset( $updated['magazine_issue'] ) ) {
		$updated['magazine_issue'] = __( 'Magazine Issue', 'planet4-child-theme-switzerland' );
	}
	return $updated;
}

/**
 * Display the assigned issue in the article list.
 *
 * @param string $column  The column name.
 * @param int    $post_id The article ID.
 * @return void
 */
function gpch_magazinearticle_list_column_content( $column, $post_id ) {
	if ( 'magazine_issue' !== $column ) {
		return;
	}

	$issue_id = (int) get_post_meta( $post_id, 'magazine_issue', true );
	$issue    = $issue_id ? get_post( $issue_id ) : null;
	if ( ! $issue || 'gpch_magazine_issue' !== $issue->post_type || ! current_user_can( 'read_post', $issue_id ) ) {
		echo '&mdash;';
		return;
	}

	echo esc_html( get_the_title( $issue ) );
}

/**
 * Add an issue filter to the magazine article list.
 *
 * @param string $post_type The current post type.
 * @param string $which     The position of the filter controls.
 * @return void
 */
function gpch_magazinearticle_issue_filter( $post_type, $which ) {
	if ( 'gpch_magazinearticle' !== $post_type || 'top' !== $which ) {
		return;
	}

	$selected_issue = filter_input( INPUT_GET, 'gpch_magazine_issue_filter', FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
	$issues         = get_posts(
		array(
			'post_type'        => 'gpch_magazine_issue',
			'post_status'      => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page'   => -1,
			'orderby'          => 'title',
			'order'            => 'ASC',
			'suppress_filters' => false,
		)
	);

	echo '<label class="screen-reader-text" for="gpch-magazine-issue-filter">' . esc_html__( 'Magazine Issue', 'planet4-child-theme-switzerland' ) . '</label>';
	echo '<select name="gpch_magazine_issue_filter" id="gpch-magazine-issue-filter">';
	echo '<option value="">' . esc_html__( 'All Magazine Issues', 'planet4-child-theme-switzerland' ) . '</option>';
	foreach ( $issues as $issue ) {
		if ( ! current_user_can( 'read_post', $issue->ID ) ) {
			continue;
		}
		printf(
			'<option value="%1$s"%2$s>%3$s</option>',
			esc_attr( $issue->ID ),
			selected( $selected_issue, $issue->ID, false ),
			esc_html( get_the_title( $issue ) )
		);
	}
	echo '</select>';
}

/**
 * Filter the magazine article list by its assigned issue.
 *
 * @param WP_Query $query The current query.
 * @return void
 */
function gpch_magazinearticle_filter_by_issue( $query ) {
	global $pagenow;
	if ( ! is_admin() || 'edit.php' !== $pagenow || ! $query->is_main_query() || 'gpch_magazinearticle' !== $query->get( 'post_type' ) ) {
		return;
	}

	$issue_id = filter_input( INPUT_GET, 'gpch_magazine_issue_filter', FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
	if ( ! $issue_id ) {
		return;
	}
	$issue = get_post( $issue_id );
	if ( ! $issue || 'gpch_magazine_issue' !== $issue->post_type || ! current_user_can( 'read_post', $issue_id ) ) {
		$issue_id = -1;
	}

	$issue_query = array(
		'key'   => 'magazine_issue',
		'value' => $issue_id,
	);
	$meta_query  = $query->get( 'meta_query' );
	$query->set(
		'meta_query',
		! empty( $meta_query ) && is_array( $meta_query )
			? array(
				'relation' => 'AND',
				$meta_query,
				$issue_query,
			)
			: array( $issue_query )
	);
}

/**
 * Prevent publishing a Magazine Article without a title image (classic editor / quick edit / bulk edit).
 *
 * @param array $data    An array of slashed post data.
 * @param array $postarr An array of sanitized, but otherwise unmodified post data.
 *
 * @return array
 */
function gpch_magazinearticle_require_title_image( $data, $postarr ) {
	if ( $data['post_type'] !== 'gpch_magazinearticle' || $data['post_status'] !== 'publish' ) {
		return $data;
	}

	$post_id = $postarr['ID'] ?? 0;

	if ( ! $post_id || ! has_post_thumbnail( $post_id ) ) {
		$data['post_status'] = 'draft';
		add_filter( 'redirect_post_location', 'gpch_magazinearticle_missing_title_image_redirect' );
	}

	return $data;
}



/**
 * Add a query arg to the post edit redirect so an admin notice can be shown.
 *
 * @param string $location The destination URL.
 *
 * @return string
 */
function gpch_magazinearticle_missing_title_image_redirect( $location ) {
	remove_filter( 'redirect_post_location', 'gpch_magazinearticle_missing_title_image_redirect' );

	return add_query_arg( 'gpch_missing_title_image', '1', $location );
}


/**
 * Show an admin notice when a Magazine Article was kept as draft due to a missing title image.
 *
 * @return void
 */
function gpch_magazinearticle_missing_title_image_notice() {
	if ( isset( $_GET['gpch_missing_title_image'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<div class="notice notice-error is-dismissible"><p>' .
			esc_html__( 'This Magazine Article was saved as a draft because it has no title image. Please add one before publishing.', 'planet4-child-theme-switzerland' ) .
			'</p></div>';
	}
}



/**
 * Prevent publishing a Magazine Article without a title image via the block editor (REST API).
 *
 * @param stdClass        $prepared_post An object representing a single post prepared for inserting/updating the database.
 * @param WP_REST_Request $request       The request object.
 *
 * @return stdClass|WP_Error
 */
function gpch_magazinearticle_require_title_image_rest( $prepared_post, $request ) {
	if ( ( $prepared_post->post_status ?? '' ) !== 'publish' ) {
		return $prepared_post;
	}

	$featured_media = $request->get_param( 'featured_media' );

	if ( $featured_media === null && ! empty( $prepared_post->ID ) ) {
		$featured_media = get_post_thumbnail_id( $prepared_post->ID );
	}

	if ( empty( $featured_media ) ) {
		return new WP_Error(
			'gpch_magazinearticle_missing_title_image',
			__( 'A Magazine Article needs a title image before it can be published.', 'planet4-child-theme-switzerland' ),
			array( 'status' => 400 )
		);
	}

	return $prepared_post;
}



/**
 * Create custom fields for Magazine Articles using ACF: layout size and ordering weight
 * for the Issue overview (masonry) page.
 */
function gpch_magazinearticle_create_custom_fields() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		acf_add_local_field_group(
			array(
				'key'      => 'group_gpch_magazinearticle',
				'title'    => 'Issue Overview Layout',
				'fields'   => array(
					array(
						'key'           => 'field_gpch_magazinearticle_issue',
						'label'         => 'Magazine Issue',
						'name'          => 'magazine_issue',
						'type'          => 'post_object',
						'post_type'     => array( 'gpch_magazine_issue' ),
						'required'      => 0,
						'allow_null'    => 1,
						'multiple'      => 0,
						'return_format' => 'id',
						'ui'            => 1,
					),
					array(
						'key'           => 'field_gpch_magazinearticle_layout_size',
						'label'         => 'Layout Size',
						'name'          => 'magazine_layout_size',
						'type'          => 'select',
						'instructions'  => 'How large this article appears on the Issue overview page.',
						'required'      => 0,
						'choices'       => array(
							'1x1' => '1x1',
							'1x2' => '1x2 (tall)',
							'2x2' => '2x2 (large)',
						),
						'default_value' => '1x1',
						'return_format' => 'value',
					),
					array(
						'key'           => 'field_gpch_magazinearticle_article_position',
						'label'         => 'Article Position',
						'name'          => 'magazine_article_position',
						'type'          => 'range',
						'instructions'  => 'Lower values appear further up/first on the Issue overview page.',
						'required'      => 0,
						'default_value' => 0,
						'min'           => 0,
						'max'           => 100,
						'step'          => 1,
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'gpch_magazinearticle',
						),
					),
				),
				'position' => 'side',
				'active'   => true,
			)
		);
	}
}


/**
 * Include unpublished issues in the article's issue selector.
 *
 * @param array $args The post object query arguments.
 * @return array
 */
function gpch_magazinearticle_issue_selector_query( $args ) {
	$args['post_status'] = array( 'publish', 'draft', 'pending', 'future', 'private' );
	$args['perm']        = 'editable';
	return $args;
}
