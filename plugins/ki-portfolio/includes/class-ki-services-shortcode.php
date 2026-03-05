<?php
/**
 * Services Shortcode
 *
 * @package konvertti
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class KI_Services_Shortcode
 */
class KI_Services_Shortcode {
	private $context;

	/**
	 * Constructor.
	 *
	 * @param array $context Plugin context.
	 */
	public function __construct( array $context ) {
		$this->context = $context;
	}

	/**
	 * Initialize hooks.
	 *
	 * @return void
	 */
	public function init(): void {
		add_shortcode( 'ki_services', array( $this, 'services_shortcode' ) );
	}

	/**
	 * Render shortcode output.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function services_shortcode( array $atts ): string {
		$services_style_path = 'assets/css/services.css';
		wp_enqueue_style(
			'services-style',
			plugin_dir_url( __DIR__ ) . $services_style_path,
			array(),
			filemtime( plugin_dir_path( __DIR__ ) . $services_style_path )
		);

		$services_script_path = 'assets/js/services.js';
		wp_enqueue_script(
			'services-script',
			plugin_dir_url( __DIR__ ) . $services_script_path,
			array(),
			filemtime( plugin_dir_path( __DIR__ ) . $services_script_path ),
			true
		);

		$atts = shortcode_atts(
			array(
				'posts_per_page' => 15,
			),
			$atts,
			'ki_services'
		);

		$args = array(
			'post_type'      => 'service',
			'post_status'    => 'publish',
			'posts_per_page' => (int) $atts['posts_per_page'],
		);

		$query = new WP_Query( $args );

		$services_data = array();

		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$services_data[] = array(
					'post_id' => get_the_ID(),
					'url'     => get_post_meta( get_the_ID(), '_ki_project_url', true ),
				);
			}
			wp_reset_postdata();
		}

		return ca_get_template_part(
			__DIR__,
			'services-template',
			array(
				'services' => $services_data
			)
		);
	}
}
