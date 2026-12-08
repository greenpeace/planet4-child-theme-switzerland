<?php

/**
 * Register Custom Post Type for Event
 */
function gpch_custom_post_gpch_event() {
	$labels       = array(
		'name'                  => _x( 'Events', 'Post Type General Name', 'planet4-child-theme-switzerland' ),
		'singular_name'         => _x( 'Event', 'Post Type Singular Name', 'planet4-child-theme-switzerland' ),
		'menu_name'             => __( 'Events', 'planet4-child-theme-switzerland' ),
		'name_admin_bar'        => __( 'Event', 'planet4-child-theme-switzerland' ),
		'archives'              => __( 'Events Archives', 'planet4-child-theme-switzerland' ),
		'attributes'            => __( 'Event Attributes', 'planet4-child-theme-switzerland' ),
		'parent_item_colon'     => __( 'Parent Event:', 'planet4-child-theme-switzerland' ),
		'all_items'             => __( 'All Events', 'planet4-child-theme-switzerland' ),
		'add_new_item'          => __( 'Add New Event', 'planet4-child-theme-switzerland' ),
		'add_new'               => __( 'New Event', 'planet4-child-theme-switzerland' ),
		'new_item'              => __( 'New Event', 'planet4-child-theme-switzerland' ),
		'edit_item'             => __( 'Edit Event', 'planet4-child-theme-switzerland' ),
		'update_item'           => __( 'Update Event', 'planet4-child-theme-switzerland' ),
		'view_item'             => __( 'View Event', 'planet4-child-theme-switzerland' ),
		'view_items'            => __( 'View Events', 'planet4-child-theme-switzerland' ),
		'search_items'          => __( 'Search Event', 'planet4-child-theme-switzerland' ),
		'not_found'             => __( 'Not found', 'planet4-child-theme-switzerland' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'planet4-child-theme-switzerland' ),
		'featured_image'        => __( 'Featured Image', 'planet4-child-theme-switzerland' ),
		'set_featured_image'    => __( 'Set featured image', 'planet4-child-theme-switzerland' ),
		'remove_featured_image' => __( 'Remove featured image', 'planet4-child-theme-switzerland' ),
		'use_featured_image'    => __( 'Use as featured image', 'planet4-child-theme-switzerland' ),
		'insert_into_item'      => __( 'Insert into Events', 'planet4-child-theme-switzerland' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'planet4-child-theme-switzerland' ),
		'items_list'            => __( 'Events list', 'planet4-child-theme-switzerland' ),
		'items_list_navigation' => __( 'Events list navigation', 'planet4-child-theme-switzerland' ),
		'filter_items_list'     => __( 'Filter Events list', 'planet4-child-theme-switzerland' ),
	);
	$rewrite      = array(
		'slug'       => 'event',
		'with_front' => true,
		'pages'      => false,
		'feeds'      => true,
	);
	$capabilities = array(
		'edit_post'          => 'edit_gpch_event',
		'read_post'          => 'read_gpch_event',
		'delete_post'        => 'delete_gpch_events',
		'edit_posts'         => 'edit_gpch_events',
		'edit_others_posts'  => 'edit_others_gpch_events',
		'publish_posts'      => 'publish_gpch_events',
		'read_private_posts' => 'read_private_gpch_events',
	);
	$args         = array(
		'label'               => __( 'Event', 'planet4-child-theme-switzerland' ),
		'description'         => __( 'Events', 'planet4-child-theme-switzerland' ),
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
		'hierarchical'        => false,
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'menu_position'       => 12,
		'menu_icon'           => 'dashicons-calendar',
		'show_in_admin_bar'   => true,
		'show_in_nav_menus'   => false,
		'can_export'          => true,
		'has_archive'         => true,
		'exclude_from_search' => false,
		'publicly_queryable'  => true,
		'rewrite'             => $rewrite,
		'capabilities'        => $capabilities,
		'show_in_rest'        => true, // needed  for Gutenberg editor
		'taxonomies'          => array( 'post_tag' ),
	);

	register_post_type( 'gpch_event', $args );
}

add_action( 'init', 'gpch_custom_post_gpch_event', 0 );


/**
 * Add a custom template for GPCH Events
 *
 * @param string $template_path The path to the template of a post of type gpch_event.
 *
 * @return mixed|string
 */
function gpch_include_gpchevents_template( $template_path ) {
	if ( get_post_type() === 'gpch_event' ) {
		if ( is_single() ) {
			$template_path = get_stylesheet_directory() . '/includes/post-templates/gpch-event-single.php';
		}
	}

	return $template_path;
}

add_filter( 'template_include', 'gpch_include_gpchevents_template', 1 );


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

add_action( 'init', 'gpch_custom_post_gpch_magazinearticle', 0 );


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

add_filter( 'template_include', 'gpch_include_gpchmagazinearticle_template', 1 );

/**
 * Registers the Magazine Issue post type.
 *
 * @return void
 */
function gpch_register_post_type_magazine_issue() {
	$labels = [
		'name'                  => _x( 'Magazine Issues', 'Post Type General Name', 'planet4-child-theme-switzerland' ),
		'singular_name'         => _x( 'Magazine Issue', 'Post Type Singular Name', 'planet4-child-theme-switzerland' ),
		'search_items'          => __( 'Search Magazine Issues', 'planet4-child-theme-switzerland' ),
		'all_items'             => __( 'All Magazine Issues', 'planet4-child-theme-switzerland' ),
		'edit_item'             => __( 'Edit Magazine Issue', 'planet4-child-theme-switzerland' ),
		'update_item'           => __( 'Update Magazine Issue', 'planet4-child-theme-switzerland' ),
		'add_new_item'          => __( 'Add New Magazine Issue', 'planet4-child-theme-switzerland' ),
		'new_item'              => __( 'New Magazine Issue', 'planet4-child-theme-switzerland' ),
		'menu_name'             => __( 'Magazine Issues', 'planet4-child-theme-switzerland' ),
		'featured_image'        => __( 'Title Image', 'planet4-child-theme-switzerland' ),
		'set_featured_image'    => __( 'Set title image', 'planet4-child-theme-switzerland' ),
		'remove_featured_image' => __( 'Remove title image', 'planet4-child-theme-switzerland' ),
		'use_featured_image'    => __( 'Use as title image', 'planet4-child-theme-switzerland' ),
	];
	$args   = [
		'labels'       => $labels,
		'public'       => true,
		'show_in_menu' => 'edit.php?post_type=gpch_magazinearticle',
		'supports'     => [ 'title', 'editor', 'thumbnail', 'revisions', 'custom-fields' ],
		'rewrite'      => [ 'slug' => 'magazine-issue' ],
		'show_in_rest' => true,
	];
	register_post_type( 'gpch_magazine_issue', $args );
}

add_action( 'init', 'gpch_register_post_type_magazine_issue' );

/**
 * Get unpublished articles that should be released with an issue.
 *
 * @param int $issue_id The magazine issue ID.
 * @return int[]
 */
function gpch_magazine_issue_unpublished_article_ids( $issue_id ) {
	return get_posts(
		array(
			'post_type'        => 'gpch_magazinearticle',
			'post_status'      => array( 'draft', 'pending', 'future' ),
			'posts_per_page'   => -1,
			'fields'           => 'ids',
			'meta_key'         => 'magazine_issue',
			'meta_value'       => $issue_id,
			'suppress_filters' => true,
		)
	);
}

/**
 * Check whether the articles in an issue can be published by a user.
 *
 * @param int        $issue_id   The magazine issue ID.
 * @param int        $user_id    The user initiating publication.
 * @param int[]|null $article_ids The articles to validate, or null to query them.
 * @return true|WP_Error
 */
function gpch_magazine_issue_validate_release( $issue_id, $user_id, $article_ids = null ) {
	if ( null === $article_ids ) {
		$article_ids = gpch_magazine_issue_unpublished_article_ids( $issue_id );
	}
	$post_type = get_post_type_object( 'gpch_magazinearticle' );

	foreach ( $article_ids as $article_id ) {
		if ( ! $user_id || ! $post_type || ! user_can( $user_id, $post_type->cap->publish_posts ) || ! user_can( $user_id, 'edit_post', $article_id ) ) {
			return new WP_Error(
				'gpch_issue_article_permission',
				__( 'The issue cannot be published because you do not have permission to publish every article.', 'planet4-child-theme-switzerland' ),
				array( 'status' => 403 )
			);
		}
		if ( ! has_post_thumbnail( $article_id ) ) {
			return new WP_Error(
				'gpch_issue_article_image',
				__( 'The issue cannot be published because an article is missing its title image.', 'planet4-child-theme-switzerland' ),
				array( 'status' => 400 )
			);
		}
	}

	return true;
}

/**
 * Validate a magazine issue before publishing or scheduling it through the REST API.
 *
 * @param stdClass        $prepared_post The prepared issue.
 * @param WP_REST_Request $request       The request.
 * @return stdClass|WP_Error
 */
function gpch_magazine_issue_validate_release_rest( $prepared_post, $request ) {
	$status   = $prepared_post->post_status ?? '';
	$issue_id = $prepared_post->ID ?? 0;

	if ( ! $issue_id || ! in_array( $status, array( 'publish', 'future' ), true ) || ( 'publish' === $status && 'publish' === get_post_status( $issue_id ) ) ) {
		return $prepared_post;
	}

	$result = gpch_magazine_issue_validate_release( $issue_id, get_current_user_id() );
	return is_wp_error( $result ) ? $result : $prepared_post;
}

add_filter( 'rest_pre_insert_gpch_magazine_issue', 'gpch_magazine_issue_validate_release_rest', 10, 2 );

/**
 * Keep an issue as a draft if its articles cannot be published.
 *
 * @param array $data    The post data.
 * @param array $postarr The original post data.
 * @return array
 */
function gpch_magazine_issue_validate_release_data( $data, $postarr ) {
	$issue_id = $postarr['ID'] ?? 0;
	if ( 'gpch_magazine_issue' !== $data['post_type'] || ! $issue_id || ! in_array( $data['post_status'], array( 'publish', 'future' ), true ) || ( 'publish' === $data['post_status'] && 'publish' === get_post_status( $issue_id ) ) ) {
		return $data;
	}

	$result = gpch_magazine_issue_validate_release( $issue_id, get_current_user_id() );
	if ( is_wp_error( $result ) ) {
		$data['post_status'] = 'draft';
		update_post_meta( $issue_id, '_gpch_issue_release_error', $result->get_error_message() );
	} else {
		delete_post_meta( $issue_id, '_gpch_issue_release_error' );
	}

	return $data;
}

add_filter( 'wp_insert_post_data', 'gpch_magazine_issue_validate_release_data', 10, 2 );

/**
 * Record the user responsible for a scheduled issue release.
 *
 * @param int     $issue_id The magazine issue ID.
 * @param WP_Post $post     The issue post.
 * @return void
 */
function gpch_magazine_issue_record_release_user( $issue_id, $post ) {
	if ( 'future' === $post->post_status && get_current_user_id() ) {
		update_post_meta( $issue_id, '_gpch_issue_release_user', get_current_user_id() );
	}
}

add_action( 'save_post_gpch_magazine_issue', 'gpch_magazine_issue_record_release_user', 10, 2 );

/**
 * Revalidate a scheduled issue before WordPress publishes it.
 *
 * @param int $issue_id The scheduled post ID.
 * @return void
 */
function gpch_magazine_issue_validate_scheduled_release( $issue_id ) {
	$issue = get_post( $issue_id );
	if ( ! $issue || 'gpch_magazine_issue' !== $issue->post_type || 'future' !== $issue->post_status || strtotime( $issue->post_date_gmt . ' GMT' ) > time() ) {
		return;
	}

	$result = gpch_magazine_issue_validate_release( $issue_id, (int) get_post_meta( $issue_id, '_gpch_issue_release_user', true ) );
	if ( is_wp_error( $result ) ) {
		wp_update_post(
			array(
				'ID'          => $issue_id,
				'post_status' => 'draft',
			)
		);
		update_post_meta( $issue_id, '_gpch_issue_release_error', $result->get_error_message() );
	}
}

add_action( 'publish_future_post', 'gpch_magazine_issue_validate_scheduled_release', 1 );

/**
 * Publish eligible articles when their issue is published.
 *
 * @param string  $new_status The new issue status.
 * @param string  $old_status The previous issue status.
 * @param WP_Post $post       The issue post.
 * @return void
 */
function gpch_magazine_issue_publish_articles( $new_status, $old_status, $post ) {
	if ( 'gpch_magazine_issue' !== $post->post_type || 'publish' !== $new_status || 'publish' === $old_status ) {
		return;
	}

	$user_id = get_current_user_id();
	if ( ! $user_id ) {
		$user_id = (int) get_post_meta( $post->ID, '_gpch_issue_release_user', true );
	}
	$article_ids = gpch_magazine_issue_unpublished_article_ids( $post->ID );
	$result      = gpch_magazine_issue_validate_release( $post->ID, $user_id, $article_ids );
	if ( is_wp_error( $result ) ) {
		wp_update_post(
			array(
				'ID'          => $post->ID,
				'post_status' => 'draft',
			)
		);
		update_post_meta( $post->ID, '_gpch_issue_release_error', $result->get_error_message() );
		return;
	}

	$published     = array();
	$timestamp     = current_time( 'mysql' );
	$timestamp_gmt = current_time( 'mysql', true );
	foreach ( $article_ids as $article_id ) {
		$article = get_post( $article_id );
		$result  = gpch_magazine_issue_validate_release( $post->ID, $user_id, array( $article_id ) );
		if ( $article && in_array( $article->post_status, array( 'draft', 'pending', 'future' ), true ) && (int) get_post_meta( $article_id, 'magazine_issue', true ) === $post->ID && ! is_wp_error( $result ) ) {
			$previous = array(
				'ID'            => $article->ID,
				'post_status'   => $article->post_status,
				'post_date'     => $article->post_date,
				'post_date_gmt' => $article->post_date_gmt,
			);
			$result   = wp_update_post(
				array(
					'ID'            => $article_id,
					'post_status'   => 'publish',
					'post_date'     => $timestamp,
					'post_date_gmt' => $timestamp_gmt,
				),
				true
			);
		} else {
			$result = new WP_Error( 'gpch_issue_article_changed' );
		}
		if ( is_wp_error( $result ) || 'publish' !== get_post_status( $article_id ) ) {
			foreach ( $published as $previous ) {
				wp_update_post( $previous );
			}
			wp_update_post(
				array(
					'ID'          => $post->ID,
					'post_status' => 'draft',
				)
			);
			update_post_meta( $post->ID, '_gpch_issue_release_error', __( 'The issue could not be published because an article failed to publish. Check the articles before retrying.', 'planet4-child-theme-switzerland' ) );
			return;
		}
		$published[] = $previous;
	}

	delete_post_meta( $post->ID, '_gpch_issue_release_error' );
}

add_action( 'transition_post_status', 'gpch_magazine_issue_publish_articles', 1, 3 );

/**
 * Display an issue release error on its edit screen.
 *
 * @return void
 */
function gpch_magazine_issue_release_error_notice() {
	global $post;
	if ( ! $post || 'gpch_magazine_issue' !== $post->post_type || ! current_user_can( 'edit_post', $post->ID ) ) {
		return;
	}
	$message = get_post_meta( $post->ID, '_gpch_issue_release_error', true );
	if ( $message ) {
		printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html( $message ) );
	}
}

add_action( 'admin_notices', 'gpch_magazine_issue_release_error_notice' );

/**
 * Warn editors that publishing an issue publishes its articles.
 *
 * @param WP_Post $post The current post.
 * @return void
 */
function gpch_magazine_issue_publish_warning( $post ) {
	if ( 'gpch_magazine_issue' !== $post->post_type || 'publish' === $post->post_status ) {
		return;
	}

	printf(
		'<div class="misc-pub-section">%s</div>',
		esc_html__( 'When this issue is published, its draft, pending and scheduled articles will also be published. Private articles will remain private.', 'planet4-child-theme-switzerland' )
	);
}

add_action( 'post_submitbox_misc_actions', 'gpch_magazine_issue_publish_warning' );

/**
 * Warn editors on the issue list before quick or bulk publishing.
 *
 * @return void
 */
function gpch_magazine_issue_publish_list_warning() {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-gpch_magazine_issue' !== $screen->id ) {
		return;
	}

	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__( 'When this issue is published, its draft, pending and scheduled articles will also be published. Private articles will remain private.', 'planet4-child-theme-switzerland' )
	);
}

add_action( 'admin_notices', 'gpch_magazine_issue_publish_list_warning' );


/**
 * Create custom fields for Magazine Issues using ACF.
 */
function gpch_magazine_issue_create_custom_fields() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		acf_add_local_field_group(
			array(
				'key'      => 'group_gpch_magazine_issue',
				'title'    => 'Issue Details',
				'fields'   => array(
					array(
						'key'          => 'field_gpch_magazine_issue_title',
						'label'        => 'Title',
						'name'         => 'issue_title',
						'type'         => 'text',
						'instructions' => '',
						'required'     => 0,
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'gpch_magazine_issue',
						),
					),
				),
				'position' => 'side',
				'active'   => true,
			)
		);
	}
}

add_action( 'init', 'gpch_magazine_issue_create_custom_fields' );

/**
 * Get the issue's featured image for magazine templates.
 *
 * @param int $issue_id The magazine issue ID.
 * @return array|null
 */
function gpch_magazine_issue_title_image( $issue_id ) {
	$image_id = get_post_thumbnail_id( $issue_id );
	$url      = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : false;

	if ( ! $url ) {
		return null;
	}

	return array(
		'url' => $url,
		'alt' => get_post_meta( $image_id, '_wp_attachment_image_alt', true ),
	);
}


/**
 * Add a custom template for the Issue overview page.
 *
 * @param string $template_path The path to the archive template.
 *
 * @return mixed|string
 */
function gpch_include_gpchmagazineissue_archive_template( $template_path ) {
	if ( is_singular( 'gpch_magazine_issue' ) ) {
		$template_path = get_stylesheet_directory() . '/includes/post-templates/gpch-magazine-issue-archive.php';
	}

	return $template_path;
}

add_filter( 'template_include', 'gpch_include_gpchmagazineissue_archive_template', 1 );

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
	$classmap['gpch_event']           = \P4\MasterTheme\Post::class;

	return $classmap;
}

add_filter( 'timber/post/classmap', 'gpch_timber_post_classmap' );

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

add_filter( 'wp_insert_post_data', 'gpch_magazinearticle_require_title_image', 10, 2 );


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

add_action( 'admin_notices', 'gpch_magazinearticle_missing_title_image_notice' );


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

add_filter( 'rest_pre_insert_gpch_magazinearticle', 'gpch_magazinearticle_require_title_image_rest', 10, 2 );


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

add_action( 'init', 'gpch_magazinearticle_create_custom_fields' );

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

add_filter( 'acf/fields/post_object/query/name=magazine_issue', 'gpch_magazinearticle_issue_selector_query' );


/**
 * Redirect to Event URL if available
 *
 * @return void
 */
function gpch_events_redirect() {
	if ( get_post_type() === 'gpch_event' ) {
		if ( is_single() ) {
			$url = get_field( 'redirect_url' );

			if ( ! empty( $url ) && filter_var( $url, FILTER_VALIDATE_URL ) !== false ) {
				/* phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect */
				wp_redirect( $url, 301, 'GPCHEvent' );
				exit;
			}
		}
	}
}

add_filter( 'template_redirect', 'gpch_events_redirect', 1 );


/**
 * Create custom field for GPCH Events using ACF
 */
function gpch_event_create_custom_fields() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		acf_add_local_field_group(
			array(
				'key'                   => 'group_p4_gpch_events',
				'title'                 => 'Events',
				'fields'                => array(
					array(
						'key'               => 'field_p4_gpch_events_date',
						'label'             => 'Event Date',
						'name'              => 'event_date',
						'type'              => 'date_picker',
						'instructions'      => '',
						'required'          => 0,
						'conditional_logic' => 0,
						'wrapper'           => array(
							'width' => '',
							'class' => '',
							'id'    => '',
						),
						'display_format'    => 'd. m. Y',
						'return_format'     => 'Y-m-d',
						'first_day'         => 1,
					),
					array(
						'key'               => 'field_p4_gpch_events_end_date',
						'label'             => 'Event End Date',
						'name'              => 'event_end_date',
						'type'              => 'date_picker',
						'instructions'      => 'Optional. Leave empty for one-day events.',
						'required'          => 0,
						'conditional_logic' => 0,
						'wrapper'           => array(
							'width' => '',
							'class' => '',
							'id'    => '',
						),
						'display_format'    => 'd. m. Y',
						'return_format'     => 'Y-m-d',
						'first_day'         => 1,
					),
					array(
						'key'               => 'field_p4_gpch_events_start_time',
						'label'             => 'Event Start Time',
						'name'              => 'start_time',
						'type'              => 'time_picker',
						'instructions'      => '',
						'required'          => 0,
						'conditional_logic' => 0,
						'wrapper'           => array(
							'width' => '',
							'class' => 'hidden visually-hidden', // This is an old field that we keep for backwards compatibility.
							'id'    => '',
						),
						'display_format'    => 'H:i',
						'return_format'     => 'H:i',
					),
					array(
						'key'               => 'field_p4_gpch_events_start_time_freeform',
						'label'             => 'Event Start Time',
						'name'              => 'start_time_freeform',
						'type'              => 'text',
						'required'          => 0,
						'conditional_logic' => 0,
						'wrapper'           => array(
							'width' => '',
							'class' => '',
							'id'    => '',
						),
					),
					array(
						'key'               => 'field_p4_gpch_events_place',
						'label'             => 'Place',
						'name'              => 'place',
						'type'              => 'text',
						'instructions'      => '',
						'required'          => 0,
						'conditional_logic' => 0,
						'wrapper'           => array(
							'width' => '',
							'class' => '',
							'id'    => '',
						),
						'default_value'     => '',
						'placeholder'       => '',
						'prepend'           => '',
						'append'            => '',
						'maxlength'         => '',
					),
					array(
						'key'               => 'field_p4_gpch_events_redirect',
						'label'             => 'Redirect URL',
						'name'              => 'redirect_url',
						'type'              => 'url',
						'instructions'      => 'Add a URL to redirect instead of showing the details page of the event.',
						'required'          => 0,
						'conditional_logic' => 0,
						'wrapper'           => array(
							'width' => '',
							'class' => '',
							'id'    => '',
						),
						'default_value'     => '',
						'placeholder'       => '',
					),
				),
				'location'              => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'gpch_event',
						),
					),
				),
				'menu_order'            => 0,
				'position'              => 'acf_after_title',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'hide_on_screen'        => '',
				'active'                => true,
				'description'           => '',
			)
		);
	}
}

add_action( 'init', 'gpch_event_create_custom_fields' );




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

add_action( 'cmb2_admin_init', 'gpch_create_custom_post_type_metabox' );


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

// Priority 1: after the master theme enqueues its own styles (priority 0), but before this child
// theme's stylesheet (priority 99), so the child theme's CSS variables still take precedence.
add_action( 'wp_enqueue_scripts', 'gpch_enqueue_post_type_styles', 1 );
