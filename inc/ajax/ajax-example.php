<?php
/**
 * Example AJAX handler scaffold. Replace with your own AJAX logic.
 *
 * @package stheme
 */

/**
 * Example AJAX callback. Replace with your own AJAX logic.
 *
 * @return void
 */
function stheme_ajax_example_callback() {
	wp_die();
}

add_action( 'wp_ajax_ajax_example', 'stheme_ajax_example_callback' );
add_action( 'wp_ajax_nopriv_ajax_example', 'stheme_ajax_example_callback' );
