<?php
/**
 * Board module.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once DDYAS_PLUGIN_PATH . 'modules/board/class-ddyas-board-repository.php';

class DDYAS_Board_Module {
	/** @var DDYAS_Board_Repository */
	private $repository;

	public function __construct() {
		$this->repository = new DDYAS_Board_Repository();
	}

	public function boot() {
		add_action( 'admin_post_ddyas_board_decision', array( $this, 'handle_decision' ) );
	}

	public function handle_decision() {
		global $wpdb;

		DDYAS_Admin_Action_Guard::verify( 'ddyas_manage_board_reviews', 'ddyas_board_decision' );

		$application_id = isset( $_POST['application_id'] ) ? absint( wp_unslash( $_POST['application_id'] ) ) : 0;
		$decision       = isset( $_POST['decision'] ) ? sanitize_text_field( wp_unslash( $_POST['decision'] ) ) : 'under_review';
		$note           = isset( $_POST['decision_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['decision_note'] ) ) : '';

		$this->repository->create(
			array(
				'application_id' => $application_id,
				'decision'       => $decision,
				'decision_note'  => $note,
				'decision_date'  => current_time( 'mysql' ),
				'decided_by'     => get_current_user_id(),
				'created_at'     => current_time( 'mysql' ),
			)
		);

		if ( in_array( $decision, array( 'approved', 'rejected', 'under_review' ), true ) ) {
			$wpdb->update(
				$wpdb->prefix . 'ddyas_applications',
				array( 'status' => $decision, 'updated_at' => current_time( 'mysql' ) ),
				array( 'id' => $application_id ),
				array( '%s', '%s' ),
				array( '%d' )
			);
		}

		do_action( 'ddyas_board_decision_recorded', $application_id, $decision );

		wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_applications', 'view_id' => $application_id, 'decision' => 1 ), admin_url( 'admin.php' ) ) );
		exit;
	}
}
