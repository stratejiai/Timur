<?php
/**
 * Reports module.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Reports_Module {
	public function boot() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
	}

	public function register_menu() {
		add_submenu_page(
			'ddyas_applications',
			__( 'Raporlar', 'ddyas' ),
			__( 'Raporlar', 'ddyas' ),
			'ddyas_manage_reports',
			'ddyas_reports',
			array( $this, 'render_page' )
		);
	}

	public function render_page() {
		global $wpdb;
		if ( ! current_user_can( 'ddyas_manage_reports' ) ) {
			wp_die( esc_html__( 'Bu alana erişim yetkiniz yok.', 'ddyas' ) );
		}

		$app_table = $wpdb->prefix . 'ddyas_applications';
		$pay_table = $wpdb->prefix . 'ddyas_payment_transactions';
		$from      = isset( $_GET['from'] ) ? sanitize_text_field( wp_unslash( $_GET['from'] ) ) : gmdate( 'Y-m-01' );
		$to        = isset( $_GET['to'] ) ? sanitize_text_field( wp_unslash( $_GET['to'] ) ) : gmdate( 'Y-m-d' );

		$counts = $wpdb->get_results(
			$wpdb->prepare( "SELECT status, COUNT(*) AS total FROM {$app_table} WHERE created_at BETWEEN %s AND %s GROUP BY status", $from . ' 00:00:00', $to . ' 23:59:59' ),
			ARRAY_A
		);
		$total_payment = (float) $wpdb->get_var( $wpdb->prepare( "SELECT SUM(amount) FROM {$pay_table} WHERE created_at BETWEEN %s AND %s AND status = %s", $from . ' 00:00:00', $to . ' 23:59:59', 'payment_received' ) );
		$approved      = 0;
		$rejected      = 0;
		foreach ( $counts as $row ) {
			if ( 'approved' === $row['status'] ) {
				$approved = (int) $row['total'];
			}
			if ( 'rejected' === $row['status'] ) {
				$rejected = (int) $row['total'];
			}
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'DDYAS Raporlar', 'ddyas' ); ?></h1>
			<form method="get">
				<input type="hidden" name="page" value="ddyas_reports" />
				<input type="date" name="from" value="<?php echo esc_attr( $from ); ?>" />
				<input type="date" name="to" value="<?php echo esc_attr( $to ); ?>" />
				<button class="button"><?php esc_html_e( 'Filtrele', 'ddyas' ); ?></button>
			</form>
			<h2><?php esc_html_e( 'Durum Dağılımı', 'ddyas' ); ?></h2>
			<ul>
				<?php foreach ( $counts as $row ) : ?>
					<li><?php echo esc_html( $row['status'] . ': ' . $row['total'] ); ?></li>
				<?php endforeach; ?>
			</ul>
			<p><strong><?php esc_html_e( 'Toplam Tahsilat:', 'ddyas' ); ?></strong> <?php echo esc_html( number_format_i18n( $total_payment, 2 ) ); ?> TRY</p>
			<p><strong><?php esc_html_e( 'Onay/Red:', 'ddyas' ); ?></strong> <?php echo esc_html( $approved . ' / ' . $rejected ); ?></p>
		</div>
		<?php
	}
}
