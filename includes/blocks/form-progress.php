<?php

/**
 * Fetch a global counter, caching successful responses for ten minutes.
 *
 * @param string $url Counter endpoint.
 * @param string $key JSON property containing the count.
 * @return int|float|false
 */
function gpch_form_progress_global_count( $url, $key ) {
	if ( '' === $url || '' === $key ) {
		return false;
	}
	$cache_key = md5( wp_json_encode( [ $url, $key ] ) );
	$cached    = wp_cache_get( $cache_key, 'gpch_form_progress' );
	if ( false !== $cached ) {
		return $cached;
	}
	$response = wp_safe_remote_get( $url, [ 'timeout' => 5 ] );
	if ( is_wp_error( $response ) || 200 > wp_remote_retrieve_response_code( $response ) || 300 <= wp_remote_retrieve_response_code( $response ) ) {
		return false;
	}
	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $data ) || ! isset( $data[ $key ] ) || ! is_numeric( $data[ $key ] ) ) {
		return false;
	}
	$count = (float) $data[ $key ];
	if ( ! is_finite( $count ) ) {
		return false;
	}
	wp_cache_set( $cache_key, $count, 'gpch_form_progress', 600 );
	return $count;
}

/**
 * Calculate the total from the configured independent sources.
 *
 * @param array $attributes Block attributes.
 * @return float
 */
function gpch_form_progress_total( $attributes ) {
	$additional = $attributes['additionalNumber'] ?? 0;
	$total      = is_numeric( $additional ) && is_finite( (float) $additional ) ? (float) $additional : 0.0;
	if ( ! empty( $attributes['useFormCounter'] ) && class_exists( 'GFAPI' ) ) {
		foreach ( explode( ',', $attributes['formIds'] ?? '' ) as $form_id ) {
			$form_id = trim( $form_id );
			if ( '' === $form_id || ! ctype_digit( $form_id ) || 0 >= (int) $form_id ) {
				continue;
			}
			$form  = GFAPI::get_form( (int) $form_id );
			$count = is_array( $form ) ? ( $form['gpch_entry_counter'] ?? null ) : null;
			if ( is_numeric( $count ) && is_finite( (float) $count ) ) {
				$total += (float) $count;
			}
		}
	}
	if ( ! empty( $attributes['useGlobalCounter'] ) ) {
		$count = gpch_form_progress_global_count( $attributes['globalCounterUrl'] ?? '', $attributes['globalCounterKey'] ?? 'unique_count' );
		if ( false !== $count ) {
			$total += $count;
		}
	}
	return $total;
}
