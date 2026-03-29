<?php
/**
 * Members module.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once DDYAS_PLUGIN_PATH . 'modules/members/class-ddyas-members-repository.php';

class DDYAS_Members_Module {
	/** @var DDYAS_Members_Repository */
	private $repository;

	public function __construct() {
		$this->repository = new DDYAS_Members_Repository();
	}

	public function boot() {
		add_action( 'admin_post_ddyas_convert_to_member', array( $this, 'handle_convert' ) );
	}

	public function handle_convert() {
		global $wpdb;
		DDYAS_Admin_Action_Guard::verify( 'ddyas_manage_members', 'ddyas_convert_to_member' );

		$application_id = isset( $_POST['application_id'] ) ? absint( wp_unslash( $_POST['application_id'] ) ) : 0;
		$application    = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}ddyas_applications WHERE id = %d", $application_id ), ARRAY_A );

		if ( empty( $application ) || 'approved' !== $application['status'] ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_applications', 'view_id' => $application_id, 'error' => 'not_approved' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		if ( $this->repository->exists_duplicate( $application['national_id'], $application['email'], $application['phone'] ) ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_applications', 'view_id' => $application_id, 'error' => 'duplicate' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		$member_no = sprintf( 'UYE-%s-%06d', gmdate( 'Y' ), $application_id );
		$member_id = $this->repository->create_member(
			array(
				'application_id'       => $application_id,
				'member_no'            => $member_no,
				'first_name'           => $application['first_name'],
				'last_name'            => $application['last_name'],
				'national_id'          => $application['national_id'],
				'email'                => $application['email'],
				'phone'                => $application['phone'],
				'membership_category'  => $application['membership_category'],
				'status'               => 'active',
				'joined_at'            => current_time( 'mysql' ),
				'created_at'           => current_time( 'mysql' ),
			),
			array(
				'birth_date'      => $application['birth_date'],
				'address_line'    => $application['address_line'],
				'district'        => $application['district'],
				'city'            => $application['city'],
				'country'         => $application['country'],
				'profession'      => $application['profession'],
				'education_level' => $application['education_level'],
				'updated_at'      => current_time( 'mysql' ),
			)
		);

		do_action( 'ddyas_member_created', $member_id, $application_id );

		wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_applications', 'view_id' => $application_id, 'member_created' => 1 ), admin_url( 'admin.php' ) ) );
		exit;
	}
}
