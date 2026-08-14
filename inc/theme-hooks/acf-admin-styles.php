<?php
/**
 * Enqueues the ACF admin stylesheet on ACF input screens.
 *
 * @package stheme
 */

add_action(
	'acf/input/admin_enqueue_scripts',
	function () {
		$style_path    = stheme_THEME_PATH . '/assets/css/acf-admin.css';
		$style_uri     = stheme_THEME_URI . '/assets/css/acf-admin.css';
		$style_version = file_exists( $style_path ) ? filemtime( $style_path ) : null;

		wp_enqueue_style( 'stheme-acf-admin-style', $style_uri, array(), $style_version );
	}
);
