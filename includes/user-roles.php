<?php

add_action( 'admin_init', 'gpch_user_roles' );

/**
 * Apply the current role configuration once per site and version.
 */
function gpch_user_roles() {
	$current_version = 1;
	$version         = (int) get_option( 'gpch_role_migration_version', 0 );

	if ( $version >= $current_version ) {
		return;
	}

	if ( ! gpch_apply_user_roles() ) {
		error_log( 'GPCH role migration ' . $current_version . ' failed; it will be retried on the next admin request.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		return;
	}

	update_option( 'gpch_role_migration_version', $current_version );
	if ( $current_version !== (int) get_option( 'gpch_role_migration_version', 0 ) ) {
		error_log( 'GPCH role migration ' . $current_version . ' completed, but its version could not be saved.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
	}
}

/**
 * Set up current roles and remove retired role definitions.
 *
 * @return bool Whether the changes were persisted.
 */
function gpch_apply_user_roles() {
	$wp_roles = wp_roles();
	if ( ! $wp_roles->use_db ) {
		return false;
	}

	$basic_caps                = [
		'read'         => true,
		'upload_files' => true,
	];
	$event_caps                = [
		'edit_gpch_event'          => true,
		'read_gpch_event'          => true,
		'delete_gpch_events'       => true,
		'edit_gpch_events'         => true,
		'edit_others_gpch_events'  => true,
		'publish_gpch_events'      => true,
		'read_private_gpch_events' => true,
	];
	$form_export_caps          = [
		'gravityforms_view_entries'     => true,
		'gravityforms_edit_entries'     => true,
		'gravityforms_delete_entries'   => true,
		'gravityforms_view_entry_notes' => true,
		'gravityforms_edit_entry_notes' => true,
		'gravityforms_export_entries'   => true,
	];
	$business_card_caps        = [ 'edit_business_card' => true ];
	$event_menu_caps           = [
		'assign_terms' => true,
		'edit_posts'   => true,
	];
	$editor_gravity_forms_caps = [
		'gravityforms_edit_forms'       => true,
		'gravityforms_delete_forms'     => true,
		'gravityforms_create_form'      => true,
		'gravityforms_view_entries'     => true,
		'gravityforms_edit_entries'     => true,
		'gravityforms_delete_entries'   => true,
		'gravityforms_view_settings'    => false,
		'gravityforms_edit_settings'    => false,
		'gravityforms_export_entries'   => true,
		'gravityforms_uninstall'        => false,
		'gravityforms_view_entry_notes' => true,
		'gravityforms_edit_entry_notes' => true,
		'gravityforms_view_updates'     => false,
		'gravityforms_view_addons'      => false,
		'gravityforms_preview_forms'    => true,
		'gravityforms_system_status'    => false,
		'gravityforms_logging'          => false,
	];

	$custom_roles = [
		'gpch-events'             => __( 'GPCH Events', 'planet4-child-theme-switzerland' ),
		'gpch-events-formexports' => __( 'GPCH Events & Form Exports', 'planet4-child-theme-switzerland' ),
		'gpch-businesscard'       => __( 'GPCH Business Card', 'planet4-child-theme-switzerland' ),
	];
	$role_caps    = [
		'gpch-events'             => $basic_caps + $event_menu_caps + $event_caps,
		'gpch-events-formexports' => $basic_caps + $event_menu_caps + $event_caps + $form_export_caps + $business_card_caps,
		'gpch-businesscard'       => $basic_caps + $business_card_caps,
		'editor'                  => $event_caps + $editor_gravity_forms_caps + $business_card_caps,
		'administrator'           => $event_caps + $business_card_caps,
	];

	foreach ( $custom_roles as $role_name => $display_name ) {
		add_role( $role_name, $display_name, $role_caps[ $role_name ] );
	}

	foreach ( $role_caps as $role_name => $capabilities ) {
		$role = get_role( $role_name );
		if ( ! $role ) {
			return false;
		}

		foreach ( $capabilities as $capability => $grant ) {
			if ( ! array_key_exists( $capability, $role->capabilities ) || $role->capabilities[ $capability ] !== $grant ) {
				$role->add_cap( $capability, $grant );
			}
		}
	}

	$retired_roles = [ 'human-resources', 'gpch-feedback' ];
	foreach ( $retired_roles as $role_name ) {
		remove_role( $role_name );
	}

	$stored_roles = get_option( $wp_roles->role_key, [] );
	if ( ! is_array( $stored_roles ) ) {
		return false;
	}
	foreach ( $role_caps as $role_name => $capabilities ) {
		foreach ( $capabilities as $capability => $grant ) {
			if ( ! isset( $stored_roles[ $role_name ]['capabilities'] ) ||
				! is_array( $stored_roles[ $role_name ]['capabilities'] ) ||
				! array_key_exists( $capability, $stored_roles[ $role_name ]['capabilities'] ) ||
				$stored_roles[ $role_name ]['capabilities'][ $capability ] !== $grant ) {
				return false;
			}
		}
	}
	foreach ( $retired_roles as $role_name ) {
		if ( isset( $stored_roles[ $role_name ] ) ) {
			return false;
		}
	}

	return true;
}


/**
 * Give editor roles access to redirection plugin settings
 */
function gpch_redirection_access_to_editor_role() {
	return 'edit_pages';
}

add_filter( 'redirection_role', 'gpch_redirection_access_to_editor_role' );


/**
 * Allows editor to edit the privacy page.
 * Because of a bug, the capability manage_privacy_options can not be added to roles in the usual way. This function
 * lets editors bypass the capability by giving them temporary manage_options capabilities when the
 * manage_privacy_options is checked.
 * Bug ticket: https://core.trac.wordpress.org/ticket/44176
 *
 * @param array  $caps An array of the user's capabilities.
 * @param string $cap Capability name that is being checked.
 * @param int    $user_id ID of the user being checked.
 * @param array  $args Additional arguments passed to the capability check.
 *
 * @return array Modified capabilities array after evaluating the given conditions.
 */
function gpch_manage_privacy_options( $caps, $cap, $user_id, $args ) {
	if ( ! is_user_logged_in() ) {
		return $caps;
	}

	$user_meta = get_userdata( $user_id );

	if ( array_intersect( [ 'editor', 'administrator' ], $user_meta->roles ) ) {
		if ( 'manage_privacy_options' === $cap ) {
			$caps = array_diff( $caps, [ 'manage_options' ] );
		}
	}

	return $caps;
}

add_filter( 'map_meta_cap', 'gpch_manage_privacy_options', 1, 4 );
