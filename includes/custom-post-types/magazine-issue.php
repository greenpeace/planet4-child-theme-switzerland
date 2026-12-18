<?php

/**
 * Registers the Magazine Issue post type.
 *
 * @return void
 */
function gpch_register_post_type_magazine_issue() {
	$labels = [
		'name'          => _x( 'Magazine Issues', 'Post Type General Name', 'planet4-child-theme-switzerland' ),
		'singular_name' => _x( 'Magazine Issue', 'Post Type Singular Name', 'planet4-child-theme-switzerland' ),
		'search_items'  => __( 'Search Magazine Issues', 'planet4-child-theme-switzerland' ),
		'all_items'     => __( 'All Magazine Issues', 'planet4-child-theme-switzerland' ),
		'edit_item'     => __( 'Edit Magazine Issue', 'planet4-child-theme-switzerland' ),
		'update_item'   => __( 'Update Magazine Issue', 'planet4-child-theme-switzerland' ),
		'add_new_item'  => __( 'Add New Magazine Issue', 'planet4-child-theme-switzerland' ),
		'new_item'      => __( 'New Magazine Issue', 'planet4-child-theme-switzerland' ),
		'menu_name'     => __( 'Magazine Issues', 'planet4-child-theme-switzerland' ),
	];
	$args   = [
		'labels'       => $labels,
		'public'       => true,
		'show_in_menu' => 'edit.php?post_type=gpch_magazinearticle',
		'supports'     => [ 'title', 'excerpt', 'editor', 'thumbnail', 'revisions', 'custom-fields' ],
		'rewrite'      => [ 'slug' => 'magazin-ausgabe' ],
		'show_in_rest' => true,
		'template'     => array(
			array( 'planet4-child-theme-switzerland/magazine-layout' ),
		),
	];
	register_post_type( 'gpch_magazine_issue', $args );
}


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
						'label'        => 'Magazine Number',
						'name'         => 'issue_number',
						'type'         => 'text',
						'instructions' => '',
						'required'     => 0,
					),
					array(
						'key'           => 'field_gpch_magazine_issue_title_image',
						'label'         => 'Title Image',
						'name'          => 'issue_title_image',
						'type'          => 'image',
						'required'      => 0,
						'return_format' => 'id',
						'library'       => 'all',
					),
					array(
						'key'           => 'field_gpch_magazine_issue_pdf',
						'label'         => 'PDF',
						'name'          => 'issue_pdf',
						'type'          => 'file',
						'instructions'  => 'Upload the PDF version of this issue.',
						'required'      => 0,
						'return_format' => 'array',
						'library'       => 'all',
						'mime_types'    => 'pdf',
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


/**
 * Get the issue's title image for magazine templates.
 *
 * @param int $issue_id The magazine issue ID.
 * @return array|null
 */
function gpch_magazine_issue_title_image( $issue_id ) {
	$image_id = function_exists( 'get_field' ) ? get_field( 'issue_title_image', $issue_id ) : false;
	if ( ! $image_id ) {
		$image_id = get_post_thumbnail_id( $issue_id );
	}
	$url = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : false;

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
