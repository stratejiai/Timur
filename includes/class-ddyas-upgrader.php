<?php
/**
 * Database/version upgrader.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Upgrader {
	/**
	 * Current DB version.
	 */
	const DB_VERSION = '0.2.0';

	/**
	 * Boot hooks.
	 */
	public function boot() {
		add_action( 'admin_init', array( $this, 'maybe_upgrade' ) );
	}

	/**
	 * Run upgrade if needed.
	 */
	public function maybe_upgrade() {
		$installed = get_option( 'ddyas_db_version', '0.0.0' );

		if ( version_compare( $installed, self::DB_VERSION, '>=' ) ) {
			return;
		}

		DDYAS_Installer::create_tables();
		update_option( 'ddyas_db_version', self::DB_VERSION );
	}
}
