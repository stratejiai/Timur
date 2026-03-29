<?php
/**
 * Data masking helper.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Data_Masker {
	/**
	 * Mask phone.
	 *
	 * @param string $phone Phone.
	 * @return string
	 */
	public static function phone( $phone ) {
		$phone = preg_replace( '/\D+/', '', (string) $phone );
		if ( strlen( $phone ) < 4 ) {
			return '****';
		}
		return str_repeat( '*', max( 0, strlen( $phone ) - 4 ) ) . substr( $phone, -4 );
	}

	/**
	 * Mask email.
	 *
	 * @param string $email Email.
	 * @return string
	 */
	public static function email( $email ) {
		$email = (string) $email;
		if ( false === strpos( $email, '@' ) ) {
			return '***';
		}
		list( $name, $domain ) = explode( '@', $email, 2 );
		$visible = substr( $name, 0, 1 );
		return $visible . str_repeat( '*', max( 1, strlen( $name ) - 1 ) ) . '@' . $domain;
	}
}
