<?php
/**
 * Payments repository.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Payments_Repository {
	/** @var string */
	private $table;

	public function __construct() {
		global $wpdb;
		$this->table = $wpdb->prefix . 'ddyas_payment_transactions';
	}

	/**
	 * Insert manual payment.
	 *
	 * @param array $data Payment data.
	 * @return int|false
	 */
	public function insert_manual( $data ) {
		global $wpdb;

		$inserted = $wpdb->insert( $this->table, $data );

		if ( false === $inserted ) {
			return false;
		}

		return (int) $wpdb->insert_id;
	}
}
