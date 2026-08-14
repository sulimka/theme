<?php
/**
 * Registers the popups custom post type.
 *
 * @package stheme
 */

add_action(
	'init',
	function (): void {
		$labels = array(
			'name'                  => _x( 'Popups', 'Post Type General Name', 'stheme' ),
			'singular_name'         => _x( 'Popup', 'Post Type Singular Name', 'stheme' ),
			'menu_name'             => __( 'Popups', 'stheme' ),
			'name_admin_bar'        => __( 'Popup', 'stheme' ),
			'archives'              => __( 'Popup Archives', 'stheme' ),
			'attributes'            => __( 'Popup Attributes', 'stheme' ),
			'parent_item_colon'     => __( 'Parent Popup:', 'stheme' ),
			'all_items'             => __( 'All Popups', 'stheme' ),
			'add_new_item'          => __( 'Add New Popup', 'stheme' ),
			'add_new'               => __( 'Add New', 'stheme' ),
			'new_item'              => __( 'New Popup', 'stheme' ),
			'edit_item'             => __( 'Edit Popup', 'stheme' ),
			'update_item'           => __( 'Update Popup', 'stheme' ),
			'view_item'             => __( 'View Popup', 'stheme' ),
			'view_items'            => __( 'View Popups', 'stheme' ),
			'search_items'          => __( 'Search Popup', 'stheme' ),
			'not_found'             => __( 'No popups found', 'stheme' ),
			'not_found_in_trash'    => __( 'No popups found in Trash', 'stheme' ),
			'items_list'            => __( 'Popups list', 'stheme' ),
			'items_list_navigation' => __( 'Popups list navigation', 'stheme' ),
			'filter_items_list'     => __( 'Filter popups list', 'stheme' ),
		);

		$args = array(
			'label'               => __( 'Popups', 'stheme' ),
			'description'         => __( 'Popup post type', 'stheme' ),
			'labels'              => $labels,
			'supports'            => array( 'title' ),
			'hierarchical'        => false,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 6,
			'menu_icon'           => 'dashicons-format-status',
			'show_in_admin_bar'   => true,
			'show_in_nav_menus'   => false,
			'can_export'          => true,
			'has_archive'         => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'capability_type'     => 'page',
			'rewrite'             => false,
		);

		register_post_type( 'popups', $args );
	}
);
