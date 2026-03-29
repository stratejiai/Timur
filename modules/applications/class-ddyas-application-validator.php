<?php
/**
 * Application validator.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Application_Validator {
	const STATUSES = DDYAS_Constants::APPLICATION_STATUSES;
	const APPLICATION_TYPES = DDYAS_Constants::APPLICATION_TYPES;
	const SOURCE_CHANNELS = DDYAS_Constants::SOURCE_CHANNELS;
	const MEMBERSHIP_CATEGORIES = DDYAS_Constants::MEMBERSHIP_CATEGORIES;

	/**
	 * Validate application payload.
	 *
	 * @param array $data Input data.
	 * @return array<string,string>
	 */
	public function validate( $data ) {
		$errors = array();

		if ( empty( $data['first_name'] ) ) {
			$errors['first_name'] = __( 'Ad alanı zorunludur.', 'ddyas' );
		}

		if ( empty( $data['last_name'] ) ) {
			$errors['last_name'] = __( 'Soyad alanı zorunludur.', 'ddyas' );
		}

		if ( empty( $data['phone'] ) && empty( $data['email'] ) ) {
			$errors['contact'] = __( 'Telefon veya e-posta alanlarından en az biri zorunludur.', 'ddyas' );
		}

		if ( ! empty( $data['email'] ) && ! is_email( $data['email'] ) ) {
			$errors['email'] = __( 'E-posta formatı hatalı.', 'ddyas' );
		}

		if ( ! empty( $data['national_id'] ) && ! preg_match( '/^[0-9]{11}$/', $data['national_id'] ) ) {
			$errors['national_id'] = __( 'TCKN sadece 11 haneli rakamlardan oluşmalıdır.', 'ddyas' );
		}

		if ( ! in_array( $data['status'], self::STATUSES, true ) ) {
			$errors['status'] = __( 'Durum değeri geçersiz.', 'ddyas' );
		}

		if ( ! in_array( $data['application_type'], self::APPLICATION_TYPES, true ) ) {
			$errors['application_type'] = __( 'Başvuru türü geçersiz.', 'ddyas' );
		}

		if ( ! in_array( $data['source_channel'], self::SOURCE_CHANNELS, true ) ) {
			$errors['source_channel'] = __( 'Kaynak kanal geçersiz.', 'ddyas' );
		}

		if ( ! empty( $data['membership_category'] ) && ! in_array( $data['membership_category'], self::MEMBERSHIP_CATEGORIES, true ) ) {
			$errors['membership_category'] = __( 'Üyelik kategorisi geçersiz.', 'ddyas' );
		}

		return $errors;
	}
}
