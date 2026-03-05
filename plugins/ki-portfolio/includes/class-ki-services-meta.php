<?php
/**
 * Services Meta Boxes
 *
 * @package konvertti
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class KI_Services_Meta
 */
class KI_Services_Meta {

	/**
	 * Initialize hooks.
	 */
	public function init(): void {
		add_action( 'add_meta_boxes', array( $this, 'register_meta_box' ) );
		add_action( 'save_post', array( $this, 'save_meta' ) );
	}

	/**
	 * Register meta boxes.
	 */
	public function register_meta_box(): void {
		add_meta_box(
				'ki_service_url',
				__( 'Service URL', 'konvertti' ),
				array( $this, 'render_meta_box' ),
				'service',
				'normal',
				'high'
		);
	}

	/**
	 * Render meta box.
	 *
	 * @param WP_Post $post Post object.
	 */
	public function render_meta_box( WP_Post $post ): void {

		wp_nonce_field( 'ki_service_save_meta', 'ki_service_meta_nonce' );

		$url = get_post_meta( $post->ID, '_ki_service_url', true );
		?>

		<p>
			<label for="ki_service_url">
				<strong><?php esc_html_e( 'Service Link', 'konvertti' ); ?></strong>
			</label><br>
			<input
					type="text"
					id="ki_service_url"
					name="ki_service_url"
					value="<?php echo esc_url( $url ); ?>"
					class="widefat"
			>
		</p>

		<?php
	}

	/**
	 * Save meta box data.
	 *
	 * @param int $post_id Post ID.
	 */
	public function save_meta( int $post_id ): void {

		if ( ! isset( $_POST['ki_service_meta_nonce'] ) ) {
			return;
		}

		if ( ! wp_verify_nonce(
				sanitize_text_field( wp_unslash( $_POST['ki_service_meta_nonce'] ) ),
				'ki_service_save_meta'
		) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( 'service' !== get_post_type( $post_id ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$url = isset( $_POST['ki_service_url'] )
				? esc_url_raw( wp_unslash( $_POST['ki_service_url'] ) )
				: '';

		update_post_meta( $post_id, '_ki_service_url', $url );
	}
}
