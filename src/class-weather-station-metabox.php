<?php
/**
 * Weather Station Metabox Class.
 *
 * @package Meloniq\WebnorthOpenStreetMap
 */

namespace Meloniq\WebnorthOpenStreetMap;

use WP_Post;

/**
 * Class Weather Station Metabox.
 */
class Weather_Station_Metabox {

	/**
	 * Constructor.
	 *
	 * @return void
	 */
	public function __construct() {
		add_action( 'add_meta_boxes_weather_station', array( $this, 'add_meta_boxes' ) );
		add_action( 'save_post', array( $this, 'save_metabox' ), 10, 2 );
	}

	/**
	 * Add meta boxes.
	 *
	 * @return void
	 */
	public function add_meta_boxes() {
		// coordinates.
		add_meta_box( 'coordinates', __( 'Coordinates', 'webnorth-openstreetmap' ), array( $this, 'render_metabox' ), 'weather_station', 'normal', 'high' );
	}

	/**
	 * Meta box: Coordinates.
	 *
	 * @param WP_Post $post Post object.
	 *
	 * @return void
	 */
	public function render_metabox( WP_Post $post ): void {
		$latitude  = get_post_meta( $post->ID, 'latitude', true );
		$longitude = get_post_meta( $post->ID, 'longitude', true );
		?>
		<p>
			<label for="latitude"><?php esc_html_e( 'Latitude:', 'webnorth-openstreetmap' ); ?></label>
			<input type="text" id="latitude" name="latitude" value="<?php echo esc_attr( $latitude ); ?>" />
		</p>
		<p>
			<label for="longitude"><?php esc_html_e( 'Longitude:', 'webnorth-openstreetmap' ); ?></label>
			<input type="text" id="longitude" name="longitude" value="<?php echo esc_attr( $longitude ); ?>" />
		</p>
		<?php
		// Add a nonce field for security.
		wp_nonce_field( 'coordinates_nonce_action', 'coordinates_nonce' );
	}

	/**
	 * Handles saving the meta box.
	 *
	 * @param int $post_id Post ID.
	 *
	 * @return void
	 */
	public function save_metabox( $post_id ) {
		$nonce_name = isset( $_POST['coordinates_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['coordinates_nonce'] ) ) : '';

		// Check if nonce is valid.
		if ( ! wp_verify_nonce( $nonce_name, 'coordinates_nonce_action' ) ) {
			return;
		}

		// Check if user has permissions to save data.
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Check if not an autosave.
		if ( wp_is_post_autosave( $post_id ) ) {
			return;
		}

		// Check if not a revision.
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}

		$latitude  = isset( $_POST['latitude'] ) ? sanitize_text_field( wp_unslash( $_POST['latitude'] ) ) : '';
		$longitude = isset( $_POST['longitude'] ) ? sanitize_text_field( wp_unslash( $_POST['longitude'] ) ) : '';

		update_post_meta( $post_id, 'latitude', $latitude );
		update_post_meta( $post_id, 'longitude', $longitude );
	}
}
