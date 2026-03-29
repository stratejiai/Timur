<?php
use PHPUnit\Framework\TestCase;

final class GfMappingServiceTest extends TestCase {
	protected function setUp(): void {
		parent::setUp();
		$GLOBALS['ddyas_test_options'] = array();
	}

	public function test_get_settings_normalizes_invalid_data() {
		$GLOBALS['ddyas_test_options']['ddyas_gf_mapping_settings'] = 'invalid';
		$service = new class() extends DDYAS_GF_Mapping_Service {
			public function get_settings() {
				return parent::get_settings();
			}
		};

		$settings = $service->get_settings();

		$this->assertIsArray( $settings );
		$this->assertArrayHasKey( 'enabled', $settings );
		$this->assertArrayHasKey( 'form_id', $settings );
		$this->assertArrayHasKey( 'field_mapping', $settings );
		$this->assertIsArray( $settings['field_mapping'] );
	}

	public function test_save_settings_sanitizes_mapping() {
		$service = new DDYAS_GF_Mapping_Service();
		$service->save_settings(
			array(
				'enabled'       => 1,
				'form_id'       => ' 55 ',
				'field_mapping' => array(
					'FIRST Name' => ' 1 ',
					'email'      => ' 3 ',
				),
			)
		);

		$saved = get_option( 'ddyas_gf_mapping_settings', array() );
		$this->assertSame( 1, $saved['enabled'] );
		$this->assertSame( '55', $saved['form_id'] );
		$this->assertArrayHasKey( 'firstname', $saved['field_mapping'] );
		$this->assertSame( '1', $saved['field_mapping']['firstname'] );
		$this->assertSame( '3', $saved['field_mapping']['email'] );
	}

	public function test_maps_entry_with_mapping_config() {
		$service = new class() extends DDYAS_GF_Mapping_Service {
			public function get_settings() {
				return array(
					'enabled' => 1,
					'form_id' => '1',
					'field_mapping' => array(
						'first_name' => '1',
						'last_name' => '2',
						'email' => '3',
					),
				);
			}
		};

		$payload = $service->map_entry_to_application_payload(
			array(
				'1' => 'Ada',
				'2' => 'Lovelace',
				'3' => 'ada@example.com',
			)
		);

		$this->assertSame( 'Ada', $payload['first_name'] );
		$this->assertSame( 'Lovelace', $payload['last_name'] );
		$this->assertSame( 'ada@example.com', $payload['email'] );
		$this->assertSame( 'digital', $payload['application_type'] );
	}
}
