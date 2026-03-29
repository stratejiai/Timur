<?php
/**
 * Audit module.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once DDYAS_PLUGIN_PATH . 'modules/audit/class-ddyas-audit-repository.php';

class DDYAS_Audit_Module {
	/** @var DDYAS_Audit_Repository */
	private $repository;

	public function __construct() {
		$this->repository = new DDYAS_Audit_Repository();
	}

	/**
	 * Boot hooks.
	 */
	public function boot() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_post_ddyas_export_audit_csv', array( $this, 'handle_export_csv' ) );

		add_action(
			'ddyas_application_created',
			function( $application_id, $payload ) {
				$this->repository->log( 'application_created', 'application', $application_id, $payload );
			},
			10,
			2
		);

		add_action(
			'ddyas_application_status_changed',
			function( $application_id, $status ) {
				$this->repository->log( 'application_status_changed', 'application', $application_id, array( 'status' => $status ) );
			},
			10,
			2
		);

		add_action(
			'ddyas_application_document_uploaded',
			function( $application_id, $document_id ) {
				$this->repository->log( 'application_document_uploaded', 'application', $application_id, array( 'document_id' => $document_id ) );
			},
			10,
			2
		);

		add_action(
			'ddyas_payment_recorded',
			function( $application_id, $amount, $status ) {
				$this->repository->log( 'payment_recorded', 'application', $application_id, array( 'amount' => $amount, 'status' => $status ) );
			},
			10,
			3
		);

		add_action(
			'ddyas_board_decision_recorded',
			function( $application_id, $decision ) {
				$this->repository->log( 'board_decision_recorded', 'application', $application_id, array( 'decision' => $decision ) );
			},
			10,
			2
		);

		add_action(
			'ddyas_member_created',
			function( $member_id, $application_id ) {
				$this->repository->log( 'member_created', 'member', $member_id, array( 'application_id' => $application_id ) );
			},
			10,
			2
		);

		add_action(
			'ddyas_application_pdf_generated',
			function( $application_id ) {
				$this->repository->log( 'application_pdf_generated', 'application', $application_id );
			},
			10,
			1
		);

		add_action(
			'ddyas_application_pdf_download_failed',
			function( $application_id ) {
				$this->repository->log( 'application_pdf_download_failed', 'application', $application_id );
			},
			10,
			1
		);
	}

	/**
	 * Register audit submenu.
	 */
	public function register_menu() {
		add_submenu_page(
			'ddyas_applications',
			__( 'Audit Kayıtları', 'ddyas' ),
			__( 'Audit Kayıtları', 'ddyas' ),
			'ddyas_view_audit_logs',
			'ddyas_audit_logs',
			array( $this, 'render_page' )
		);
	}

	/**
	 * Render audit page.
	 */
	public function render_page() {
		if ( ! current_user_can( 'ddyas_view_audit_logs' ) ) {
			wp_die( esc_html__( 'Bu alana erişim yetkiniz yok.', 'ddyas' ) );
		}

		$filters = array(
			'action_key'  => isset( $_GET['action_key'] ) ? sanitize_text_field( wp_unslash( $_GET['action_key'] ) ) : '',
			'object_type' => isset( $_GET['object_type'] ) ? sanitize_text_field( wp_unslash( $_GET['object_type'] ) ) : '',
			'date_from'   => isset( $_GET['date_from'] ) ? sanitize_text_field( wp_unslash( $_GET['date_from'] ) ) : '',
			'date_to'     => isset( $_GET['date_to'] ) ? sanitize_text_field( wp_unslash( $_GET['date_to'] ) ) : '',
		);

		$per_page = 50;
		$paged    = isset( $_GET['paged'] ) ? max( 1, absint( wp_unslash( $_GET['paged'] ) ) ) : 1;
		$offset   = ( $paged - 1 ) * $per_page;
		$total    = $this->repository->count_logs( $filters );
		$logs     = $this->repository->query_logs( $filters, $per_page, $offset );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Audit Kayıtları', 'ddyas' ); ?></h1>
			<form method="get">
				<input type="hidden" name="page" value="ddyas_audit_logs" />
				<input type="text" name="action_key" value="<?php echo esc_attr( $filters['action_key'] ); ?>" placeholder="action_key" />
				<input type="text" name="object_type" value="<?php echo esc_attr( $filters['object_type'] ); ?>" placeholder="object_type" />
				<input type="date" name="date_from" value="<?php echo esc_attr( $filters['date_from'] ); ?>" />
				<input type="date" name="date_to" value="<?php echo esc_attr( $filters['date_to'] ); ?>" />
				<button class="button"><?php esc_html_e( 'Filtrele', 'ddyas' ); ?></button>
				<a class="button button-secondary" href="<?php echo esc_url( wp_nonce_url( add_query_arg( array( 'action' => 'ddyas_export_audit_csv', 'action_key' => $filters['action_key'], 'object_type' => $filters['object_type'], 'date_from' => $filters['date_from'], 'date_to' => $filters['date_to'] ), admin_url( 'admin-post.php' ) ), 'ddyas_export_audit_csv' ) ); ?>"><?php esc_html_e( 'CSV Dışa Aktar', 'ddyas' ); ?></a>
			</form>
			<table class="widefat striped" style="margin-top:12px;">
				<thead><tr><th>ID</th><th>Action</th><th>Object</th><th>Object ID</th><th>Actor</th><th>Payload</th><th>Tarih</th></tr></thead>
				<tbody>
					<?php if ( empty( $logs ) ) : ?>
						<tr><td colspan="7"><?php esc_html_e( 'Kayıt bulunamadı.', 'ddyas' ); ?></td></tr>
					<?php else : ?>
						<?php foreach ( $logs as $log ) : ?>
							<tr>
								<td><?php echo esc_html( $log['id'] ); ?></td>
								<td><?php echo esc_html( $log['action_key'] ); ?></td>
								<td><?php echo esc_html( $log['object_type'] ); ?></td>
								<td><?php echo esc_html( $log['object_id'] ); ?></td>
								<td><?php echo esc_html( $log['actor_user_id'] ); ?></td>
								<td><code><?php echo esc_html( wp_trim_words( $log['payload'], 20 ) ); ?></code></td>
								<td><?php echo esc_html( $log['created_at'] ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
			<?php
			$total_pages = max( 1, (int) ceil( $total / $per_page ) );
			if ( $total_pages > 1 ) :
			?>
				<div class="tablenav"><div class="tablenav-pages">
					<?php for ( $i = 1; $i <= $total_pages; $i++ ) : ?>
						<a class="button <?php echo $i === $paged ? 'button-primary' : ''; ?>" href="<?php echo esc_url( add_query_arg( array_merge( $filters, array( 'page' => 'ddyas_audit_logs', 'paged' => $i ) ), admin_url( 'admin.php' ) ) ); ?>"><?php echo esc_html( $i ); ?></a>
					<?php endfor; ?>
				</div></div>
			<?php endif; ?>
		</div>
		<?php
	}


	/**
	 * Export audit logs to CSV.
	 */
	public function handle_export_csv() {
		DDYAS_Admin_Action_Guard::verify( 'ddyas_view_audit_logs', 'ddyas_export_audit_csv' );

		$filters = array(
			'action_key'  => isset( $_GET['action_key'] ) ? sanitize_text_field( wp_unslash( $_GET['action_key'] ) ) : '',
			'object_type' => isset( $_GET['object_type'] ) ? sanitize_text_field( wp_unslash( $_GET['object_type'] ) ) : '',
			'date_from'   => isset( $_GET['date_from'] ) ? sanitize_text_field( wp_unslash( $_GET['date_from'] ) ) : '',
			'date_to'     => isset( $_GET['date_to'] ) ? sanitize_text_field( wp_unslash( $_GET['date_to'] ) ) : '',
		);

		$logs = $this->repository->query_logs( $filters, 5000 );

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="ddyas-audit-' . gmdate( 'Ymd-His' ) . '.csv"' );

		$output = fopen( 'php://output', 'w' );
		fputcsv( $output, array( 'id', 'action_key', 'object_type', 'object_id', 'actor_user_id', 'payload', 'created_at' ) );

		foreach ( $logs as $log ) {
			fputcsv( $output, array( $log['id'], $log['action_key'], $log['object_type'], $log['object_id'], $log['actor_user_id'], $log['payload'], $log['created_at'] ) );
		}

		fclose( $output );
		exit;
	}

}
