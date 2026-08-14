<?php
/**
 * Registers theme support features.
 *
 * @package stheme
 */

/**
 * Adds theme support for core WordPress features.
 *
 * @return void
 */
function stheme_supports() {

	// WordPress support.
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'menus' );
}

add_action( 'after_setup_theme', 'stheme_supports' );
