<?php
/**
 * Applications module.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once DDYAS_PLUGIN_PATH . 'modules/applications/class-ddyas-application-repository.php';
require_once DDYAS_PLUGIN_PATH . 'modules/applications/class-ddyas-application-document-repository.php';
require_once DDYAS_PLUGIN_PATH . 'modules/applications/class-ddyas-application-validator.php';
require_once DDYAS_PLUGIN_PATH . 'modules/applications/class-ddyas-application-number-generator.php';
require_once DDYAS_PLUGIN_PATH . 'modules/applications/class-ddyas-application-pdf-service.php';
require_once DDYAS_PLUGIN_PATH . 'modules/applications/class-ddyas-application-admin-controller.php';

class DDYAS_Applications_Module {
	/**
	 * Boot module.
	 */
	public function boot() {
		$repository          = new DDYAS_Application_Repository();
		$document_repository = new DDYAS_Application_Document_Repository();
		$validator           = new DDYAS_Application_Validator();
		$generator           = new DDYAS_Application_Number_Generator();
		$pdf_service         = new DDYAS_Application_PDF_Service();
		$admin               = new DDYAS_Application_Admin_Controller( $repository, $document_repository, $validator, $generator, $pdf_service );

		$admin->boot();
	}
}
