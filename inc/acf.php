<?php
/**
 * Bootstraps ACF: options page, field groups, and auto-loaded ACF definitions.
 *
 * @package stheme
 */

// Load the Composer autoloader for the ACF field group composer.
require_once stheme_THEME_PATH . '/vendor/autoload.php';

// Register Theme Options parent page.
add_action(
	'acf/init',
	function () {
		if ( function_exists( 'acf_add_options_page' ) ) {
			acf_add_options_page(
				array(
					'page_title' => 'Theme Options',
					'menu_title' => 'Theme Options',
					'menu_slug'  => 'theme-options',
					'capability' => 'edit_theme_options',
					'redirect'   => true,
				)
			);
		}
	}
);

// Blocks — auto-load all files in inc/acf/blocks/.
foreach ( glob( stheme_THEME_PATH . '/inc/acf/blocks/*.php' ) as $stheme_file ) {
	require $stheme_file;
}

// Templates — auto-load all files in inc/acf/templates/.
foreach ( glob( stheme_THEME_PATH . '/inc/acf/templates/*.php' ) as $stheme_file ) {
	require $stheme_file;
}

// Post Types — auto-load all files in inc/acf/post-types/.
foreach ( glob( stheme_THEME_PATH . '/inc/acf/post-types/*.php' ) as $stheme_file ) {
	require $stheme_file;
}

// Options — auto-load all files in inc/acf/options/.
foreach ( glob( stheme_THEME_PATH . '/inc/acf/options/*.php' ) as $stheme_file ) {
	require $stheme_file;
}

// Block Settings — auto-load all files in inc/acf/block-settings/.
foreach ( glob( stheme_THEME_PATH . '/inc/acf/block-settings/*.php' ) as $stheme_file ) {
	require $stheme_file;
}
