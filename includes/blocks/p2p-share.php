<?php
/**
 * P2P Share block integration.
 */

require_once __DIR__ . '/p2p-share/SmsClient.php';
require_once __DIR__ . '/p2p-share/ShareLinks.php';
require_once __DIR__ . '/p2p-share/RestController.php';
require_once __DIR__ . '/p2p-share/P2PShareBlock.php';

/**
 * Get the theme's P2P Share implementation.
 *
 * @return \Greenpeace\Planet4ChildSwitzerland\P2PShare\P2PShareBlock
 */
function gpch_p2p_share() {
	static $block;
	if ( ! $block ) {
		$block = new \Greenpeace\Planet4ChildSwitzerland\P2PShare\P2PShareBlock();
	}
	return $block;
}

gpch_p2p_share();

/**
 * Keep the block category available without the blocks plugin.
 *
 * @param array $categories Registered block categories.
 * @return array
 */
function gpch_p2p_block_category( $categories ) {
	foreach ( $categories as $category ) {
		if ( 'gpch' === $category['slug'] ) {
			return $categories;
		}
	}
	$categories[] = [
		'slug'  => 'gpch',
		'title' => 'GPCH',
	];
	return $categories;
}
add_filter( 'block_categories_all', 'gpch_p2p_block_category', 20 );

/**
 * Load the original translations when the blocks plugin is not installed.
 */
function gpch_p2p_load_translations() {
	if ( ! is_textdomain_loaded( 'planet4-gpch-plugin-blocks' ) ) {
		$locale = determine_locale();
		$file   = get_stylesheet_directory() . '/languages/p2p-share/planet4-gpch-plugin-blocks-' . $locale . '.mo';
		if ( is_readable( $file ) ) {
			load_textdomain( 'planet4-gpch-plugin-blocks', $file, $locale );
		}
	}
}
add_action( 'init', 'gpch_p2p_load_translations', 0 );

/**
 * Keep old content functional when the old plugin block is no longer registered.
 */
function gpch_p2p_register_legacy_block() {
	$registry = WP_Block_Type_Registry::get_instance();
	$new      = $registry->get_registered( 'planet4-child-theme-switzerland/p2p-share' );
	if ( ! $new || $registry->is_registered( 'planet4-gpch-plugin-blocks/p2p-share' ) ) {
		return;
	}

	register_block_type(
		'planet4-gpch-plugin-blocks/p2p-share',
		[
			'api_version'           => 2,
			'title'                 => $new->title,
			'category'              => $new->category,
			'icon'                  => $new->icon,
			'attributes'            => $new->attributes,
			'editor_script_handles' => $new->editor_script_handles,
			'style_handles'         => $new->style_handles,
			'view_script_handles'   => $new->view_script_handles,
			'render_callback'       => [ gpch_p2p_share(), 'dynamic_render_callback' ],
			'supports'              => [ 'inserter' => false ],
		]
	);
}
add_action( 'init', 'gpch_p2p_register_legacy_block', 20 );

/**
 * Configure the theme-owned editor and frontend scripts.
 */
function gpch_p2p_configure_scripts() {
	$registry = WP_Block_Type_Registry::get_instance();
	$legacy   = $registry->get_registered( 'planet4-gpch-plugin-blocks/p2p-share' );
	$ours     = $registry->get_registered( 'planet4-child-theme-switzerland/p2p-share' );
	if ( ! $ours ) {
		return;
	}
	$config = [
		'assetsUrl'      => get_stylesheet_directory_uri() . '/src/blocks/p2p-share/',
		'restURL'        => rest_url(),
		'restNonce'      => wp_create_nonce( 'wp_rest' ),
		'postID'         => get_the_ID(),
		'registerLegacy' => $legacy && $legacy->render_callback === [ gpch_p2p_share(), 'dynamic_render_callback' ],
		'attributes'     => $ours->attributes,
	];
	foreach ( array_merge( $ours->editor_script_handles, $ours->view_script_handles ) as $handle ) {
		wp_localize_script( $handle, 'gpchP2PShare', $config );
	}
}
add_action( 'enqueue_block_editor_assets', 'gpch_p2p_configure_scripts' );
add_action( 'wp_enqueue_scripts', 'gpch_p2p_configure_scripts' );

/**
 * Attach the migrated JavaScript translation catalogs to the new script handles.
 */
function gpch_p2p_script_translations() {
	$directory = get_stylesheet_directory() . '/languages/p2p-share';
	foreach ( [ 'editor-script', 'view-script' ] as $suffix ) {
		$handle = 'planet4-child-theme-switzerland-p2p-share-' . $suffix;
		wp_set_script_translations( $handle, 'planet4-gpch-plugin-blocks', $directory );
	}
}
add_action( 'init', 'gpch_p2p_script_translations', 21 );
