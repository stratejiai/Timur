<?php
/**
 * SMS module.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once DDYAS_PLUGIN_PATH . 'modules/sms/class-ddyas-sms-provider-interface.php';
require_once DDYAS_PLUGIN_PATH . 'modules/sms/class-ddyas-sms-repository.php';
require_once DDYAS_PLUGIN_PATH . 'modules/sms/class-ddyas-otp-service.php';

class DDYAS_SMS_Module {
	private $repository;
	private $otp_service;

	public function __construct() {
		$this->repository  = new DDYAS_SMS_Repository();
		$this->otp_service = new DDYAS_OTP_Service();
	}

	public function boot() {
		add_action( 'admin_post_ddyas_send_otp', array( $this, 'handle_send_otp' ) );
		add_action( 'admin_post_ddyas_verify_otp', array( $this, 'handle_verify_otp' ) );
	}

	public function handle_send_otp() {
		DDYAS_Admin_Action_Guard::verify( 'ddyas_manage_sms', 'ddyas_send_otp' );

		$phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
		$code  = $this->otp_service->generate_code();

		$this->repository->insert(
			array(
				'phone'          => $phone,
				'message'        => sprintf( __( 'Doğrulama kodunuz: %s', 'ddyas' ), $code ),
				'otp_code'       => $code,
				'otp_expires_at' => $this->otp_service->get_expiration_datetime(),
				'provider'       => 'placeholder',
				'status'         => 'sent',
				'created_at'     => current_time( 'mysql' ),
			)
		);

		wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_settings', 'otp_sent' => 1 ), admin_url( 'admin.php' ) ) );
		exit;
	}

	public function handle_verify_otp() {
		DDYAS_Admin_Action_Guard::verify( 'ddyas_manage_sms', 'ddyas_verify_otp' );

		$phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
		$code  = isset( $_POST['otp_code'] ) ? sanitize_text_field( wp_unslash( $_POST['otp_code'] ) ) : '';
		$ok    = $this->repository->verify_otp( $phone, $code );

		wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_settings', 'otp_verified' => $ok ? 1 : 0 ), admin_url( 'admin.php' ) ) );
		exit;
	}
}
