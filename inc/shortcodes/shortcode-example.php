<?php
/**
 * Example shortcode scaffold. Replace with your own shortcode logic.
 *
 * @package stheme
 */

/**
 * Example shortcode callback. Replace with your own shortcode logic.
 *
 * @param array $atts The shortcode attributes.
 * @return string The rendered shortcode markup.
 */
function stheme_shortcode_example_callback( $atts ) {
	$params = shortcode_atts(
		array(
			'option' => true,
		),
		$atts
	);

	ob_start();

	$html = ob_get_clean();

	return $html;
}

add_shortcode( 'shortcode_example', 'stheme_shortcode_example_callback' );
