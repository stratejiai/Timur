<?php
/**
 * Shared admin-post action guard.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Admin_Action_Guard {
	/**
	 * Assert capability and nonce.
	 *
	 * @param string $cap Capability.
	 * @param string $nonce_action Nonce action.
	 */
	public static function verify( $cap, $nonce_action ) {
		if ( ! current_user_can( $cap ) ) {
			wp_die( esc_html__( 'Bu işlem için yetkiniz yok.', 'ddyas' ) );
		}

		check_admin_referer( $nonce_action );
	}
}
