<?php
/**
 * Registers navigation menu locations.
 *
 * @package stheme
 */

/**
 * Registers the theme's navigation menu locations.
 *
 * @return void
 */
function stheme_register_menus() {
	register_nav_menus(
		array(
			'header-menu'   => __( 'Header Menu', 'stheme' ),
			'mobile-menu'   => __( 'Mobile Menu', 'stheme' ),
			'footer-menu-1' => __( 'Footer Col 1', 'stheme' ),
			'footer-menu-2' => __( 'Footer Col 2', 'stheme' ),
			'footer-menu-3' => __( 'Footer Col 3', 'stheme' ),
		)
	);
}

add_action( 'after_setup_theme', 'stheme_register_menus' );
