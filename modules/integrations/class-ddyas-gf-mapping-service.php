<?php
/**
 * Gravity Forms mapping settings and integration service.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_GF_Mapping_Service {
	/**
	 * Boot integration hooks.
	 */
	public function boot() {
		add_action( 'gform_after_submission', array( $this, 'handle_submission' ), 20, 2 );
	}

	/**
	 * Get settings.
	 *
	 * @return array
	 */
	public function get_settings() {
		$defaults = array(
			'enabled'       => 0,
			'form_id'       => '',
			'field_mapping' => array(),
		);

		$settings = get_option( 'ddyas_gf_mapping_settings', array() );
		if ( ! is_array( $settings ) ) {
			$settings = array();
		}

		$settings = wp_parse_args( $settings, $defaults );

		$field_mapping = array();
		if ( is_array( $settings['field_mapping'] ) ) {
			foreach ( $settings['field_mapping'] as $key => $value ) {
				$field_mapping[ sanitize_key( (string) $key ) ] = sanitize_text_field( (string) $value );
			}
		}

		$settings['enabled']       = empty( $settings['enabled'] ) ? 0 : 1;
		$settings['form_id']       = sanitize_text_field( (string) $settings['form_id'] );
		$settings['field_mapping'] = $field_mapping;

		return $settings;
	}

	/**
	 * Save settings.
	 *
	 * @param array $settings Settings.
	 */
	public function save_settings( $settings ) {
		$field_mapping = array();
		if ( isset( $settings['field_mapping'] ) && is_array( $settings['field_mapping'] ) ) {
			foreach ( $settings['field_mapping'] as $key => $value ) {
				$field_mapping[ sanitize_key( (string) $key ) ] = sanitize_text_field( (string) $value );
			}
		}

		$clean = array(
			'enabled'       => empty( $settings['enabled'] ) ? 0 : 1,
			'form_id'       => sanitize_text_field( (string) ( $settings['form_id'] ?? '' ) ),
			'field_mapping' => $field_mapping,
		);

		update_option( 'ddyas_gf_mapping_settings', $clean );
	}

	/**
	 * Handle GF submission and create application.
	 *
	 * @param array $entry Entry.
	 * @param array $form Form.
	 */
	public function handle_submission( $entry, $form ) {
		$settings = $this->get_settings();
		if ( empty( $settings['enabled'] ) ) {
			return;
		}

		if ( ! empty( $settings['form_id'] ) && (string) $settings['form_id'] !== (string) $form['id'] ) {
			return;
		}

		$entry_id = isset( $entry['id'] ) ? absint( $entry['id'] ) : 0;
		if ( $entry_id <= 0 ) {
			return;
		}

		$processed = get_option( 'ddyas_gf_processed_entries', array() );
		if ( ! is_array( $processed ) ) {
			$processed = array();
		}
		$lock_key = 'ddyas_gf_entry_' . $entry_id;
		if ( in_array( $entry_id, $processed, true ) || get_transient( $lock_key ) ) {
			return;
		}
		set_transient( $lock_key, 1, 5 * MINUTE_IN_SECONDS );

		$payload = $this->map_entry_to_application_payload( $entry );
		if ( empty( $payload['first_name'] ) || empty( $payload['last_name'] ) ) {
			delete_transient( $lock_key );
			return;
		}

		global $wpdb;
		$table = $wpdb->prefix . 'ddyas_applications';
		$now   = current_time( 'mysql' );

		$inserted = $wpdb->insert(
			$table,
			array_merge(
				$payload,
				array(
					'application_no' => '',
					'created_by'     => 0,
					'updated_by'     => 0,
					'created_at'     => $now,
					'updated_at'     => $now,
				)
			)
		);
		if ( false === $inserted ) {
			delete_transient( $lock_key );
			return;
		}

		$application_id = (int) $wpdb->insert_id;
		if ( $application_id > 0 ) {
			$number = sprintf( 'UY-%s-%06d', gmdate( 'Y' ), $application_id );
			$wpdb->update( $table, array( 'application_no' => $number ), array( 'id' => $application_id ), array( '%s' ), array( '%d' ) );
			do_action( 'ddyas_application_created', $application_id, $payload );
			$processed[] = $entry_id;
			$processed   = array_slice( array_unique( array_map( 'absint', $processed ) ), -500 );
			update_option( 'ddyas_gf_processed_entries', $processed );
			set_transient( $lock_key, 1, DAY_IN_SECONDS );
		}
	}

	/**
	 * Map entry fields.
	 *
	 * @param array $entry Entry data.
	 * @return array
	 */
	public function map_entry_to_application_payload( $entry ) {
		$settings = $this->get_settings();
		$map      = isset( $settings['field_mapping'] ) ? $settings['field_mapping'] : array();

		$get = static function( $key ) use ( $entry, $map ) {
			$field = isset( $map[ $key ] ) ? $map[ $key ] : '';
			if ( '' === $field || ! isset( $entry[ $field ] ) ) {
				return '';
			}
			return sanitize_text_field( $entry[ $field ] );
		};

		return array(
			'application_type'              => 'digital',
			'membership_category'           => $get( 'membership_category' ),
			'status'                        => 'submitted',
			'first_name'                    => $get( 'first_name' ),
			'last_name'                     => $get( 'last_name' ),
			'national_id'                   => $get( 'national_id' ),
			'birth_date'                    => $get( 'birth_date' ),
			'father_name'                   => $get( 'father_name' ),
			'mother_name'                   => $get( 'mother_name' ),
			'profession'                    => $get( 'profession' ),
			'education_level'               => $get( 'education_level' ),
			'phone'                         => $get( 'phone' ),
			'email'                         => sanitize_email( $get( 'email' ) ),
			'address_line'                  => $get( 'address_line' ),
			'district'                      => $get( 'district' ),
			'city'                          => $get( 'city' ),
			'country'                       => $get( 'country' ) ? $get( 'country' ) : 'Türkiye',
			'kvkk_approved'                 => 1,
			'charter_approved'              => 1,
			'accuracy_declaration_approved' => 1,
			'sms_verified'                  => 0,
			'sms_verified_at'               => null,
			'source_channel'                => 'web',
			'notes'                         => __( 'Gravity Forms entegrasyonu ile oluşturuldu.', 'ddyas' ),
		);
	}
}
