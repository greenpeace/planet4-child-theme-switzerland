<?php

/**
 * Register reusable Calls to Action.
 *
 * @return void
 */
function gpch_register_post_type_call_to_action() {
	register_post_type(
		'gpch_cta',
		array(
			'labels'              => array(
				'name'          => _x( 'Calls to Action', 'Post Type General Name', 'planet4-child-theme-switzerland' ),
				'singular_name' => _x( 'Call to Action', 'Post Type Singular Name', 'planet4-child-theme-switzerland' ),
				'menu_name'     => __( 'Calls to Action', 'planet4-child-theme-switzerland' ),
				'all_items'     => __( 'All Calls to Action', 'planet4-child-theme-switzerland' ),
				'add_new_item'  => __( 'Add New Call to Action', 'planet4-child-theme-switzerland' ),
				'edit_item'     => __( 'Edit Call to Action', 'planet4-child-theme-switzerland' ),
				'new_item'      => __( 'New Call to Action', 'planet4-child-theme-switzerland' ),
				'search_items'  => __( 'Search Calls to Action', 'planet4-child-theme-switzerland' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-megaphone',
			'has_archive'         => false,
			'rewrite'             => false,
			'supports'            => array( 'title', 'excerpt', 'thumbnail', 'revisions' ),
		)
	);
}


/**
 * Register the destination and action text fields.
 *
 * @return void
 */
function gpch_call_to_action_create_custom_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_gpch_cta',
			'title'    => __( 'Call to Action Details', 'planet4-child-theme-switzerland' ),
			'fields'   => array(
				array(
					'key'           => 'field_gpch_cta_link',
					'label'         => __( 'Destination', 'planet4-child-theme-switzerland' ),
					'name'          => 'cta_link',
					'type'          => 'link',
					'required'      => 1,
					'return_format' => 'array',
				),
				array(
					'key'       => 'field_gpch_cta_action_text',
					'label'     => __( 'Action Text', 'planet4-child-theme-switzerland' ),
					'name'      => 'cta_action_text',
					'type'      => 'text',
					'required'  => 1,
					'maxlength' => 80,
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'gpch_cta',
					),
				),
			),
			'active'   => true,
		)
	);
}
