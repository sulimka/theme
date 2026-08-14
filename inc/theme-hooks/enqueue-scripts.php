<?php
/**
 * Enqueues theme styles and scripts.
 *
 * @package stheme
 */

/**
 * Enqueues theme styles.
 *
 * @return void
 */
function stheme_enqueue_styles() {
	$style_version = filemtime( stheme_THEME_PATH . '/dist/css/main.min.css' );
	wp_enqueue_style( 'main-style', stheme_THEME_URI . '/dist/css/main.min.css', array(), $style_version, 'all' );
}
add_action( 'wp_enqueue_scripts', 'stheme_enqueue_styles', 999999 );


/**
 * Enqueues theme scripts and localizes data.
 *
 * @return void
 */
function stheme_enqueue_js() {
	$script_version = filemtime( stheme_THEME_PATH . '/dist/main.min.js' );
	wp_enqueue_script( 'main-script', stheme_THEME_URI . '/dist/main.min.js', array(), $script_version, true );

	// Passing PHP variables to JavaScript.
	wp_localize_script(
		'main-script',
		'site',
		array(
			'ajax_url'   => admin_url( 'admin-ajax.php' ),
			'ajax_nonce' => wp_create_nonce( 'secure_nonce_name' ),
			'site_url'   => get_site_url(),
			'theme_url'  => get_template_directory_uri(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'stheme_enqueue_js' );
