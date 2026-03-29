<?php
/**
 * Installer class.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Installer {
	/**
	 * Activate plugin.
	 */
	public static function activate() {
		self::create_tables();
		self::add_capabilities();
		update_option( 'ddyas_db_version', DDYAS_Upgrader::DB_VERSION );
	}

	/**
	 * Create custom tables.
	 */
	public static function create_tables() {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset_collate = $wpdb->get_charset_collate();

		$tables = array(
			$wpdb->prefix . 'ddyas_applications'                  => "CREATE TABLE %s (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				application_no VARCHAR(50) NOT NULL,
				application_type VARCHAR(20) NOT NULL DEFAULT 'manual',
				membership_category VARCHAR(50) DEFAULT NULL,
				status VARCHAR(30) NOT NULL DEFAULT 'draft',
				first_name VARCHAR(100) NOT NULL,
				last_name VARCHAR(100) NOT NULL,
				national_id VARCHAR(20) DEFAULT NULL,
				birth_date DATE DEFAULT NULL,
				father_name VARCHAR(100) DEFAULT NULL,
				mother_name VARCHAR(100) DEFAULT NULL,
				profession VARCHAR(150) DEFAULT NULL,
				education_level VARCHAR(100) DEFAULT NULL,
				phone VARCHAR(30) DEFAULT NULL,
				email VARCHAR(190) DEFAULT NULL,
				address_line TEXT DEFAULT NULL,
				district VARCHAR(100) DEFAULT NULL,
				city VARCHAR(100) DEFAULT NULL,
				country VARCHAR(100) DEFAULT 'Türkiye',
				kvkk_approved TINYINT(1) NOT NULL DEFAULT 0,
				charter_approved TINYINT(1) NOT NULL DEFAULT 0,
				accuracy_declaration_approved TINYINT(1) NOT NULL DEFAULT 0,
				sms_verified TINYINT(1) NOT NULL DEFAULT 0,
				sms_verified_at DATETIME DEFAULT NULL,
				source_channel VARCHAR(30) DEFAULT 'admin',
				notes LONGTEXT DEFAULT NULL,
				created_by BIGINT UNSIGNED DEFAULT NULL,
				updated_by BIGINT UNSIGNED DEFAULT NULL,
				created_at DATETIME NOT NULL,
				updated_at DATETIME NOT NULL,
				PRIMARY KEY (id),
				UNIQUE KEY application_no (application_no),
				KEY idx_status (status),
				KEY idx_application_type (application_type),
				KEY idx_membership_category (membership_category),
				KEY idx_phone (phone),
				KEY idx_email (email),
				KEY idx_national_id (national_id),
				KEY idx_created_at (created_at),
				KEY idx_name (last_name, first_name)
			) %s;",
			$wpdb->prefix . 'ddyas_application_documents'         => "CREATE TABLE %s (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				application_id BIGINT UNSIGNED NOT NULL,
				document_type VARCHAR(50) NOT NULL,
				version_no INT UNSIGNED NOT NULL DEFAULT 1,
				is_required TINYINT(1) NOT NULL DEFAULT 0,
				is_deleted TINYINT(1) NOT NULL DEFAULT 0,
				deleted_at DATETIME DEFAULT NULL,
				file_url TEXT NOT NULL,
				file_path TEXT DEFAULT NULL,
				file_name VARCHAR(255) NOT NULL,
				mime_type VARCHAR(100) DEFAULT NULL,
				file_size BIGINT UNSIGNED DEFAULT NULL,
				uploaded_by BIGINT UNSIGNED DEFAULT NULL,
				created_at DATETIME NOT NULL,
				updated_at DATETIME DEFAULT NULL,
				PRIMARY KEY (id),
				KEY idx_application_id (application_id),
				KEY idx_document_type (document_type),
				KEY idx_is_deleted (is_deleted)
			) %s;",
			$wpdb->prefix . 'ddyas_application_signatures'        => "CREATE TABLE %s (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				application_id BIGINT UNSIGNED NOT NULL,
				signature_type VARCHAR(30) NOT NULL,
				document_id BIGINT UNSIGNED DEFAULT NULL,
				status VARCHAR(30) NOT NULL DEFAULT 'pending',
				notes TEXT DEFAULT NULL,
				created_by BIGINT UNSIGNED DEFAULT NULL,
				created_at DATETIME NOT NULL,
				updated_at DATETIME DEFAULT NULL,
				PRIMARY KEY (id),
				KEY idx_application_id (application_id),
				KEY idx_signature_type (signature_type),
				KEY idx_status (status)
			) %s;",
			$wpdb->prefix . 'ddyas_application_required_docs'     => "CREATE TABLE %s (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				application_id BIGINT UNSIGNED NOT NULL,
				document_type VARCHAR(50) NOT NULL,
				is_completed TINYINT(1) NOT NULL DEFAULT 0,
				updated_by BIGINT UNSIGNED DEFAULT NULL,
				updated_at DATETIME DEFAULT NULL,
				PRIMARY KEY (id),
				UNIQUE KEY uq_app_doc (application_id, document_type)
			) %s;",
			$wpdb->prefix . 'ddyas_payment_transactions'          => "CREATE TABLE %s (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				application_id BIGINT UNSIGNED DEFAULT NULL,
				member_id BIGINT UNSIGNED DEFAULT NULL,
				amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
				currency VARCHAR(10) NOT NULL DEFAULT 'TRY',
				payment_method VARCHAR(30) DEFAULT NULL,
				provider VARCHAR(50) DEFAULT NULL,
				provider_ref VARCHAR(100) DEFAULT NULL,
				status VARCHAR(30) NOT NULL DEFAULT 'pending',
				notes TEXT DEFAULT NULL,
				created_by BIGINT UNSIGNED DEFAULT NULL,
				created_at DATETIME NOT NULL,
				PRIMARY KEY (id),
				KEY idx_application_id (application_id),
				KEY idx_member_id (member_id),
				KEY idx_status (status)
			) %s;",
			$wpdb->prefix . 'ddyas_dues_plans'                    => "CREATE TABLE %s (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				plan_name VARCHAR(100) NOT NULL,
				amount DECIMAL(12,2) NOT NULL,
				periodicity VARCHAR(20) NOT NULL DEFAULT 'annual',
				is_active TINYINT(1) NOT NULL DEFAULT 1,
				created_at DATETIME NOT NULL,
				PRIMARY KEY (id)
			) %s;",
			$wpdb->prefix . 'ddyas_dues_installments'             => "CREATE TABLE %s (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				member_id BIGINT UNSIGNED NOT NULL,
				dues_plan_id BIGINT UNSIGNED DEFAULT NULL,
				due_date DATE NOT NULL,
				amount DECIMAL(12,2) NOT NULL,
				status VARCHAR(30) NOT NULL DEFAULT 'pending',
				paid_transaction_id BIGINT UNSIGNED DEFAULT NULL,
				created_at DATETIME NOT NULL,
				PRIMARY KEY (id),
				KEY idx_member_due (member_id, due_date),
				KEY idx_status (status)
			) %s;",
			$wpdb->prefix . 'ddyas_board_reviews'                 => "CREATE TABLE %s (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				application_id BIGINT UNSIGNED NOT NULL,
				decision VARCHAR(30) NOT NULL,
				decision_note TEXT DEFAULT NULL,
				decision_date DATETIME NOT NULL,
				decided_by BIGINT UNSIGNED DEFAULT NULL,
				created_at DATETIME NOT NULL,
				PRIMARY KEY (id),
				KEY idx_application_id (application_id),
				KEY idx_decision (decision)
			) %s;",
			$wpdb->prefix . 'ddyas_members'                       => "CREATE TABLE %s (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				application_id BIGINT UNSIGNED DEFAULT NULL,
				member_no VARCHAR(50) NOT NULL,
				first_name VARCHAR(100) NOT NULL,
				last_name VARCHAR(100) NOT NULL,
				national_id VARCHAR(20) DEFAULT NULL,
				email VARCHAR(190) DEFAULT NULL,
				phone VARCHAR(30) DEFAULT NULL,
				membership_category VARCHAR(50) DEFAULT NULL,
				status VARCHAR(30) NOT NULL DEFAULT 'active',
				joined_at DATETIME NOT NULL,
				created_at DATETIME NOT NULL,
				PRIMARY KEY (id),
				UNIQUE KEY uq_member_no (member_no),
				KEY idx_application_id (application_id),
				KEY idx_national_id (national_id),
				KEY idx_email (email),
				KEY idx_phone (phone)
			) %s;",
			$wpdb->prefix . 'ddyas_member_profiles'               => "CREATE TABLE %s (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				member_id BIGINT UNSIGNED NOT NULL,
				birth_date DATE DEFAULT NULL,
				address_line TEXT DEFAULT NULL,
				district VARCHAR(100) DEFAULT NULL,
				city VARCHAR(100) DEFAULT NULL,
				country VARCHAR(100) DEFAULT 'Türkiye',
				profession VARCHAR(150) DEFAULT NULL,
				education_level VARCHAR(100) DEFAULT NULL,
				updated_at DATETIME DEFAULT NULL,
				PRIMARY KEY (id),
				UNIQUE KEY uq_member_profile (member_id)
			) %s;",
			$wpdb->prefix . 'ddyas_sms_logs'                      => "CREATE TABLE %s (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				application_id BIGINT UNSIGNED DEFAULT NULL,
				member_id BIGINT UNSIGNED DEFAULT NULL,
				phone VARCHAR(30) NOT NULL,
				message TEXT DEFAULT NULL,
				otp_code VARCHAR(12) DEFAULT NULL,
				otp_expires_at DATETIME DEFAULT NULL,
				verified_at DATETIME DEFAULT NULL,
				provider VARCHAR(50) DEFAULT NULL,
				provider_ref VARCHAR(100) DEFAULT NULL,
				status VARCHAR(30) NOT NULL DEFAULT 'queued',
				created_at DATETIME NOT NULL,
				PRIMARY KEY (id),
				KEY idx_phone (phone),
				KEY idx_status (status)
			) %s;",
			$wpdb->prefix . 'ddyas_audit_logs'                    => "CREATE TABLE %s (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				action_key VARCHAR(60) NOT NULL,
				object_type VARCHAR(50) NOT NULL,
				object_id BIGINT UNSIGNED DEFAULT NULL,
				actor_user_id BIGINT UNSIGNED DEFAULT NULL,
				payload LONGTEXT DEFAULT NULL,
				created_at DATETIME NOT NULL,
				PRIMARY KEY (id),
				KEY idx_action_key (action_key),
				KEY idx_object (object_type, object_id),
				KEY idx_created_at (created_at)
			) %s;",
		);

		foreach ( $tables as $table_name => $template ) {
			dbDelta( sprintf( $template, $table_name, $charset_collate ) );
		}
	}

	/**
	 * Add plugin capabilities.
	 */
	public static function add_capabilities() {
		$role = get_role( 'administrator' );

		if ( ! $role ) {
			return;
		}

		$caps = DDYAS_Constants::CAPS;

		foreach ( $caps as $cap ) {
			$role->add_cap( $cap );
		}

		self::add_staff_roles();
	}

	/**
	 * Add plugin specific staff roles.
	 *
	 */
	private static function add_staff_roles() {
		$secretary = add_role( 'ddyas_secretary', 'DDYAS Sekreter', array( 'read' => true ) );
		$account   = add_role( 'ddyas_accounting', 'DDYAS Muhasebe', array( 'read' => true ) );
		$board     = add_role( 'ddyas_board', 'DDYAS Kurul', array( 'read' => true ) );

		if ( $secretary ) {
			$secretary->add_cap( 'ddyas_manage_applications' );
			$secretary->add_cap( 'ddyas_view_applications' );
		}

		if ( $account ) {
			$account->add_cap( 'ddyas_manage_payments' );
			$account->add_cap( 'ddyas_view_applications' );
		}

		if ( $board ) {
			$board->add_cap( 'ddyas_manage_board_reviews' );
			$board->add_cap( 'ddyas_view_applications' );
		}
	}
}
