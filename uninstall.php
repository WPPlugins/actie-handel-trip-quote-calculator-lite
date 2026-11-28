<?php
/**
 * Runs when the plugin is fully REMOVED (not on deactivation). Cleans up
 * all of the plugin's own database tables, options, and the created
 * role/capabilities.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

function tcclite_uninstall() {
	global $wpdb;

	$tables = array(
		$wpdb->prefix . 'tcclite_vehicles',
		$wpdb->prefix . 'tcclite_requests',
	);
	foreach ( $tables as $table ) {
		$wpdb->query( "DROP TABLE IF EXISTS {$table}" ); // phpcs:ignore
	}

	$options = array(
		'tcclite_settings',
		'tcclite_db_version',
	);
	foreach ( $options as $option ) {
		delete_option( $option );
	}

	// Clean up roles/capabilities.
	$admin = get_role( 'administrator' );
	if ( $admin ) {
		$admin->remove_cap( 'manage_tcclite' );
		$admin->remove_cap( 'manage_tcclite_settings' );
	}
	remove_role( 'tcclite_manager' );
}
tcclite_uninstall();
