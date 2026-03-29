<?php
/**
 * Application document/signature repository.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Application_Document_Repository {
	/** @var string */
	private $documents_table;
	/** @var string */
	private $signatures_table;
	/** @var string */
	private $required_docs_table;

	/**
	 * Constructor.
	 */
	public function __construct() {
		global $wpdb;
		$this->documents_table    = $wpdb->prefix . 'ddyas_application_documents';
		$this->signatures_table   = $wpdb->prefix . 'ddyas_application_signatures';
		$this->required_docs_table = $wpdb->prefix . 'ddyas_application_required_docs';
	}

	/**
	 * Insert document.
	 *
	 * @param array $data Document payload.
	 * @return int|false
	 */
	public function insert_document( $data ) {
		global $wpdb;
		$inserted = $wpdb->insert( $this->documents_table, $data );
		if ( false === $inserted ) {
			return false;
		}
		return (int) $wpdb->insert_id;
	}

	/**
	 * Get next document version.
	 *
	 * @param int    $application_id App id.
	 * @param string $document_type Type.
	 * @return int
	 */
	public function get_next_version( $application_id, $document_type ) {
		global $wpdb;
		$sql = $wpdb->prepare( "SELECT MAX(version_no) FROM {$this->documents_table} WHERE application_id = %d AND document_type = %s", $application_id, $document_type );
		$max = (int) $wpdb->get_var( $sql );
		return $max + 1;
	}

	/**
	 * List active documents by application.
	 *
	 * @param int $application_id Application id.
	 * @return array
	 */
	public function get_documents_by_application( $application_id ) {
		global $wpdb;

		$sql = $wpdb->prepare(
			"SELECT * FROM {$this->documents_table} WHERE application_id = %d AND is_deleted = 0 ORDER BY created_at DESC",
			absint( $application_id )
		);

		return $wpdb->get_results( $sql, ARRAY_A );
	}

	/**
	 * Soft delete document.
	 *
	 * @param int $document_id Document id.
	 */
	public function soft_delete_document( $document_id ) {
		global $wpdb;
		$wpdb->update(
			$this->documents_table,
			array( 'is_deleted' => 1, 'deleted_at' => current_time( 'mysql' ) ),
			array( 'id' => absint( $document_id ) ),
			array( '%d', '%s' ),
			array( '%d' )
		);
	}

	/**
	 * Mark required document as completed.
	 *
	 * @param int    $application_id App id.
	 * @param string $document_type Type.
	 */
	public function complete_required_doc( $application_id, $document_type ) {
		global $wpdb;
		$wpdb->query(
			$wpdb->prepare(
				"INSERT INTO {$this->required_docs_table} (application_id, document_type, is_completed, updated_by, updated_at)
				 VALUES (%d, %s, 1, %d, %s)
				 ON DUPLICATE KEY UPDATE is_completed = 1, updated_by = VALUES(updated_by), updated_at = VALUES(updated_at)",
				$application_id,
				$document_type,
				get_current_user_id(),
				current_time( 'mysql' )
			)
		);
	}

	/**
	 * Get checklist rows.
	 *
	 * @param int $application_id App id.
	 * @return array
	 */
	public function get_required_docs( $application_id ) {
		global $wpdb;
		$sql = $wpdb->prepare( "SELECT * FROM {$this->required_docs_table} WHERE application_id = %d", $application_id );
		return $wpdb->get_results( $sql, ARRAY_A );
	}

	/**
	 * Insert signature record.
	 *
	 * @param array $data Signature payload.
	 * @return int|false
	 */
	public function insert_signature( $data ) {
		global $wpdb;

		$inserted = $wpdb->insert( $this->signatures_table, $data );

		if ( false === $inserted ) {
			return false;
		}

		return (int) $wpdb->insert_id;
	}
}
