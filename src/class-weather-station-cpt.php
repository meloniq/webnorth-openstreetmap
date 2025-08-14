<?php
/**
 * Weather Station Custom Post Type Class.
 *
 * @package Meloniq\WebnorthOpenStreetMap
 */

namespace Meloniq\WebnorthOpenStreetMap;

/**
 * Class Weather Station CPT.
 */
class Weather_Station_CPT {

	/**
	 * Constructor.
	 *
	 * @return void
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register' ), 1 );
	}

	/**
	 * Register post type.
	 *
	 * @return void
	 */
	public function register(): void {
		$labels = array(
			'name'               => __( 'Weather Stations', 'webnorth-openstreetmap' ),
			'singular_name'      => __( 'Weather Station', 'webnorth-openstreetmap' ),
			'menu_name'          => __( 'Weather Stations', 'webnorth-openstreetmap' ),
			'search_items'       => __( 'Search Weather Station', 'webnorth-openstreetmap' ),
			'add_new'            => __( 'Add New', 'webnorth-openstreetmap' ),
			'add_new_item'       => __( 'Add New Weather Station', 'webnorth-openstreetmap' ),
			'edit_item'          => __( 'Edit Weather Station', 'webnorth-openstreetmap' ),
			'new_item'           => __( 'New Weather Station', 'webnorth-openstreetmap' ),
			'view_item'          => __( 'View Weather Station', 'webnorth-openstreetmap' ),
			'not_found'          => __( 'No Weather Stations found', 'webnorth-openstreetmap' ),
			'not_found_in_trash' => __( 'No Weather Stations found in Trash', 'webnorth-openstreetmap' ),
			'parent_item_colon'  => __( 'Parent Weather Station:', 'webnorth-openstreetmap' ),
		);

		$capabilities = array(
			'create_posts'       => 'edit_others_posts',
			'edit_post'          => 'edit_others_posts',
			'edit_posts'         => 'edit_others_posts',
			'edit_others_posts'  => 'edit_others_posts',
			'delete_post'        => 'edit_others_posts',
			'delete_posts'       => 'edit_others_posts',
			'read_post'          => 'edit_others_posts',
			'read_private_posts' => 'edit_others_posts',
			'publish_posts'      => 'edit_others_posts',
		);

		$show_ui = false;
		if ( current_user_can( 'edit_others_posts' ) ) {
			$show_ui = true;
		}

		$args = array(
			'labels'              => $labels,
			'description'         => __( 'List of Weather Stations.', 'webnorth-openstreetmap' ),
			'exclude_from_search' => true,
			'publicly_queryable'  => true,
			'public'              => true,
			'show_ui'             => $show_ui,
			'show_in_admin_bar'   => false,
			'show_in_menu'        => 'tools.php',
			'menu_position'       => 75,
			'hierarchical'        => false,
			'has_archive'         => true,
			'supports'            => array( 'title' ),
			'rewrite'             => array(
				'slug'       => 'weather_station',
				'with_front' => false,
				'feeds'      => false,
			),
			'query_var'           => false,
			'can_export'          => false,
			'capabilities'        => $capabilities,
			'map_meta_cap'        => false,
		);

		$args = apply_filters( 'webnorth_openstreetmap_post_type_args', $args );

		// register the post type.
		register_post_type( 'weather_station', $args );
	}
}
