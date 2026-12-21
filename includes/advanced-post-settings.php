<?php
if ( function_exists( 'acf_add_local_field_group' ) ) {
	acf_add_local_field_group(
		array(
			'key'                   => 'gpch_advanced_settings',
			'title'                 => 'GPCH Advanced Settings',
			'fields'                => array(
				array(
					'key'               => 'gpch_advanced_settings_noindex',
					'label'             => __( 'Hide page in search engines', 'planet4-child-theme-switzerland' ),
					'name'              => 'setting_noindex',
					'type'              => 'true_false',
					'instructions'      => __( 'Outputs a "noindex" meta tag on the page. Search enignes like google will exclude the page from its search results. Use for landing pages, thank you pages and similar that don\'t need to be found through search engines.', 'planet4-child-theme-switzerland' ),
					'required'          => 0,
					'conditional_logic' => 0,
					'wrapper'           => array(
						'width' => '',
						'class' => '',
						'id'    => '',
					),
					'message'           => '',
					'default_value'     => 0,
					'ui'                => 1,
					'ui_on_text'        => 'Yes',
					'ui_off_text'       => 'No',
				),
				array(
					'key'               => 'gpch_advanced_settings_block_popups',
					'label'             => __( 'Block Popups on this page', 'planet4-child-theme-switzerland' ),
					'name'              => 'setting_block_popups',
					'type'              => 'true_false',
					'instructions'      => __( 'Blocks popups from appearing on this post/page.', 'planet4-child-theme-switzerland' ),
					'required'          => 0,
					'conditional_logic' => 0,
					'wrapper'           => array(
						'width' => '',
						'class' => '',
						'id'    => '',
					),
					'message'           => '',
					'default_value'     => 0,
					'ui'                => 1,
					'ui_on_text'        => 'Yes',
					'ui_off_text'       => 'No',
				),
				array(
					'key'               => 'gpch_advanced_settings_hide_default_share_buttons',
					'label'             => __( 'Hide default share buttons', 'planet4-child-theme-switzerland' ),
					'name'              => 'hide_default_share_buttons',
					'aria-label'        => '',
					'type'              => 'true_false',
					'instructions'      => __( 'Removes the default share buttons from the page (for example on thank you pages, where custom buttons are used).', 'planet4-child-theme-switzerland' ),
					'required'          => 0,
					'conditional_logic' => 0,
					'wrapper'           => array(
						'width' => '',
						'class' => '',
						'id'    => '',
					),
					'default_value'     => 0,
					'ui'                => 1,
					'ui_on_text'        => 'Yes',
					'ui_off_text'       => 'No',
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'post',
						'operator' => '!=',
						'value'    => '-1',
					),
				),
				array(
					array(
						'param'    => 'page',
						'operator' => '!=',
						'value'    => '-1',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'side',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => '',
			'active'                => true,
			'description'           => '',
		)
	);
}

/**
 * Enqueue ACF styles on post editor screens.
 *
 * @param string $hook_suffix Current admin page.
 * @return void
 */
function gpch_acf_enqueue_editor_styles( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$style = '/admin/css/acf-editor.css';
	wp_enqueue_style(
		'gpch-acf-editor',
		get_stylesheet_directory_uri() . $style,
		array(),
		filemtime( get_stylesheet_directory() . $style )
	);
}
add_action( 'admin_enqueue_scripts', 'gpch_acf_enqueue_editor_styles' );

register_post_meta(
	'post',
	'gpch_hide_header_image',
	array(
		'type'          => 'boolean',
		'single'        => true,
		'show_in_rest'  => true,
		'default'       => false,
		'auth_callback' => function ( $allowed, $meta_key, $post_id ) {
			return current_user_can( 'edit_post', $post_id );
		},
	)
);


/**
 * Output a noindex tag in the page when the option is set
 *
 * @param array $robots Associative array of robots directives.
 * @return array $robots
 */
function gpch_noindex_tag_output( array $robots ) {
	$noindex_setting = get_field( 'setting_noindex' );

	if ( $noindex_setting ) {
		return wp_robots_no_robots( $robots );
	}

	return $robots;
}
add_action( 'wp_robots', 'gpch_noindex_tag_output' );

/**
 * Add a body class to hide default share buttons when enabled per post/page.
 *
 * @param array $classes Array of CSS classes for the body element.
 * @return array
 */
function gpch_add_hide_default_share_buttons_body_class( array $classes ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $classes;
	}

	$hide_default_share_buttons = get_field( 'hide_default_share_buttons' );

	if ( $hide_default_share_buttons ) {
		$classes[] = 'hide-default-share-buttons';
	}

	return $classes;
}
add_filter( 'body_class', 'gpch_add_hide_default_share_buttons_body_class' );
