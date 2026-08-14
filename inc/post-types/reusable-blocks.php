<?php
/**
 * Registers the reusable-blocks custom post type.
 *
 * @package stheme
 */

add_action(
	'init',
	function (): void {
		$labels = array(
			'name'                  => _x( 'Reusable Blocks', 'Component Post Type', 'stheme' ),
			'singular_name'         => _x( 'Reusable Blocks', 'Component Post Type', 'stheme' ),
			'menu_name'             => _x( 'Reusable Blocks', 'Component Post Type', 'stheme' ),
			'name_admin_bar'        => __( 'Reusable Blocks', 'stheme' ),
			'archives'              => __( 'Reusable Block Archives', 'stheme' ),
			'attributes'            => __( 'Reusable Block Attributes', 'stheme' ),
			'parent_item_colon'     => __( 'Parent Reusable Block:', 'stheme' ),
			'all_items'             => __( 'All Reusable Blocks', 'stheme' ),
			'add_new_item'          => __( 'Add New Reusable Blocks', 'stheme' ),
			'new_item'              => __( 'New Reusable Blocks', 'stheme' ),
			'edit_item'             => __( 'Edit Reusable Blocks', 'stheme' ),
			'update_item'           => __( 'Update Reusable Blocks', 'stheme' ),
			'view_item'             => __( 'View Reusable Blocks', 'stheme' ),
			'view_items'            => __( 'View Reusable Blocks', 'stheme' ),
			'search_items'          => __( 'Search Reusable Blocks', 'stheme' ),
			'not_found'             => __( 'No reusable blocks found', 'stheme' ),
			'not_found_in_trash'    => __( 'No reusable blocks found in Trash', 'stheme' ),
			'items_list'            => __( 'Reusable blocks list', 'stheme' ),
			'items_list_navigation' => __( 'Reusable blocks list navigation', 'stheme' ),
			'filter_items_list'     => __( 'Filter reusable blocks list', 'stheme' ),
		);

		$args = array(
			'labels'              => $labels,
			'supports'            => array( 'title' ),
			'hierarchical'        => false,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 5,
			'menu_icon'           => 'dashicons-controls-repeat',
			'show_in_admin_bar'   => true,
			'show_in_nav_menus'   => false,
			'can_export'          => true,
			'has_archive'         => false,
			'exclude_from_search' => true,
			'capability_type'     => 'page',
			'rewrite'             => false,
		);

		register_post_type( 'reusable-blocks', $args );
	}
);
