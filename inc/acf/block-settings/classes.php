<?php
/**
 * Block setting: extra CSS classes appended to the section.
 *
 * @package stheme
 */

/**
 * Setting: classes — extra CSS classes appended to the section.
 *
 * @return array The ACF field definitions for the classes setting.
 */
function stheme_block_setting_classes_fields(): array {
	return array(
		array(
			'label'        => 'Extra CSS Classes',
			'name'         => '_classes',
			'type'         => 'text',
			'instructions' => 'Optional. Space-separated class names.',
		),
	);
}

/**
 * Builds the classes attribute array for the block wrapper.
 *
 * @param array $args The block settings values.
 * @return array An array with a 'classes' key holding sanitized class names.
 */
function stheme_block_setting_classes_attrs( $args ): array {
	$classes = array();

	$extra = stheme_block_setting_value( $args, '_classes' );
	if ( is_string( $extra ) && '' !== $extra ) {
		foreach ( preg_split( '/\s+/', trim( $extra ) ) as $class ) {
			$class = sanitize_html_class( $class );
			if ( '' !== $class ) {
				$classes[] = $class;
			}
		}
	}

	return array( 'classes' => $classes );
}
