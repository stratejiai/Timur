<?php
/**
 * SMS repository.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_SMS_Repository {
	private $table;

	public function __construct() {
		global $wpdb;
		$this->table = $wpdb->prefix . 'ddyas_sms_logs';
	}

	public function insert( $data ) {
		global $wpdb;
		$wpdb->insert( $this->table, $data );
		return (int) $wpdb->insert_id;
	}

	public function verify_otp( $phone, $code ) {
		global $wpdb;
		$sql = $wpdb->prepare(
			"SELECT * FROM {$this->table} WHERE phone = %s AND otp_code = %s AND verified_at IS NULL ORDER BY id DESC LIMIT 1",
			$phone,
			$code
		);
		$row = $wpdb->get_row( $sql, ARRAY_A );
		if ( empty( $row ) || strtotime( $row['otp_expires_at'] ) < time() ) {
			return false;
		}
		$wpdb->update( $this->table, array( 'verified_at' => current_time( 'mysql' ), 'status' => 'verified' ), array( 'id' => $row['id'] ), array( '%s', '%s' ), array( '%d' ) );
		return true;
	}
}
