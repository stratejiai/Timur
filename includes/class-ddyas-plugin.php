<?php
/**
 * Plugin bootstrap.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once DDYAS_PLUGIN_PATH . 'includes/class-ddyas-upgrader.php';
require_once DDYAS_PLUGIN_PATH . 'modules/applications/class-ddyas-applications-module.php';
require_once DDYAS_PLUGIN_PATH . 'modules/settings/class-ddyas-settings-controller.php';
require_once DDYAS_PLUGIN_PATH . 'modules/documents/class-ddyas-documents-module.php';
require_once DDYAS_PLUGIN_PATH . 'modules/payments/class-ddyas-payments-module.php';
require_once DDYAS_PLUGIN_PATH . 'modules/board/class-ddyas-board-module.php';
require_once DDYAS_PLUGIN_PATH . 'modules/members/class-ddyas-members-module.php';
require_once DDYAS_PLUGIN_PATH . 'modules/sms/class-ddyas-sms-module.php';
require_once DDYAS_PLUGIN_PATH . 'modules/reports/class-ddyas-reports-module.php';
require_once DDYAS_PLUGIN_PATH . 'modules/audit/class-ddyas-audit-module.php';

class DDYAS_Plugin {
	/**
	 * Singleton instance.
	 *
	 * @var DDYAS_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return DDYAS_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Boot plugin modules.
	 */
	public function boot() {
		$modules = array(
			new DDYAS_Applications_Module(),
			new DDYAS_Documents_Module(),
			new DDYAS_Payments_Module(),
			new DDYAS_Board_Module(),
			new DDYAS_Members_Module(),
			new DDYAS_SMS_Module(),
			new DDYAS_Reports_Module(),
			new DDYAS_Audit_Module(),
		);

		foreach ( $modules as $module ) {
			$module->boot();
		}

		$upgrader = new DDYAS_Upgrader();
		$upgrader->boot();

		$settings_controller = new DDYAS_Settings_Controller();
		$settings_controller->boot();

		add_action( 'admin_notices', array( $this, 'maybe_show_pdf_notice' ) );
	}


	/**
	 * Show admin notice if PDF dependency is missing.
	 */
	public function maybe_show_pdf_notice() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( class_exists( '\Dompdf\Dompdf' ) ) {
			return;
		}
		?>
		<div class="notice notice-warning"><p><?php esc_html_e( 'DDYAS PDF özelliği için Dompdf bulunamadı. Eklenti klasöründe composer install çalıştırın.', 'ddyas' ); ?></p></div>
		<?php
	}

}
