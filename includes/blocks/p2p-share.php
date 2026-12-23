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
 * Configure the theme-owned editor and frontend scripts.
 */
function gpch_p2p_configure_scripts() {
	$registry = WP_Block_Type_Registry::get_instance();
	$ours     = $registry->get_registered( 'planet4-child-theme-switzerland/p2p-share' );
	if ( ! $ours ) {
		return;
	}
	$config = [
		'assetsUrl'      => get_stylesheet_directory_uri() . '/src/blocks/p2p-share/',
		'restURL'        => rest_url(),
		'restNonce'      => wp_create_nonce( 'wp_rest' ),
		'postID'         => get_the_ID(),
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
