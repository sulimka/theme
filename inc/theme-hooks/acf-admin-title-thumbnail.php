<?php
/**
 * Appends the layout thumbnail to ACF flexible content layout titles.
 *
 * @package stheme
 */

add_filter( 'acf/fields/flexible_content/layout_title/name=page-blocks', 'stheme_acf_flexible_layout_title_thumbnail', 10, 3 );
add_filter( 'acf/fields/flexible_content/layout_title/name=reusable-blocks', 'stheme_acf_flexible_layout_title_thumbnail', 10, 3 );

/**
 * Appends the layout thumbnail image to the flexible content layout title.
 *
 * @param string $title  The layout title HTML.
 * @param array  $field  The flexible content field settings.
 * @param array  $layout The current layout settings.
 * @return string The layout title, optionally with a thumbnail appended.
 */
function stheme_acf_flexible_layout_title_thumbnail( $title, $field, $layout ) {
	$thumbnail = $layout['acfe_flexible_thumbnail'] ?? null;
	if ( empty( $thumbnail ) ) {
		return $title;
	}

	if ( is_numeric( $thumbnail ) ) {
		$thumbnail = wp_get_attachment_image_url( (int) $thumbnail, 'medium' );
	}

	if ( empty( $thumbnail ) ) {
		return $title;
	}

	return $title . sprintf(
		'<span class="stheme-acf-layout-title-thumb"><img src="%s" alt=""></span>',
		esc_url( $thumbnail )
	);
}
