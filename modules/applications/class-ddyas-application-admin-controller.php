<?php
/**
 * Admin controller for applications.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Application_Admin_Controller {
	/** @var DDYAS_Application_Repository */
	private $repository;
	/** @var DDYAS_Application_Document_Repository */
	private $document_repository;
	/** @var DDYAS_Application_Validator */
	private $validator;
	/** @var DDYAS_Application_Number_Generator */
	private $number_generator;
	/** @var DDYAS_Application_PDF_Service */
	private $pdf_service;

	/**
	 * Constructor.
	 */
	public function __construct( $repository, $document_repository, $validator, $number_generator, $pdf_service ) {
		$this->repository          = $repository;
		$this->document_repository = $document_repository;
		$this->validator           = $validator;
		$this->number_generator    = $number_generator;
		$this->pdf_service         = $pdf_service;
	}

	/**
	 * Boot hooks.
	 */
	public function boot() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_post_ddyas_create_application', array( $this, 'handle_create' ) );
		add_action( 'admin_post_ddyas_update_status', array( $this, 'handle_status_update' ) );
		add_action( 'admin_post_ddyas_upload_document', array( $this, 'handle_document_upload' ) );
		add_action( 'admin_post_ddyas_delete_document', array( $this, 'handle_document_delete' ) );
		add_action( 'admin_post_ddyas_generate_pdf_payload', array( $this, 'handle_pdf_payload' ) );
		add_action( 'admin_post_ddyas_download_application_pdf', array( $this, 'handle_download_pdf' ) );
	}

	/**
	 * Register menus.
	 */
	public function register_menu() {
		add_menu_page(
			__( 'Dernek Üyelik', 'ddyas' ),
			__( 'Dernek Üyelik', 'ddyas' ),
			'ddyas_view_applications',
			'ddyas_applications',
			array( $this, 'render_list_page' ),
			'dashicons-groups',
			56
		);

		add_submenu_page(
			'ddyas_applications',
			__( 'Başvurular', 'ddyas' ),
			__( 'Başvurular', 'ddyas' ),
			'ddyas_view_applications',
			'ddyas_applications',
			array( $this, 'render_list_page' )
		);

		add_submenu_page(
			'ddyas_applications',
			__( 'Yeni Başvuru', 'ddyas' ),
			__( 'Yeni Başvuru', 'ddyas' ),
			'ddyas_manage_applications',
			'ddyas_application_new',
			array( $this, 'render_new_page' )
		);
	}

	/**
	 * Render list page.
	 */
	public function render_list_page() {
		if ( ! current_user_can( 'ddyas_view_applications' ) ) {
			wp_die( esc_html__( 'Bu alana erişim yetkiniz yok.', 'ddyas' ) );
		}

		$view_id = isset( $_GET['view_id'] ) ? absint( wp_unslash( $_GET['view_id'] ) ) : 0;

		if ( $view_id > 0 ) {
			$application  = $this->repository->find( $view_id );
			$documents    = $this->document_repository->get_documents_by_application( $view_id );
			$required_docs = $this->document_repository->get_required_docs( $view_id );
			require DDYAS_PLUGIN_PATH . 'modules/applications/views/application-detail.php';
			return;
		}

		$filters = array(
			'status'              => isset( $_GET['status'] ) ? sanitize_text_field( wp_unslash( $_GET['status'] ) ) : '',
			'application_type'    => isset( $_GET['application_type'] ) ? sanitize_text_field( wp_unslash( $_GET['application_type'] ) ) : '',
			'membership_category' => isset( $_GET['membership_category'] ) ? sanitize_text_field( wp_unslash( $_GET['membership_category'] ) ) : '',
			'date_from'           => isset( $_GET['date_from'] ) ? sanitize_text_field( wp_unslash( $_GET['date_from'] ) ) : '',
			'date_to'             => isset( $_GET['date_to'] ) ? sanitize_text_field( wp_unslash( $_GET['date_to'] ) ) : '',
			'search'              => isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '',
		);

		$applications = $this->repository->query( $filters );
		require DDYAS_PLUGIN_PATH . 'modules/applications/views/applications-list.php';
	}

	/**
	 * Render new application page.
	 */
	public function render_new_page() {
		if ( ! current_user_can( 'ddyas_manage_applications' ) ) {
			wp_die( esc_html__( 'Bu alana erişim yetkiniz yok.', 'ddyas' ) );
		}

		$errors = array();
		require DDYAS_PLUGIN_PATH . 'modules/applications/views/application-form.php';
	}

	/**
	 * Handle create form.
	 */
	public function handle_create() {
		if ( ! current_user_can( 'ddyas_manage_applications' ) ) {
			wp_die( esc_html__( 'Bu işlem için yetkiniz yok.', 'ddyas' ) );
		}

		check_admin_referer( 'ddyas_create_application' );

		$payload = array(
			'application_no'                 => '',
			'application_type'               => isset( $_POST['application_type'] ) ? sanitize_text_field( wp_unslash( $_POST['application_type'] ) ) : 'manual',
			'membership_category'            => isset( $_POST['membership_category'] ) ? sanitize_text_field( wp_unslash( $_POST['membership_category'] ) ) : '',
			'status'                         => isset( $_POST['status'] ) ? sanitize_text_field( wp_unslash( $_POST['status'] ) ) : 'submitted',
			'first_name'                     => isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '',
			'last_name'                      => isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '',
			'national_id'                    => isset( $_POST['national_id'] ) ? sanitize_text_field( wp_unslash( $_POST['national_id'] ) ) : '',
			'birth_date'                     => isset( $_POST['birth_date'] ) ? sanitize_text_field( wp_unslash( $_POST['birth_date'] ) ) : null,
			'father_name'                    => isset( $_POST['father_name'] ) ? sanitize_text_field( wp_unslash( $_POST['father_name'] ) ) : '',
			'mother_name'                    => isset( $_POST['mother_name'] ) ? sanitize_text_field( wp_unslash( $_POST['mother_name'] ) ) : '',
			'profession'                     => isset( $_POST['profession'] ) ? sanitize_text_field( wp_unslash( $_POST['profession'] ) ) : '',
			'education_level'                => isset( $_POST['education_level'] ) ? sanitize_text_field( wp_unslash( $_POST['education_level'] ) ) : '',
			'phone'                          => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '',
			'email'                          => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
			'address_line'                   => isset( $_POST['address_line'] ) ? sanitize_textarea_field( wp_unslash( $_POST['address_line'] ) ) : '',
			'district'                       => isset( $_POST['district'] ) ? sanitize_text_field( wp_unslash( $_POST['district'] ) ) : '',
			'city'                           => isset( $_POST['city'] ) ? sanitize_text_field( wp_unslash( $_POST['city'] ) ) : '',
			'country'                        => isset( $_POST['country'] ) ? sanitize_text_field( wp_unslash( $_POST['country'] ) ) : 'Türkiye',
			'kvkk_approved'                  => isset( $_POST['kvkk_approved'] ) ? 1 : 0,
			'charter_approved'               => isset( $_POST['charter_approved'] ) ? 1 : 0,
			'accuracy_declaration_approved'  => isset( $_POST['accuracy_declaration_approved'] ) ? 1 : 0,
			'sms_verified'                   => 0,
			'sms_verified_at'                => null,
			'source_channel'                 => 'admin',
			'notes'                          => isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '',
			'created_by'                     => get_current_user_id(),
			'updated_by'                     => get_current_user_id(),
			'created_at'                     => current_time( 'mysql' ),
			'updated_at'                     => current_time( 'mysql' ),
		);

		$errors = $this->validator->validate( $payload );

		if ( ! empty( $errors ) ) {
			$redirect_url = add_query_arg(
				array(
					'page'   => 'ddyas_application_new',
					'errors' => rawurlencode( wp_json_encode( $errors ) ),
				),
				admin_url( 'admin.php' )
			);
			wp_safe_redirect( $redirect_url );
			exit;
		}

		$id = $this->repository->insert( $payload );

		if ( ! $id ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_application_new', 'error' => 'db' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		$application_no = $this->number_generator->generate_from_id( $id );
		$this->repository->update_application_no( $id, $application_no );

		do_action( 'ddyas_application_created', $id, $payload );

		wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_applications', 'created' => 1 ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Handle status update.
	 */
	public function handle_status_update() {
		if ( ! current_user_can( 'ddyas_manage_applications' ) ) {
			wp_die( esc_html__( 'Bu işlem için yetkiniz yok.', 'ddyas' ) );
		}

		check_admin_referer( 'ddyas_update_status' );

		$id     = isset( $_POST['application_id'] ) ? absint( wp_unslash( $_POST['application_id'] ) ) : 0;
		$status = isset( $_POST['status'] ) ? sanitize_text_field( wp_unslash( $_POST['status'] ) ) : '';

		if ( ! in_array( $status, DDYAS_Application_Validator::STATUSES, true ) ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_applications', 'error' => 'status' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		$this->repository->update_status( $id, $status, get_current_user_id() );
		do_action( 'ddyas_application_status_changed', $id, $status, get_current_user_id() );

		wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_applications', 'updated' => 1 ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Upload document and optional wet signature metadata.
	 */
	public function handle_document_upload() {
		if ( ! current_user_can( 'ddyas_manage_applications' ) ) {
			wp_die( esc_html__( 'Bu işlem için yetkiniz yok.', 'ddyas' ) );
		}

		check_admin_referer( 'ddyas_upload_document' );

		$application_id = isset( $_POST['application_id'] ) ? absint( wp_unslash( $_POST['application_id'] ) ) : 0;
		$document_type  = isset( $_POST['document_type'] ) ? sanitize_text_field( wp_unslash( $_POST['document_type'] ) ) : 'generic';
		$signature_type = isset( $_POST['signature_type'] ) ? sanitize_text_field( wp_unslash( $_POST['signature_type'] ) ) : 'none';

		if ( empty( $_FILES['document_file']['name'] ) ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_applications', 'view_id' => $application_id, 'error' => 'file_missing' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		$allowed_mimes = array( 'application/pdf', 'image/jpeg', 'image/png' );
		$file_size     = isset( $_FILES['document_file']['size'] ) ? (int) $_FILES['document_file']['size'] : 0;
		$file_type     = isset( $_FILES['document_file']['type'] ) ? sanitize_text_field( wp_unslash( $_FILES['document_file']['type'] ) ) : '';

		if ( ! in_array( $file_type, $allowed_mimes, true ) || $file_size > 10 * 1024 * 1024 ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_applications', 'view_id' => $application_id, 'error' => 'invalid_file' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		$upload = wp_handle_upload( $_FILES['document_file'], array( 'test_form' => false ) );

		if ( isset( $upload['error'] ) ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_applications', 'view_id' => $application_id, 'error' => 'upload' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		$version_no  = $this->document_repository->get_next_version( $application_id, $document_type );
		$document_id = $this->document_repository->insert_document(
			array(
				'application_id' => $application_id,
				'document_type'  => $document_type,
				'version_no'     => $version_no,
				'file_url'       => $upload['url'],
				'file_path'      => $upload['file'],
				'file_name'      => wp_basename( $upload['file'] ),
				'mime_type'      => isset( $upload['type'] ) ? $upload['type'] : '',
				'file_size'      => filesize( $upload['file'] ),
				'uploaded_by'    => get_current_user_id(),
				'created_at'     => current_time( 'mysql' ),
			)
		);

		if ( $document_id ) {
			$this->document_repository->complete_required_doc( $application_id, $document_type );
		}

		if ( $document_id && in_array( $signature_type, array( 'wet', 'digital', 'e-sign' ), true ) ) {
			$this->document_repository->insert_signature(
				array(
					'application_id' => $application_id,
					'signature_type' => $signature_type,
					'document_id'    => $document_id,
					'status'         => 'received',
					'notes'          => __( 'Belge yükleme akışı üzerinden eklendi.', 'ddyas' ),
					'created_by'     => get_current_user_id(),
					'created_at'     => current_time( 'mysql' ),
				)
			);
		}

		do_action( 'ddyas_application_document_uploaded', $application_id, $document_id );

		wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_applications', 'view_id' => $application_id, 'uploaded' => 1 ), admin_url( 'admin.php' ) ) );
		exit;
	}


	/**
	 * Soft delete document.
	 */
	public function handle_document_delete() {
		if ( ! current_user_can( 'ddyas_manage_applications' ) ) {
			wp_die( esc_html__( 'Bu işlem için yetkiniz yok.', 'ddyas' ) );
		}

		check_admin_referer( 'ddyas_delete_document' );
		$application_id = isset( $_POST['application_id'] ) ? absint( wp_unslash( $_POST['application_id'] ) ) : 0;
		$document_id    = isset( $_POST['document_id'] ) ? absint( wp_unslash( $_POST['document_id'] ) ) : 0;
		$this->document_repository->soft_delete_document( $document_id );
		do_action( 'ddyas_application_document_deleted', $application_id, $document_id );
		wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_applications', 'view_id' => $application_id, 'deleted' => 1 ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Build and surface PDF payload placeholder.
	 */
	public function handle_pdf_payload() {
		if ( ! current_user_can( 'ddyas_manage_applications' ) ) {
			wp_die( esc_html__( 'Bu işlem için yetkiniz yok.', 'ddyas' ) );
		}

		check_admin_referer( 'ddyas_generate_pdf_payload' );

		$application_id = isset( $_POST['application_id'] ) ? absint( wp_unslash( $_POST['application_id'] ) ) : 0;
		$application    = $this->repository->find( $application_id );
		$documents      = $this->document_repository->get_documents_by_application( $application_id );
		$payload        = $this->pdf_service->build_payload( $application, $documents );

		set_transient( 'ddyas_pdf_payload_' . get_current_user_id(), $payload, MINUTE_IN_SECONDS * 10 );

		wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_applications', 'view_id' => $application_id, 'pdf_payload' => 1 ), admin_url( 'admin.php' ) ) );
		exit;
	}


	/**
	 * Download application PDF.
	 */
	public function handle_download_pdf() {
		if ( ! current_user_can( 'ddyas_view_applications' ) ) {
			wp_die( esc_html__( 'Bu işlem için yetkiniz yok.', 'ddyas' ) );
		}

		check_admin_referer( 'ddyas_download_application_pdf' );

		$application_id = isset( $_POST['application_id'] ) ? absint( wp_unslash( $_POST['application_id'] ) ) : 0;
		$application    = $this->repository->find( $application_id );
		$documents      = $this->document_repository->get_documents_by_application( $application_id );

		if ( empty( $application ) ) {
			wp_die( esc_html__( 'Başvuru bulunamadı.', 'ddyas' ) );
		}

		$html       = $this->pdf_service->render_application_html( $application, $documents );
		$pdf_binary = $this->pdf_service->generate_pdf_binary( $html );

		if ( false === $pdf_binary ) {
			do_action( 'ddyas_application_pdf_download_failed', $application_id );
			wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_applications', 'view_id' => $application_id, 'error' => 'pdf_library_missing' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		header( 'Content-Type: application/pdf' );
		header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( ( $application['application_no'] ?? 'application' ) . '.pdf' ) . '"' );
		header( 'Content-Length: ' . strlen( $pdf_binary ) );
		do_action( 'ddyas_application_pdf_generated', $application_id );
		echo $pdf_binary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		exit;
	}

}
