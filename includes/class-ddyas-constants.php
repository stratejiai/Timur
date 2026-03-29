<?php
/**
 * DDYAS constants.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Constants {
	const APPLICATION_STATUSES = array( 'draft', 'submitted', 'payment_pending', 'payment_received', 'signature_pending', 'signed', 'under_review', 'approved', 'rejected', 'refunded', 'archived' );
	const APPLICATION_TYPES = array( 'digital', 'manual', 'legacy' );
	const SOURCE_CHANNELS = array( 'web', 'admin', 'import', 'paper_form' );
	const MEMBERSHIP_CATEGORIES = array( 'asil', 'fahri', 'ogrenci', 'diger' );
	const CAPS = array(
		'ddyas_manage_applications',
		'ddyas_view_applications',
		'ddyas_manage_settings',
		'ddyas_manage_payments',
		'ddyas_manage_board_reviews',
		'ddyas_manage_members',
		'ddyas_manage_reports',
		'ddyas_manage_sms',
		'ddyas_view_audit_logs',
	);
}
