<?php
/**
 * KI Services
 *
 * @package konvertti
 * @version 1.0.0
 *
 * @wordpress-plugin
 * Plugin Name: KI Services
 * Description: Custom Services manager.
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Include classes.
 */
include 'includes/helpers.php';
require_once 'includes/class-ki-services.php';
require_once 'includes/class-ki-services-shortcode.php';
require_once 'includes/class-ki-services-meta.php';

/**
 * Runs on plugin activation.
 */
function ki_services_plugin_activation(): void {

	$context = ki_services_get_context();

	$services = new KI_Services( $context );
	$services->register_post_type();

	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'ki_services_plugin_activation' );

/**
 * Init plugin.
 */
function ki_services_load(): void {
	$context = ki_services_get_context();

	$services = new KI_Services( $context );
	$services->init();

	$meta = new KI_Services_Meta();
	$meta->init();

	$shortcode = new KI_Services_Shortcode( $context );
	$shortcode->init();
}
add_action( 'plugins_loaded', 'ki_services_load' );

/**
 * Get context.
 */
function ki_services_get_context(): array {
	return array(
		'url'     => plugin_dir_url( __FILE__ ),
		'path'    => plugin_dir_path( __FILE__ ),
		'version' => get_file_data( __FILE__, [ 'Version' ] )[0],
		'theme'   => sanitize_title( get_stylesheet() ),
	);
}
