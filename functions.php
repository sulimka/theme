<?php
/**
 * Theme bootstrap: defines constants and loads inc/ modules.
 *
 * @package stheme
 */

if ( ! defined( 'stheme_THEME_VERSION' ) ) {
	define( 'stheme_THEME_VERSION', '1.0.0' );
}

if ( ! defined( 'stheme_THEME_PATH' ) ) {
	define( 'stheme_THEME_PATH', get_stylesheet_directory() );
}

if ( ! defined( 'stheme_THEME_URI' ) ) {
	define( 'stheme_THEME_URI', get_stylesheet_directory_uri() );
}

require stheme_THEME_PATH . '/inc/acf.php';
require stheme_THEME_PATH . '/inc/helpers.php';
require stheme_THEME_PATH . '/inc/shortcodes.php';
require stheme_THEME_PATH . '/inc/ajax.php';
require stheme_THEME_PATH . '/inc/post-types.php';
require stheme_THEME_PATH . '/inc/taxonomies.php';
require stheme_THEME_PATH . '/inc/theme-hooks.php';
