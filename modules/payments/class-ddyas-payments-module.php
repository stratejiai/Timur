<?php
/**
 * Payments module.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once DDYAS_PLUGIN_PATH . 'modules/payments/class-ddyas-payments-repository.php';
require_once DDYAS_PLUGIN_PATH . 'modules/payments/class-ddyas-payment-provider-interface.php';

class DDYAS_Payments_Module {
	/** @var DDYAS_Payments_Repository */
	private $repository;

	public function __construct() {
		$this->repository = new DDYAS_Payments_Repository();
	}

	/**
	 * Boot hooks.
	 */
	public function boot() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_post_ddyas_add_manual_payment', array( $this, 'handle_manual_payment' ) );
	}

	/**
	 * Register admin menu.
	 */
	public function register_menu() {
		add_submenu_page(
			'ddyas_applications',
			__( 'Ödemeler', 'ddyas' ),
			__( 'Ödemeler', 'ddyas' ),
			'ddyas_manage_payments',
			'ddyas_payments',
			array( $this, 'render_page' )
		);
	}

	/**
	 * Render payment form.
	 */
	public function render_page() {
		if ( ! current_user_can( 'ddyas_manage_payments' ) ) {
			wp_die( esc_html__( 'Bu alana erişim yetkiniz yok.', 'ddyas' ) );
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Manuel Ödeme Ekle', 'ddyas' ); ?></h1>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'ddyas_add_manual_payment' ); ?>
				<input type="hidden" name="action" value="ddyas_add_manual_payment" />
				<table class="form-table">
					<tr><th><label for="application_id">Application ID</label></th><td><input type="number" name="application_id" id="application_id" required /></td></tr>
					<tr><th><label for="amount">Tutar</label></th><td><input type="number" step="0.01" name="amount" id="amount" required /></td></tr>
					<tr><th><label for="payment_method">Yöntem</label></th><td><input type="text" name="payment_method" id="payment_method" /></td></tr>
					<tr><th><label for="status">Durum</label></th><td><select name="status" id="status"><option value="payment_pending">payment_pending</option><option value="payment_received">payment_received</option><option value="refunded">refunded</option></select></td></tr>
				</table>
				<?php submit_button( __( 'Kaydet', 'ddyas' ) ); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * Handle manual payment.
	 */
	public function handle_manual_payment() {
		DDYAS_Admin_Action_Guard::verify( 'ddyas_manage_payments', 'ddyas_add_manual_payment' );

		$application_id = isset( $_POST['application_id'] ) ? absint( wp_unslash( $_POST['application_id'] ) ) : 0;
		$amount         = isset( $_POST['amount'] ) ? (float) wp_unslash( $_POST['amount'] ) : 0.0;
		$status         = isset( $_POST['status'] ) ? sanitize_text_field( wp_unslash( $_POST['status'] ) ) : 'payment_pending';

		$payment_id = $this->repository->insert_manual(
			array(
				'application_id' => $application_id,
				'amount'         => $amount,
				'currency'       => 'TRY',
				'payment_method' => isset( $_POST['payment_method'] ) ? sanitize_text_field( wp_unslash( $_POST['payment_method'] ) ) : '',
				'status'         => $status,
				'notes'          => __( 'Admin manuel ödeme kaydı.', 'ddyas' ),
				'created_by'     => get_current_user_id(),
				'created_at'     => current_time( 'mysql' ),
			)
		);



		global $wpdb;
		if ( $application_id > 0 && in_array( $status, array( 'payment_pending', 'payment_received', 'refunded' ), true ) ) {
			$wpdb->update(
				$wpdb->prefix . 'ddyas_applications',
				array( 'status' => $status, 'updated_at' => current_time( 'mysql' ) ),
				array( 'id' => $application_id ),
				array( '%s', '%s' ),
				array( '%d' )
			);
		}
		do_action( 'ddyas_payment_recorded', $application_id, $amount, $status );

		wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_payments', 'saved' => 1 ), admin_url( 'admin.php' ) ) );
		exit;
	}
}
