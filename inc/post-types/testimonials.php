<?php
/**
 * Registers the testimonials custom post type.
 *
 * @package stheme
 */

add_action(
	'init',
	function (): void {
		$labels = array(
			'name'                  => _x( 'Testimonials', 'Post Type General Name', 'stheme' ),
			'singular_name'         => _x( 'Testimonial', 'Post Type Singular Name', 'stheme' ),
			'menu_name'             => __( 'Testimonials', 'stheme' ),
			'name_admin_bar'        => __( 'Testimonial', 'stheme' ),
			'archives'              => __( 'Testimonial Archives', 'stheme' ),
			'attributes'            => __( 'Testimonial Attributes', 'stheme' ),
			'parent_item_colon'     => __( 'Parent Testimonial:', 'stheme' ),
			'all_items'             => __( 'All Testimonials', 'stheme' ),
			'add_new_item'          => __( 'Add New Testimonial', 'stheme' ),
			'add_new'               => __( 'Add New', 'stheme' ),
			'new_item'              => __( 'New Testimonial', 'stheme' ),
			'edit_item'             => __( 'Edit Testimonial', 'stheme' ),
			'update_item'           => __( 'Update Testimonial', 'stheme' ),
			'view_item'             => __( 'View Testimonial', 'stheme' ),
			'view_items'            => __( 'View Testimonials', 'stheme' ),
			'search_items'          => __( 'Search Testimonial', 'stheme' ),
			'not_found'             => __( 'Not found', 'stheme' ),
			'not_found_in_trash'    => __( 'Not found in Trash', 'stheme' ),
			'featured_image'        => __( 'Featured Image', 'stheme' ),
			'set_featured_image'    => __( 'Set featured image', 'stheme' ),
			'remove_featured_image' => __( 'Remove featured image', 'stheme' ),
			'use_featured_image'    => __( 'Use as featured image', 'stheme' ),
			'insert_into_item'      => __( 'Insert into Testimonial', 'stheme' ),
			'uploaded_to_this_item' => __( 'Uploaded to this Testimonial', 'stheme' ),
			'items_list'            => __( 'Testimonials list', 'stheme' ),
			'items_list_navigation' => __( 'Testimonials list navigation', 'stheme' ),
			'filter_items_list'     => __( 'Filter Testimonials list', 'stheme' ),
		);

		$args = array(
			'label'               => __( 'Testimonials', 'stheme' ),
			'description'         => __( 'Testimonial post type', 'stheme' ),
			'labels'              => $labels,
			'supports'            => array( 'title' ),
			'taxonomies'          => array(),
			'hierarchical'        => false,
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 5,
			'show_in_admin_bar'   => true,
			'show_in_nav_menus'   => true,
			'show_in_rest'        => true,
			'can_export'          => true,
			'has_archive'         => true,
			'exclude_from_search' => false,
			'publicly_queryable'  => true,
			'capability_type'     => 'post',
		);

		register_post_type( 'testimonials', $args );
	}
);
