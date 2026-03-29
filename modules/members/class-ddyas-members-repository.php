<?php
/**
 * Members repository.
 *
 * @package DDYAS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDYAS_Members_Repository {
	private $members_table;
	private $profiles_table;

	public function __construct() {
		global $wpdb;
		$this->members_table  = $wpdb->prefix . 'ddyas_members';
		$this->profiles_table = $wpdb->prefix . 'ddyas_member_profiles';
	}

	public function exists_duplicate( $national_id, $email, $phone ) {
		global $wpdb;
		$sql = $wpdb->prepare(
			"SELECT id FROM {$this->members_table} WHERE (national_id = %s AND %s <> '') OR (email = %s AND %s <> '') OR (phone = %s AND %s <> '') LIMIT 1",
			$national_id,
			$national_id,
			$email,
			$email,
			$phone,
			$phone
		);
		return (bool) $wpdb->get_var( $sql );
	}

	public function create_member( $member_data, $profile_data ) {
		global $wpdb;
		$wpdb->insert( $this->members_table, $member_data );
		$member_id = (int) $wpdb->insert_id;
		if ( $member_id > 0 ) {
			$profile_data['member_id'] = $member_id;
			$wpdb->insert( $this->profiles_table, $profile_data );
		}
		return $member_id;
	}
}
