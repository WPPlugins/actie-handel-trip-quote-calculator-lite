<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the plugin's own capabilities and an optional, limited role
 * "Touringcar Manager", so access to the admin screen runs entirely
 * through WordPress' standard roles/capabilities system (no custom login).
 */
class TCCLite_Roles {

	const CAP_MANAGE          = 'manage_tcclite';
	const CAP_MANAGE_SETTINGS = 'manage_tcclite_settings';
	const ROLE_SLUG           = 'tcclite_manager';

	public static function add_roles_and_caps() {
		$admin = get_role( 'administrator' );
		if ( $admin ) {
			$admin->add_cap( self::CAP_MANAGE );
			$admin->add_cap( self::CAP_MANAGE_SETTINGS );
		}

		if ( ! get_role( self::ROLE_SLUG ) ) {
			add_role(
				self::ROLE_SLUG,
				__( 'Touringcar Manager', 'actie-handel-trip-quote-calculator-lite' ),
				array(
					'read'           => true,
					self::CAP_MANAGE => true,
				)
			);
		}
	}

	public static function remove_roles_and_caps() {
		$admin = get_role( 'administrator' );
		if ( $admin ) {
			$admin->remove_cap( self::CAP_MANAGE );
			$admin->remove_cap( self::CAP_MANAGE_SETTINGS );
		}
		remove_role( self::ROLE_SLUG );
	}
}
