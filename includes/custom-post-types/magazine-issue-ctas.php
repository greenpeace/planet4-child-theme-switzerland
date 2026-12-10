<?php

/**
 * Retrieve the placements configured for an issue.
 *
 * @param int $issue_id Issue ID.
 * @return array
 */
function gpch_magazine_issue_cta_placements( $issue_id ) {
	$placements = get_post_meta( $issue_id, '_gpch_issue_cta_placements', true );
	return is_array( $placements ) ? $placements : array();
}

/**
 * Get published CTA tiles for an issue.
 *
 * @param int $issue_id Issue ID.
 * @return array
 */
function gpch_magazine_issue_cta_tiles( $issue_id ) {
	$positions = array();
	foreach ( gpch_magazine_issue_cta_placements( $issue_id ) as $placement ) {
		if ( is_array( $placement ) && isset( $placement['cta_id'] ) && is_scalar( $placement['cta_id'] ) ) {
			$cta_id = absint( $placement['cta_id'] );
			if ( $cta_id ) {
				$positions[ $cta_id ] = isset( $placement['position'] ) && is_scalar( $placement['position'] ) ? (int) $placement['position'] : 0;
			}
		}
	}
	if ( ! $positions ) {
		return array();
	}

	$posts = \Timber\Timber::get_posts(
		array(
			'post_type'      => 'gpch_cta',
			'post_status'    => 'publish',
			'post__in'       => array_keys( $positions ),
			'posts_per_page' => -1,
		)
	);
	$tiles = array();
	foreach ( $posts as $post ) {
		if ( 'publish' !== get_post_status( $post->ID ) ) {
			continue;
		}
		$link   = get_field( 'cta_link', $post->ID );
		$action = get_field( 'cta_action_text', $post->ID );
		$url    = is_array( $link ) && isset( $link['url'] ) && is_string( $link['url'] ) ? esc_url_raw( $link['url'], array( 'http', 'https' ) ) : '';
		if ( ! $url || ! is_string( $action ) || '' === trim( $action ) ) {
			continue;
		}
		$post->issue_cta_url      = $url;
		$post->issue_cta_action   = $action;
		$post->issue_cta_target   = isset( $link['target'] ) && '_blank' === $link['target'] ? '_blank' : '_self';
		$post->issue_cta_position = $positions[ $post->ID ];
		$tiles[]                  = $post;
	}
	return $tiles;
}

/**
 * Register the placement editor.
 *
 * @return void
 */
function gpch_magazine_issue_add_cta_metabox() {
	add_meta_box(
		'gpch-magazine-issue-ctas',
		__( 'Calls to Action', 'planet4-child-theme-switzerland' ),
		'gpch_magazine_issue_render_cta_metabox',
		'gpch_magazine_issue',
		'side'
	);
}

/**
 * Keep old saved meta box locations from moving CTA placements out of the sidebar.
 *
 * @param mixed $order User's saved meta box order.
 * @return mixed
 */
function gpch_magazine_issue_cta_metabox_order( $order ) {
	if ( ! is_array( $order ) ) {
		return $order;
	}
	foreach ( $order as $context => $ids ) {
		if ( 'side' !== $context && is_string( $ids ) ) {
			$order[ $context ] = implode( ',', array_diff( explode( ',', $ids ), array( 'gpch-magazine-issue-ctas' ) ) );
		}
	}
	return $order;
}

/**
 * Load the placement controls only on issue edit screens.
 *
 * @param string $hook Current admin screen.
 * @return void
 */
function gpch_magazine_issue_enqueue_cta_editor( $hook ) {
	$screen = get_current_screen();
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || ! $screen || 'gpch_magazine_issue' !== $screen->post_type ) {
		return;
	}
	$script = '/admin/js/magazine-issue-ctas.js';
	$style  = '/admin/css/magazine-issue-ctas.css';
	wp_enqueue_script( 'gpch-magazine-issue-ctas', get_stylesheet_directory_uri() . $script, array(), filemtime( get_stylesheet_directory() . $script ), true );
	wp_enqueue_style( 'gpch-magazine-issue-ctas', get_stylesheet_directory_uri() . $style, array(), filemtime( get_stylesheet_directory() . $style ) );
}

/**
 * Render a single placement row.
 *
 * @param array  $placement Saved placement.
 * @param array  $choices Available CTA posts.
 * @param string $index Row index or template placeholder.
 * @return void
 */
function gpch_magazine_issue_render_cta_row( $placement, $choices, $index ) {
	$cta_id   = isset( $placement['cta_id'] ) ? absint( $placement['cta_id'] ) : 0;
	$position = isset( $placement['position'] ) ? (int) $placement['position'] : 0;
	?>
	<div class="gpch-cta-placement">
		<select name="gpch_cta_placements[<?php echo esc_attr( $index ); ?>][cta_id]" data-field="cta_id" aria-label="<?php esc_attr_e( 'Call to Action', 'planet4-child-theme-switzerland' ); ?>">
			<option value=""><?php esc_html_e( 'Select a Call to Action', 'planet4-child-theme-switzerland' ); ?></option>
			<?php foreach ( $choices as $choice ) : ?>
				<option value="<?php echo esc_attr( $choice->ID ); ?>" <?php selected( $cta_id, $choice->ID ); ?>><?php echo esc_html( $choice->label ); ?></option>
			<?php endforeach; ?>
			<?php if ( $cta_id && ! isset( $choices[ $cta_id ] ) ) : ?>
				<option value="<?php echo esc_attr( $cta_id ); ?>" selected><?php echo esc_html( __( 'Unavailable Call to Action', 'planet4-child-theme-switzerland' ) . ' (#' . $cta_id . ')' ); ?></option>
			<?php endif; ?>
		</select>
		<label>
			<?php esc_html_e( 'Position', 'planet4-child-theme-switzerland' ); ?>
			<input type="number" name="gpch_cta_placements[<?php echo esc_attr( $index ); ?>][position]" data-field="position" value="<?php echo esc_attr( $position ); ?>" min="0" max="100" step="1">
		</label>
		<button type="button" class="button gpch-cta-remove"><?php esc_html_e( 'Remove', 'planet4-child-theme-switzerland' ); ?></button>
	</div>
	<?php
}

/**
 * Display the issue placement editor.
 *
 * @param WP_Post $post Issue post.
 * @return void
 */
function gpch_magazine_issue_render_cta_metabox( $post ) {
	$posts   = get_posts(
		array(
			'post_type'        => 'gpch_cta',
			'post_status'      => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page'   => -1,
			'orderby'          => 'title',
			'order'            => 'ASC',
			'suppress_filters' => false,
		)
	);
	$choices = array();
	foreach ( $posts as $cta ) {
		if ( ! current_user_can( 'read_post', $cta->ID ) && ! current_user_can( 'edit_post', $cta->ID ) ) {
			continue;
		}
		$status     = get_post_status_object( $cta->post_status );
		$cta->label = get_the_title( $cta );
		if ( ! $cta->label ) {
			$cta->label = __( '(no title)', 'planet4-child-theme-switzerland' );
		}
		if ( 'publish' !== $cta->post_status && $status ) {
			$cta->label .= ' (' . $status->label . ')';
		}
		$choices[ $cta->ID ] = $cta;
	}
	wp_nonce_field( 'gpch_save_issue_ctas', 'gpch_issue_ctas_nonce' );
	?>
	<p class="gpch-cta-description"><?php esc_html_e( 'Only published Calls to Action appear in the issue. Lower positions appear first.', 'planet4-child-theme-switzerland' ); ?></p>
	<input type="hidden" name="gpch_cta_placements_present" value="1">
	<div id="gpch-cta-placements">
		<?php foreach ( gpch_magazine_issue_cta_placements( $post->ID ) as $index => $placement ) : ?>
			<?php if ( is_array( $placement ) ) : ?>
				<?php gpch_magazine_issue_render_cta_row( $placement, $choices, (string) $index ); ?>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
	<template id="gpch-cta-placement-template">
		<?php gpch_magazine_issue_render_cta_row( array(), $choices, '__index__' ); ?>
	</template>
	<button type="button" class="button" id="gpch-cta-add"><?php esc_html_e( 'Add Call to Action', 'planet4-child-theme-switzerland' ); ?></button>
	<?php
}

/**
 * Save issue placement settings after a full editor submission.
 *
 * @param int $issue_id Issue ID.
 * @return void
 */
function gpch_magazine_issue_save_cta_placements( $issue_id ) {
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $issue_id ) || ! current_user_can( 'edit_post', $issue_id ) ) {
		return;
	}
	if ( ! isset( $_POST['gpch_issue_ctas_nonce'], $_POST['gpch_cta_placements_present'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gpch_issue_ctas_nonce'] ) ), 'gpch_save_issue_ctas' ) ) {
		return;
	}
	$existing = array_column( gpch_magazine_issue_cta_placements( $issue_id ), 'cta_id' );
	$rows     = isset( $_POST['gpch_cta_placements'] ) && is_array( $_POST['gpch_cta_placements'] ) ? wp_unslash( $_POST['gpch_cta_placements'] ) : array();
	$saved    = array();
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) || ! isset( $row['cta_id'] ) || ! is_scalar( $row['cta_id'] ) ) {
			continue;
		}
		$cta_id = absint( $row['cta_id'] );
		if ( ! $cta_id || isset( $saved[ $cta_id ] ) || 'gpch_cta' !== get_post_type( $cta_id ) ) {
			continue;
		}
		if ( ! in_array( $cta_id, array_map( 'intval', $existing ), true ) && ! current_user_can( 'read_post', $cta_id ) && ! current_user_can( 'edit_post', $cta_id ) ) {
			continue;
		}
		$position         = isset( $row['position'] ) && is_scalar( $row['position'] ) ? (int) $row['position'] : 0;
		$saved[ $cta_id ] = array(
			'cta_id'   => $cta_id,
			'position' => max( 0, min( 100, $position ) ),
		);
	}
	update_post_meta( $issue_id, '_gpch_issue_cta_placements', array_values( $saved ) );
}