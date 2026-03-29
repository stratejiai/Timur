<?php
/**
 * SMS provider interface.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

interface DDYAS_SMS_Provider_Interface {
	/**
	 * Send SMS message.
	 *
	 * @param string $phone Recipient.
	 * @param string $message Message body.
	 * @return array
	 */
	public function send( $phone, $message );
}
