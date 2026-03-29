<?php
/**
 * Required document checklist service.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Required_Docs_Service {
	/** @var string */
	private $table;

	/**
	 * Constructor.
	 */
	public function __construct() {
		global $wpdb;
		$this->table = $wpdb->prefix . 'ddyas_application_required_docs';
	}

	/**
	 * Seed defaults for application.
	 *
	 * @param int $application_id Application id.
	 */
	public function seed_defaults( $application_id ) {
		global $wpdb;
		$defaults = array( 'application_form', 'id_copy', 'signature_doc' );
		foreach ( $defaults as $document_type ) {
			$wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO {$this->table} (application_id, document_type, is_completed) VALUES (%d, %s, 0)", $application_id, $document_type ) );
		}
	}
}
