<?php
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

if ( ! function_exists( '__( ' ) ) {
	function __( $text ) { return $text; }
}
if ( ! function_exists( 'is_email' ) ) {
	function is_email( $email ) { return (bool) filter_var( $email, FILTER_VALIDATE_EMAIL ); }
}
if ( ! function_exists( 'sanitize_text_field' ) ) {
	function sanitize_text_field( $value ) { return is_scalar( $value ) ? trim( (string) $value ) : ''; }
}
if ( ! function_exists( 'sanitize_email' ) ) {
	function sanitize_email( $value ) { return trim( (string) $value ); }
}
if ( ! function_exists( 'current_time' ) ) {
	function current_time() { return '2026-01-01 00:00:00'; }
}
if ( ! function_exists( 'get_option' ) ) {
	function get_option( $key, $default = false ) {
		if ( isset( $GLOBALS['ddyas_test_options'] ) && array_key_exists( $key, $GLOBALS['ddyas_test_options'] ) ) {
			return $GLOBALS['ddyas_test_options'][ $key ];
		}
		return $default;
	}
}
if ( ! function_exists( 'update_option' ) ) {
	function update_option( $key, $value ) {
		if ( ! isset( $GLOBALS['ddyas_test_options'] ) || ! is_array( $GLOBALS['ddyas_test_options'] ) ) {
			$GLOBALS['ddyas_test_options'] = array();
		}
		$GLOBALS['ddyas_test_options'][ $key ] = $value;
		return true;
	}
}
if ( ! function_exists( 'wp_rand' ) ) {
	function wp_rand( $min, $max ) { return random_int( $min, $max ); }
}

if ( ! function_exists( 'wp_parse_args' ) ) {
	function wp_parse_args( $args, $defaults ) { return array_merge( $defaults, (array) $args ); }
}
if ( ! function_exists( 'get_transient' ) ) {
	function get_transient() { return false; }
}
if ( ! function_exists( 'set_transient' ) ) {
	function set_transient() { return true; }
}
if ( ! function_exists( 'delete_transient' ) ) {
	function delete_transient() { return true; }
}
if ( ! function_exists( 'do_action' ) ) {
	function do_action() { return null; }
}
if ( ! function_exists( 'add_action' ) ) {
	function add_action() { return null; }
}
if ( ! function_exists( 'esc_html__' ) ) {
	function esc_html__( $text ) { return $text; }
}
if ( ! function_exists( 'sanitize_file_name' ) ) {
	function sanitize_file_name( $name ) { return preg_replace('/[^A-Za-z0-9._-]/', '-', $name ); }
}
if ( ! function_exists( 'sanitize_key' ) ) {
	function sanitize_key( $key ) { return preg_replace('/[^a-z0-9_\-]/', '', strtolower( (string) $key ) ); }
}
if ( ! function_exists( 'esc_html' ) ) {
	function esc_html( $t ) { return (string) $t; }
}
if ( ! function_exists( 'absint' ) ) {
	function absint( $value ) { return abs( (int) $value ); }
}
if ( ! defined( 'DAY_IN_SECONDS' ) ) {
	define( 'DAY_IN_SECONDS', 86400 );
}

if ( ! defined( 'MINUTE_IN_SECONDS' ) ) {
	define( 'MINUTE_IN_SECONDS', 60 );
}

require_once dirname( __DIR__ ) . '/includes/class-ddyas-constants.php';
require_once dirname( __DIR__ ) . '/modules/applications/class-ddyas-application-validator.php';
require_once dirname( __DIR__ ) . '/modules/applications/class-ddyas-application-number-generator.php';
require_once dirname( __DIR__ ) . '/modules/sms/class-ddyas-otp-service.php';
require_once dirname( __DIR__ ) . '/modules/audit/class-ddyas-audit-repository.php';
require_once dirname( __DIR__ ) . '/includes/class-ddyas-data-masker.php';
require_once dirname( __DIR__ ) . '/modules/integrations/class-ddyas-gf-mapping-service.php';
