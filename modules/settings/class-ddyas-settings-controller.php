<?php
/**
 * Settings controller.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once DDYAS_PLUGIN_PATH . 'modules/integrations/class-ddyas-gf-mapping-service.php';

class DDYAS_Settings_Controller {
	/** @var DDYAS_GF_Mapping_Service */
	private $gf_service;

	/**
	 * Supported GF mapping fields.
	 *
	 * @return array<string,string>
	 */
	private function get_gf_mapping_fields() {
		return array(
			'first_name'          => 'first_name',
			'last_name'           => 'last_name',
			'email'               => 'email',
			'phone'               => 'phone',
			'membership_category' => 'membership_category',
			'national_id'         => 'national_id',
			'birth_date'          => 'birth_date',
			'father_name'         => 'father_name',
			'mother_name'         => 'mother_name',
			'profession'          => 'profession',
			'education_level'     => 'education_level',
			'address_line'        => 'address_line',
			'district'            => 'district',
			'city'                => 'city',
			'country'             => 'country',
		);
	}

	public function __construct() {
		$this->gf_service = new DDYAS_GF_Mapping_Service();
	}

	public function boot() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_post_ddyas_save_settings', array( $this, 'handle_save' ) );
		$this->gf_service->boot();
	}

	public function register_menu() {
		add_submenu_page(
			'ddyas_applications',
			__( 'Ayarlar', 'ddyas' ),
			__( 'Ayarlar', 'ddyas' ),
			'ddyas_manage_settings',
			'ddyas_settings',
			array( $this, 'render_page' )
		);
	}

	public function render_page() {
		if ( ! current_user_can( 'ddyas_manage_settings' ) ) {
			wp_die( esc_html__( 'Bu alana erişim yetkiniz yok.', 'ddyas' ) );
		}

		$settings    = wp_parse_args( get_option( 'ddyas_settings', array() ), array( 'application_prefix' => 'UY', 'default_country' => 'Türkiye' ) );
		$gf_settings = $this->gf_service->get_settings();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Dernek Üyelik Ayarları', 'ddyas' ); ?></h1>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'ddyas_save_settings' ); ?>
				<input type="hidden" name="action" value="ddyas_save_settings" />

				<h2><?php esc_html_e( 'Genel Başvuru Ayarları', 'ddyas' ); ?></h2>
				<table class="form-table">
					<tr>
						<th scope="row"><label for="application_prefix"><?php esc_html_e( 'Başvuru No Prefix', 'ddyas' ); ?></label></th>
						<td><input name="application_prefix" id="application_prefix" type="text" value="<?php echo esc_attr( $settings['application_prefix'] ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="default_country"><?php esc_html_e( 'Varsayılan Ülke', 'ddyas' ); ?></label></th>
						<td><input name="default_country" id="default_country" type="text" value="<?php echo esc_attr( $settings['default_country'] ); ?>" class="regular-text" /></td>
					</tr>
				</table>

				<h2><?php esc_html_e( 'Gravity Forms Mapping', 'ddyas' ); ?></h2>
				<p><?php esc_html_e( 'Başvuru oluşturmak için form ve alan eşleştirmesini yapılandırın.', 'ddyas' ); ?></p>
				<table class="form-table">
					<tr>
						<th scope="row"><?php esc_html_e( 'Entegrasyon Aktif', 'ddyas' ); ?></th>
						<td><label><input type="checkbox" name="gf_enabled" value="1" <?php checked( 1, (int) $gf_settings['enabled'] ); ?> /> <?php esc_html_e( 'Aktif', 'ddyas' ); ?></label></td>
					</tr>
					<tr>
						<th scope="row"><label for="gf_form_id"><?php esc_html_e( 'Form ID', 'ddyas' ); ?></label></th>
						<td><input name="gf_form_id" id="gf_form_id" type="text" value="<?php echo esc_attr( $gf_settings['form_id'] ); ?>" class="regular-text" /></td>
					</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Field Mapping', 'ddyas' ); ?></th>
							<td>
								<?php foreach ( $this->get_gf_mapping_fields() as $field_key => $field_label ) : ?>
									<p>
										<label>
											<?php echo esc_html( $field_label ); ?>
											<input name="gf_map[<?php echo esc_attr( $field_key ); ?>]" type="text" value="<?php echo esc_attr( $gf_settings['field_mapping'][ $field_key ] ?? '' ); ?>" />
										</label>
									</p>
								<?php endforeach; ?>
								<p><small><?php esc_html_e( 'GF field ID değerlerini girin (ör. 1,2,3).', 'ddyas' ); ?></small></p>
							</td>
						</tr>
				</table>

				<h2><?php esc_html_e( 'SMS OTP', 'ddyas' ); ?></h2>
				<p><?php esc_html_e( 'OTP gönder/doğrula işlemleri admin-post endpointleri üzerinden Bundle 2E akışında kullanılabilir.', 'ddyas' ); ?></p>


				<h2><?php esc_html_e( 'Sistem Durumu', 'ddyas' ); ?></h2>
				<p><?php echo esc_html( 'DB Versiyon: ' . get_option( 'ddyas_db_version', '0.0.0' ) ); ?></p>

				<?php submit_button( __( 'Kaydet', 'ddyas' ) ); ?>
			</form>
		</div>
		<?php
	}

	public function handle_save() {
		if ( ! current_user_can( 'ddyas_manage_settings' ) ) {
			wp_die( esc_html__( 'Bu işlem için yetkiniz yok.', 'ddyas' ) );
		}

		check_admin_referer( 'ddyas_save_settings' );

		$settings = array(
			'application_prefix' => isset( $_POST['application_prefix'] ) ? sanitize_text_field( wp_unslash( $_POST['application_prefix'] ) ) : 'UY',
			'default_country'    => isset( $_POST['default_country'] ) ? sanitize_text_field( wp_unslash( $_POST['default_country'] ) ) : 'Türkiye',
		);

		update_option( 'ddyas_settings', $settings );

		$field_mapping = array();
		if ( isset( $_POST['gf_map'] ) && is_array( $_POST['gf_map'] ) ) {
			foreach ( wp_unslash( $_POST['gf_map'] ) as $key => $value ) {
				$field_mapping[ sanitize_key( $key ) ] = sanitize_text_field( $value );
			}
		}

		$this->gf_service->save_settings(
			array(
				'enabled'       => isset( $_POST['gf_enabled'] ) ? 1 : 0,
				'form_id'       => isset( $_POST['gf_form_id'] ) ? sanitize_text_field( wp_unslash( $_POST['gf_form_id'] ) ) : '',
				'field_mapping' => $field_mapping,
			)
		);

		wp_safe_redirect( add_query_arg( array( 'page' => 'ddyas_settings', 'saved' => 1 ), admin_url( 'admin.php' ) ) );
		exit;
	}
}
