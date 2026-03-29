<?php
/**
 * Documents module.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once DDYAS_PLUGIN_PATH . 'modules/documents/class-ddyas-required-docs-service.php';

class DDYAS_Documents_Module {
	/**
	 * Boot document services.
	 */
	public function boot() {
		$required_docs = new DDYAS_Required_Docs_Service();

		add_action(
			'ddyas_application_created',
			function( $application_id ) use ( $required_docs ) {
				$required_docs->seed_defaults( $application_id );
			},
			10,
			1
		);
	}
}
