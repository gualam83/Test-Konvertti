<?php
/**
 * Class KI_Services
 *
 * Handles Services Custom Post Type registration.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class KI_Services {

	public function init(): void {
		add_action( 'init', array( $this, 'register_post_type' ) );
	}

	public function register_post_type(): void {

		$labels = array(
			'name'          => __( 'Services', 'konvertti' ),
			'singular_name' => __( 'Service', 'konvertti' ),
			'menu_name'     => __( 'Services', 'konvertti' ),
			'add_new_item'  => __( 'Add New Service', 'konvertti' ),
			'edit_item'     => __( 'Edit Service', 'konvertti' ),
		);

		$args = array(
			'labels'       => $labels,
			'public'       => true,
			'menu_icon'    => 'dashicons-admin-tools',
			'supports'     => array( 'title', 'thumbnail' ),
			'has_archive'  => false,
			'show_in_rest' => true,
		);

		register_post_type( 'service', $args );
	}
}
