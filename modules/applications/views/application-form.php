<?php
/**
 * Application form view.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$submitted_errors = isset( $_GET['errors'] ) ? json_decode( wp_unslash( $_GET['errors'] ), true ) : array();
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Yeni Başvuru', 'ddyas' ); ?></h1>

	<?php if ( ! empty( $submitted_errors ) ) : ?>
		<div class="notice notice-error"><p><?php echo esc_html( implode( ' | ', $submitted_errors ) ); ?></p></div>
	<?php endif; ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'ddyas_create_application' ); ?>
		<input type="hidden" name="action" value="ddyas_create_application" />

		<table class="form-table">
			<tr><th><label for="first_name"><?php esc_html_e( 'Ad *', 'ddyas' ); ?></label></th><td><input name="first_name" id="first_name" type="text" class="regular-text" required /></td></tr>
			<tr><th><label for="last_name"><?php esc_html_e( 'Soyad *', 'ddyas' ); ?></label></th><td><input name="last_name" id="last_name" type="text" class="regular-text" required /></td></tr>
			<tr><th><label for="phone"><?php esc_html_e( 'Telefon', 'ddyas' ); ?></label></th><td><input name="phone" id="phone" type="text" class="regular-text" /></td></tr>
			<tr><th><label for="email"><?php esc_html_e( 'E-Posta', 'ddyas' ); ?></label></th><td><input name="email" id="email" type="email" class="regular-text" /></td></tr>
			<tr><th><label for="national_id"><?php esc_html_e( 'TCKN', 'ddyas' ); ?></label></th><td><input name="national_id" id="national_id" type="text" class="regular-text" /></td></tr>
			<tr><th><label for="birth_date"><?php esc_html_e( 'Doğum Tarihi', 'ddyas' ); ?></label></th><td><input name="birth_date" id="birth_date" type="date" class="regular-text" /></td></tr>
			<tr><th><label for="father_name"><?php esc_html_e( 'Baba Adı', 'ddyas' ); ?></label></th><td><input name="father_name" id="father_name" type="text" class="regular-text" /></td></tr>
			<tr><th><label for="mother_name"><?php esc_html_e( 'Anne Adı', 'ddyas' ); ?></label></th><td><input name="mother_name" id="mother_name" type="text" class="regular-text" /></td></tr>
			<tr><th><label for="profession"><?php esc_html_e( 'Meslek', 'ddyas' ); ?></label></th><td><input name="profession" id="profession" type="text" class="regular-text" /></td></tr>
			<tr><th><label for="education_level"><?php esc_html_e( 'Eğitim', 'ddyas' ); ?></label></th><td><input name="education_level" id="education_level" type="text" class="regular-text" /></td></tr>
			<tr><th><label for="application_type"><?php esc_html_e( 'Başvuru Türü *', 'ddyas' ); ?></label></th>
			<td><select name="application_type" id="application_type"><?php foreach ( DDYAS_Application_Validator::APPLICATION_TYPES as $type ) : ?><option value="<?php echo esc_attr( $type ); ?>" <?php selected( $type, 'manual' ); ?>><?php echo esc_html( $type ); ?></option><?php endforeach; ?></select></td></tr>
			<tr><th><label for="membership_category"><?php esc_html_e( 'Üyelik Kategorisi', 'ddyas' ); ?></label></th>
			<td><select name="membership_category" id="membership_category"><option value=""></option><?php foreach ( DDYAS_Application_Validator::MEMBERSHIP_CATEGORIES as $category ) : ?><option value="<?php echo esc_attr( $category ); ?>"><?php echo esc_html( $category ); ?></option><?php endforeach; ?></select></td></tr>
			<tr><th><label for="status"><?php esc_html_e( 'Durum *', 'ddyas' ); ?></label></th>
			<td><select name="status" id="status"><?php foreach ( DDYAS_Application_Validator::STATUSES as $status ) : ?><option value="<?php echo esc_attr( $status ); ?>" <?php selected( $status, 'submitted' ); ?>><?php echo esc_html( $status ); ?></option><?php endforeach; ?></select></td></tr>
			<tr><th><label for="address_line"><?php esc_html_e( 'Adres', 'ddyas' ); ?></label></th><td><textarea name="address_line" id="address_line" class="large-text" rows="3"></textarea></td></tr>
			<tr><th><label for="district"><?php esc_html_e( 'İlçe', 'ddyas' ); ?></label></th><td><input name="district" id="district" type="text" class="regular-text" /></td></tr>
			<tr><th><label for="city"><?php esc_html_e( 'İl', 'ddyas' ); ?></label></th><td><input name="city" id="city" type="text" class="regular-text" /></td></tr>
			<tr><th><label for="country"><?php esc_html_e( 'Ülke', 'ddyas' ); ?></label></th><td><input name="country" id="country" type="text" value="Türkiye" class="regular-text" /></td></tr>
			<tr><th><label for="notes"><?php esc_html_e( 'Notlar', 'ddyas' ); ?></label></th><td><textarea name="notes" id="notes" class="large-text" rows="3"></textarea></td></tr>
			<tr><th><?php esc_html_e( 'Onaylar', 'ddyas' ); ?></th><td>
				<label><input type="checkbox" name="kvkk_approved" value="1" /> <?php esc_html_e( 'KVKK onayı', 'ddyas' ); ?></label><br />
				<label><input type="checkbox" name="charter_approved" value="1" /> <?php esc_html_e( 'Tüzük kabulü', 'ddyas' ); ?></label><br />
				<label><input type="checkbox" name="accuracy_declaration_approved" value="1" /> <?php esc_html_e( 'Doğruluk beyanı', 'ddyas' ); ?></label>
			</td></tr>
		</table>

		<?php submit_button( __( 'Kaydet', 'ddyas' ) ); ?>
	</form>
</div>
