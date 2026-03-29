<?php
/**
 * OTP service.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_OTP_Service {
	/**
	 * Generate OTP.
	 *
	 * @return string
	 */
	public function generate_code() {
		return (string) wp_rand( 100000, 999999 );
	}

	/**
	 * Get expiration datetime.
	 *
	 * @return string
	 */
	public function get_expiration_datetime() {
		return gmdate( 'Y-m-d H:i:s', time() + ( 5 * MINUTE_IN_SECONDS ) );
	}
}
