<?php
/**
 * Application PDF service.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Application_PDF_Service {
	/**
	 * Build payload.
	 *
	 * @param array $application Application data.
	 * @param array $documents Related docs.
	 * @return array
	 */
	public function build_payload( $application, $documents ) {
		return array(
			'application_no'  => isset( $application['application_no'] ) ? $application['application_no'] : '',
			'documents_count' => is_array( $documents ) ? count( $documents ) : 0,
			'generated_at'    => current_time( 'mysql' ),
		);
	}

	/**
	 * Render HTML for pdf conversion.
	 *
	 * @param array $application Application data.
	 * @param array $documents Document list.
	 * @return string
	 */
	public function render_application_html( $application, $documents ) {
		ob_start();
		require DDYAS_PLUGIN_PATH . 'modules/applications/views/templates/application-pdf.php';
		return (string) ob_get_clean();
	}

	/**
	 * Generate binary PDF content.
	 *
	 * @param string $html Input html.
	 * @return string|false
	 */
	public function generate_pdf_binary( $html ) {
		if ( class_exists( '\\Dompdf\\Dompdf' ) ) {
			$dompdf = new \Dompdf\Dompdf();
			$dompdf->loadHtml( $html, 'UTF-8' );
			$dompdf->setPaper( 'A4', 'portrait' );
			$dompdf->render();
			return $dompdf->output();
		}

		return false;
	}
}
