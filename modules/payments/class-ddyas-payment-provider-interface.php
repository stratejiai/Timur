<?php
/**
 * Payment provider interface.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

interface DDYAS_Payment_Provider_Interface {
	/**
	 * Create payment intent.
	 *
	 * @param array $payload Payment payload.
	 * @return array
	 */
	public function create_payment( $payload );
}
