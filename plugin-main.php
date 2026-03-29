<?php
/**
 * Plugin Name: Dernek Dijital Uyelik ve Aidat Yonetim Sistemi
 * Description: Bundle 1A - Basvuru yonetimi omurgasi.
 * Version: 0.1.0
 * Author: Timur
 * Text Domain: ddyas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DDYAS_PLUGIN_FILE', __FILE__ );
define( 'DDYAS_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'DDYAS_PLUGIN_VERSION', '0.1.0' );

if ( file_exists( DDYAS_PLUGIN_PATH . 'vendor/autoload.php' ) ) {
	require_once DDYAS_PLUGIN_PATH . 'vendor/autoload.php';
}

require_once DDYAS_PLUGIN_PATH . 'includes/class-ddyas-constants.php';
require_once DDYAS_PLUGIN_PATH . 'includes/class-ddyas-data-masker.php';
require_once DDYAS_PLUGIN_PATH . 'includes/class-ddyas-admin-action-guard.php';
require_once DDYAS_PLUGIN_PATH . 'includes/class-ddyas-upgrader.php';
require_once DDYAS_PLUGIN_PATH . 'includes/class-ddyas-plugin.php';
require_once DDYAS_PLUGIN_PATH . 'includes/class-ddyas-installer.php';

register_activation_hook( DDYAS_PLUGIN_FILE, array( 'DDYAS_Installer', 'activate' ) );

DDYAS_Plugin::instance()->boot();
