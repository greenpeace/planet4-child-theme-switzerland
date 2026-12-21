<?php
/**
 * Register the shared GPCH block category if the blocks plugin has not done so.
 *
 * @param array $categories Registered block categories.
 * @return array
 */
function gpch_block_category( $categories ) {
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
add_filter( 'block_categories_all', 'gpch_block_category', 20 );

/**
 * Allowlist for Gutenberg Blocks
 *
 * @param array      $allowed_blocks Array of allowed blocks.
 * @param WP_Context $context The current context.
 *
 * @return array
 */
function gpch_blocks_allowlist( $allowed_blocks, $context ) {
	$additional_blocks = [
		'acf/p4-gpch-block-form-progress-bar',
		'acf/p4-gpch-block-form-counter-text',
		'acf/p4-gpch-block-donation-progress-bar',
		'acf/p4-gpch-block-action-divider',
		'acf/p4-gpch-block-magazine-articles',
		'acf/p4-gpch-block-gpch-events',
		'acf/p4-gpch-block-newsletter',
		'acf/p4-gpch-block-spacer',
		'acf/p4-gpch-block-word-cloud',
		'social-warfare/social-warfare',
		'social-warfare/click-to-tweet',
		'planet4-gpch-plugin-blocks/bs-bingo',
		'planet4-gpch-plugin-blocks/p2p-share',
		'planet4-child-theme-switzerland/p2p-share',
		'planet4-gpch-plugin-blocks/form-entries',
		'planet4-blocks/accordion',
		'planet4-gpch-tamaro/tamaro-widget',
		'planet4-child-theme-switzerland/food-quiz',
		'planet4-child-theme-switzerland/food-quiz-result-tier-title',
		'planet4-child-theme-switzerland/year-end-campaign-2026',
		'planet4-child-theme-switzerland/magazine-tile',
		'planet4-child-theme-switzerland/magazine-layout',

		// allow on all content types
		'planet4-blocks/take-action-boxout',
	];

	$allowed_blocks = array_merge( $allowed_blocks, $additional_blocks );

	if ( ! is_object( $context->post ) || ! property_exists( $context->post, 'post_type' ) ) {
		return $allowed_blocks;
	} else {
		if ( $context->post->post_type === 'page' ) { // Block types only for pages
			$additional_blocks_page = [
				'acf/p4-gpch-block-taskforce',
				'planet4-gpch-plugin-blocks/dreampeace-cover',
				'planet4-gpch-plugin-blocks/dreampeace-slide',
			];

			$allowed_blocks = array_merge( $allowed_blocks, $additional_blocks_page );
		} elseif ( $context->post->post_type === 'post' ) { // block types only for posts
			$additional_blocks_post = [];

			$allowed_blocks = array_merge( $allowed_blocks, $additional_blocks_post );
		} elseif ( $context->post->post_type === 'gpch_event' ) { // block types only for gpch_events
			$additional_blocks_post = [];

			$allowed_blocks = array_merge( $allowed_blocks, $additional_blocks_post );
		}

		return $allowed_blocks;
	}
}

add_filter( 'allowed_block_types_all', 'gpch_blocks_allowlist', 100, 2 );
