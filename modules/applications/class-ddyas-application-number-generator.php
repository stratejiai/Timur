<?php
/**
 * Application number generator.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Application_Number_Generator {
	/**
	 * Generate number from id.
	 *
	 * @param int $id Application ID.
	 * @return string
	 */
	public function generate_from_id( $id ) {
		$settings = get_option( 'ddyas_settings', array() );
		$prefix   = isset( $settings['application_prefix'] ) ? sanitize_text_field( $settings['application_prefix'] ) : 'UY';
		$year     = gmdate( 'Y' );

		return sprintf( '%s-%s-%06d', $prefix, $year, absint( $id ) );
	}
}
