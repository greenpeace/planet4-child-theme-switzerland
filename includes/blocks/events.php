<?php
/**
 * Render the Events block using the same query and template as the former ACF block.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function gpch_render_events_block( $attributes ) {
	$event_count = isset( $attributes['eventCount'] ) ? (int) $attributes['eventCount'] : 4;
	$display     = $attributes['display'] ?? 'upcoming';
	$order       = strtoupper( $attributes['order'] ?? 'asc' );
	$args        = [
		'post_type'     => [ 'gpch_event' ],
		'post_status'   => [ 'publish' ],
		'order'         => in_array( $order, [ 'ASC', 'DESC' ], true ) ? $order : 'ASC',
		'orderby'       => 'meta_value_num',
		'meta_key'      => 'event_date',
		'no_found_rows' => true,
	];
	$today       = date( 'Ymd' ); // phpcs:ignore WordPress.DateTime.RestrictedFunctions.date_date

	if ( 'upcoming' === $display ) {
		$args['meta_query'] = [
			[
				'key'     => 'event_date',
				'value'   => date( 'Ymd', strtotime( '-3 months' ) ), // phpcs:ignore WordPress.DateTime.RestrictedFunctions.date_date
				'type'    => 'NUMERIC',
				'compare' => '>=',
			],
		];
	} elseif ( 'past' === $display ) {
		$args['meta_query'] = [
			[
				'key'     => 'event_date',
				'value'   => $today,
				'type'    => 'NUMERIC',
				'compare' => '<',
			],
		];
	}

	if ( empty( $attributes['ignoreTags'] ) ) {
		$args['tag__in'] = $attributes['tags'] ?? [];
	}
	if ( ! empty( $attributes['selectPosts'] ) ) {
		$args['post__in'] = $attributes['selectPosts'];
	}

	$events = [];
	if ( in_array( $display, [ 'upcoming', 'past' ], true ) ) {
		$page       = 1;
		$batch_size = max( $event_count * 4, 20 );
		while ( count( $events ) < $event_count ) { // phpcs:ignore Squiz.PHP.DisallowSizeFunctionsInLoops.Found
			$page_args                   = $args;
			$page_args['posts_per_page'] = $batch_size;
			$page_args['paged']          = $page;
			$result                      = new WP_Query( $page_args );
			if ( empty( $result->posts ) ) {
				break;
			}
			foreach ( $result->posts as $event ) {
				$event_date         = (int) get_post_meta( $event->ID, 'event_date', true );
				$end_date           = get_post_meta( $event->ID, 'event_end_date', true );
				$effective_end_date = '' !== $end_date ? (int) $end_date : $event_date;
				if ( ( 'upcoming' === $display && $effective_end_date < (int) $today )
					|| ( 'past' === $display && $effective_end_date >= (int) $today ) ) {
					continue;
				}
				$events[] = gpch_prepare_block_event( $event );
				if ( count( $events ) >= $event_count ) {
					break;
				}
			}
			if ( count( $result->posts ) < $batch_size ) {
				break;
			}
			++$page;
		}
	} else {
		$args['posts_per_page'] = $event_count;
		$result                 = new WP_Query( $args );
		foreach ( $result->posts as $event ) {
			$events[] = gpch_prepare_block_event( $event );
		}
	}

	$output = Timber\Timber::compile(
		get_stylesheet_directory() . '/templates/blocks/gpch_events.twig',
		[
			'events'         => $events,
			'title'          => $attributes['title'] ?? '',
			'no_events_text' => $attributes['noEventsText'] ?? '',
			'archive_link'   => get_post_type_archive_link( 'gpch_event' ),
		]
	);
	wp_reset_postdata();
	return $output;
}

/**
 * Prepare event data for the block template.
 *
 * @param WP_Post $event Event post.
 * @return WP_Post
 */
function gpch_prepare_block_event( $event ) {
	if ( has_post_thumbnail( $event->ID ) ) {
		$event->thumbnail_id = get_post_thumbnail_id( $event->ID );
	}
	$event->tags    = wp_get_post_tags( $event->ID );
	$event->classes = '';
	foreach ( $event->tags as $tag ) {
		$event->classes .= 'tag-' . $tag->slug . ' ';
	}
	$event->link       = get_post_permalink( $event );
	$event->date       = get_field( 'event_date', $event->ID );
	$event->end_date   = get_field( 'event_end_date', $event->ID );
	$event->start_time = get_field( 'start_time_freeform', $event->ID );
	$event->place      = get_field( 'place', $event->ID );
	return $event;
}
