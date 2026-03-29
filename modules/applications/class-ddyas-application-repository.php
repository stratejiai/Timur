<?php
/**
 * Repository for application persistence.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Application_Repository {
	/**
	 * Table name.
	 *
	 * @var string
	 */
	private $table;

	/**
	 * Constructor.
	 */
	public function __construct() {
		global $wpdb;
		$this->table = $wpdb->prefix . 'ddyas_applications';
	}

	/**
	 * Insert application.
	 *
	 * @param array $data Application data.
	 * @return int|false
	 */
	public function insert( $data ) {
		global $wpdb;

		$inserted = $wpdb->insert( $this->table, $data );

		if ( false === $inserted ) {
			return false;
		}

		return (int) $wpdb->insert_id;
	}

	/**
	 * Update application number.
	 *
	 * @param int    $id Application id.
	 * @param string $application_no Number.
	 * @return bool
	 */
	public function update_application_no( $id, $application_no ) {
		global $wpdb;

		$result = $wpdb->update(
			$this->table,
			array( 'application_no' => $application_no ),
			array( 'id' => absint( $id ) ),
			array( '%s' ),
			array( '%d' )
		);

		return false !== $result;
	}

	/**
	 * Update status.
	 *
	 * @param int    $id Application ID.
	 * @param string $status Status.
	 * @param int    $user_id User id.
	 * @return bool
	 */
	public function update_status( $id, $status, $user_id ) {
		global $wpdb;

		$result = $wpdb->update(
			$this->table,
			array(
				'status'     => $status,
				'updated_by' => $user_id,
				'updated_at' => current_time( 'mysql' ),
			),
			array( 'id' => absint( $id ) ),
			array( '%s', '%d', '%s' ),
			array( '%d' )
		);

		return false !== $result;
	}

	/**
	 * Get one by id.
	 *
	 * @param int $id Application ID.
	 * @return array|null
	 */
	public function find( $id ) {
		global $wpdb;

		$sql = $wpdb->prepare( "SELECT * FROM {$this->table} WHERE id = %d", absint( $id ) );

		return $wpdb->get_row( $sql, ARRAY_A );
	}

	/**
	 * Query list.
	 *
	 * @param array $filters Filters.
	 * @return array
	 */
	public function query( $filters = array() ) {
		global $wpdb;

		$where = array( '1=1' );

		if ( ! empty( $filters['status'] ) ) {
			$where[] = $wpdb->prepare( 'status = %s', $filters['status'] );
		}

		if ( ! empty( $filters['application_type'] ) ) {
			$where[] = $wpdb->prepare( 'application_type = %s', $filters['application_type'] );
		}

		if ( ! empty( $filters['membership_category'] ) ) {
			$where[] = $wpdb->prepare( 'membership_category = %s', $filters['membership_category'] );
		}

		if ( ! empty( $filters['date_from'] ) ) {
			$where[] = $wpdb->prepare( 'created_at >= %s', $filters['date_from'] . ' 00:00:00' );
		}

		if ( ! empty( $filters['date_to'] ) ) {
			$where[] = $wpdb->prepare( 'created_at <= %s', $filters['date_to'] . ' 23:59:59' );
		}

		if ( ! empty( $filters['search'] ) ) {
			$term    = '%' . $wpdb->esc_like( $filters['search'] ) . '%';
			$where[] = $wpdb->prepare(
				'(first_name LIKE %s OR last_name LIKE %s OR national_id LIKE %s OR phone LIKE %s OR email LIKE %s OR application_no LIKE %s)',
				$term,
				$term,
				$term,
				$term,
				$term,
				$term
			);
		}

		$sql = "SELECT * FROM {$this->table} WHERE " . implode( ' AND ', $where ) . ' ORDER BY created_at DESC LIMIT 200';

		return $wpdb->get_results( $sql, ARRAY_A );
	}
}
