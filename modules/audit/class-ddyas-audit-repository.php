<?php
/**
 * Audit repository.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Audit_Repository {
	/** @var string */
	private $table;

	public function __construct() {
		global $wpdb;
		$this->table = $wpdb->prefix . 'ddyas_audit_logs';
	}

	/**
	 * Write audit log.
	 *
	 * @param string $action_key Action.
	 * @param string $object_type Object type.
	 * @param int    $object_id Object id.
	 * @param array  $payload Payload.
	 */
	public function log( $action_key, $object_type, $object_id, $payload = array() ) {
		global $wpdb;

		$wpdb->insert(
			$this->table,
			array(
				'action_key'    => $action_key,
				'object_type'   => $object_type,
				'object_id'     => $object_id,
				'actor_user_id' => get_current_user_id(),
				'payload'       => wp_json_encode( $payload ),
				'created_at'    => current_time( 'mysql' ),
			)
		);
	}


	/**
	 * Normalize query limit.
	 *
	 * @param int $limit Limit.
	 * @return int
	 */
	public static function normalize_limit( $limit ) {
		$limit = absint( $limit );
		if ( $limit <= 0 ) {
			return 300;
		}
		return $limit;
	}

	/**
	 * Query audit logs.
	 *
	 * @param array $filters Filter values.
	 * @return array
	 */
	public function query_logs( $filters = array(), $limit = 300, $offset = 0 ) {
		global $wpdb;

		$where = array( '1=1' );

		if ( ! empty( $filters['action_key'] ) ) {
			$where[] = $wpdb->prepare( 'action_key = %s', $filters['action_key'] );
		}

		if ( ! empty( $filters['object_type'] ) ) {
			$where[] = $wpdb->prepare( 'object_type = %s', $filters['object_type'] );
		}

		if ( ! empty( $filters['date_from'] ) ) {
			$where[] = $wpdb->prepare( 'created_at >= %s', $filters['date_from'] . ' 00:00:00' );
		}

		if ( ! empty( $filters['date_to'] ) ) {
			$where[] = $wpdb->prepare( 'created_at <= %s', $filters['date_to'] . ' 23:59:59' );
		}

		$limit  = self::normalize_limit( $limit );
		$offset = absint( $offset );

		$sql = "SELECT * FROM {$this->table} WHERE " . implode( ' AND ', $where ) . ' ORDER BY id DESC LIMIT ' . $limit . ' OFFSET ' . $offset;

		return $wpdb->get_results( $sql, ARRAY_A );
	}


	/**
	 * Count logs for given filters.
	 *
	 * @param array $filters Filters.
	 * @return int
	 */
	public function count_logs( $filters = array() ) {
		global $wpdb;
		$where = array( '1=1' );
		if ( ! empty( $filters['action_key'] ) ) {
			$where[] = $wpdb->prepare( 'action_key = %s', $filters['action_key'] );
		}
		if ( ! empty( $filters['object_type'] ) ) {
			$where[] = $wpdb->prepare( 'object_type = %s', $filters['object_type'] );
		}
		if ( ! empty( $filters['date_from'] ) ) {
			$where[] = $wpdb->prepare( 'created_at >= %s', $filters['date_from'] . ' 00:00:00' );
		}
		if ( ! empty( $filters['date_to'] ) ) {
			$where[] = $wpdb->prepare( 'created_at <= %s', $filters['date_to'] . ' 23:59:59' );
		}
		$sql = "SELECT COUNT(*) FROM {$this->table} WHERE " . implode( ' AND ', $where );
		return (int) $wpdb->get_var( $sql );
	}

}
