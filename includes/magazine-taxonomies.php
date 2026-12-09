<?php

/**
 * Registers the "Section" ("Rubrik") taxonomy for Magazine Articles.
 *
 * Only one Section should be assigned per article (editorial convention, not technically enforced).
 *
 * @return void
 */
function gpch_register_taxonomy_magazine_section() {
	$labels = [
		'name'              => _x( 'Magazine Sections', 'taxonomy general name', 'planet4-child-theme-switzerland' ),
		'singular_name'     => _x( 'Magazine Section', 'taxonomy singular name', 'planet4-child-theme-switzerland' ),
		'search_items'      => __( 'Search Magazine Sections', 'planet4-child-theme-switzerland' ),
		'all_items'         => __( 'All Magazine Sections', 'planet4-child-theme-switzerland' ),
		'parent_item'       => __( 'Parent Magazine Section', 'planet4-child-theme-switzerland' ),
		'parent_item_colon' => __( 'Parent Magazine Section:', 'planet4-child-theme-switzerland' ),
		'edit_item'         => __( 'Edit Magazine Section', 'planet4-child-theme-switzerland' ),
		'update_item'       => __( 'Update Magazine Section', 'planet4-child-theme-switzerland' ),
		'add_new_item'      => __( 'Add New Magazine Section', 'planet4-child-theme-switzerland' ),
		'new_item_name'     => __( 'New Magazine Section Name', 'planet4-child-theme-switzerland' ),
		'menu_name'         => __( 'Magazine Sections (Rubriken)', 'planet4-child-theme-switzerland' ),
	];
	$args   = [
		'hierarchical'      => false,
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'rewrite'           => [ 'slug' => 'rubrik' ],
		'show_in_rest'      => true,
	];
	register_taxonomy( 'gpch_magazine_section', [ 'gpch_magazinearticle' ], $args );
}

add_action( 'init', 'gpch_register_taxonomy_magazine_section' );
