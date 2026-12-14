<?php

require_once __DIR__ . '/custom-post-types/event.php';
require_once __DIR__ . '/custom-post-types/magazine-article.php';
require_once __DIR__ . '/custom-post-types/magazine-issue.php';
require_once __DIR__ . '/custom-post-types/magazine-issue-ctas.php';
require_once __DIR__ . '/custom-post-types/call-to-action.php';
require_once __DIR__ . '/custom-post-types/common.php';

// Calls to Action
add_action( 'init', 'gpch_register_post_type_call_to_action', 0 );
add_action( 'init', 'gpch_call_to_action_create_custom_fields' );

// GPCH Event
add_action( 'init', 'gpch_custom_post_gpch_event', 0 );
add_filter( 'template_include', 'gpch_include_gpchevents_template', 1 );
add_filter( 'template_redirect', 'gpch_events_redirect', 1 );
add_action( 'init', 'gpch_event_create_custom_fields' );

// GPCH Magazine Article
add_action( 'init', 'gpch_custom_post_gpch_magazinearticle', 0 );
add_filter( 'template_include', 'gpch_include_gpchmagazinearticle_template', 1 );
add_filter( 'wp_insert_post_data', 'gpch_magazinearticle_require_title_image', 10, 2 );
add_action( 'admin_notices', 'gpch_magazinearticle_missing_title_image_notice' );
add_filter( 'rest_pre_insert_gpch_magazinearticle', 'gpch_magazinearticle_require_title_image_rest', 10, 2 );
add_action( 'init', 'gpch_magazinearticle_create_custom_fields' );
add_filter( 'acf/fields/post_object/query/name=magazine_issue', 'gpch_magazinearticle_issue_selector_query' );
add_filter( 'manage_gpch_magazinearticle_posts_columns', 'gpch_magazinearticle_list_columns' );
add_action( 'manage_gpch_magazinearticle_posts_custom_column', 'gpch_magazinearticle_list_column_content', 10, 2 );
add_action( 'restrict_manage_posts', 'gpch_magazinearticle_issue_filter', 10, 2 );
add_action( 'pre_get_posts', 'gpch_magazinearticle_filter_by_issue' );


// GPCH Magazine Issue
add_action( 'init', 'gpch_register_post_type_magazine_issue' );
add_action( 'add_meta_boxes_gpch_magazine_issue', 'gpch_magazine_issue_add_cta_metabox' );
add_filter( 'get_user_option_meta-box-order_gpch_magazine_issue', 'gpch_magazine_issue_cta_metabox_order' );
add_action( 'admin_enqueue_scripts', 'gpch_magazine_issue_enqueue_cta_editor' );
add_action( 'save_post_gpch_magazine_issue', 'gpch_magazine_issue_save_cta_placements' );
add_filter( 'rest_pre_insert_gpch_magazine_issue', 'gpch_magazine_issue_validate_release_rest', 10, 2 );
add_filter( 'wp_insert_post_data', 'gpch_magazine_issue_validate_release_data', 10, 2 );
add_action( 'save_post_gpch_magazine_issue', 'gpch_magazine_issue_record_release_user', 10, 2 );
add_action( 'publish_future_post', 'gpch_magazine_issue_validate_scheduled_release', 1 );
add_action( 'transition_post_status', 'gpch_magazine_issue_publish_articles', 1, 3 );
add_action( 'admin_notices', 'gpch_magazine_issue_release_error_notice' );
add_action( 'post_submitbox_misc_actions', 'gpch_magazine_issue_publish_warning' );
add_action( 'admin_notices', 'gpch_magazine_issue_publish_list_warning' );
add_action( 'init', 'gpch_magazine_issue_create_custom_fields' );
add_filter( 'template_include', 'gpch_include_gpchmagazineissue_archive_template', 1 );

// Common Custom Post Type Hooks
add_filter( 'timber/post/classmap', 'gpch_timber_post_classmap' );
add_action( 'cmb2_admin_init', 'gpch_create_custom_post_type_metabox' );

// Priority 1: after the master theme enqueues its own styles (priority 0), but before this child
// theme's stylesheet (priority 99), so the child theme's CSS variables still take precedence.
add_action( 'wp_enqueue_scripts', 'gpch_enqueue_post_type_styles', 1 );
