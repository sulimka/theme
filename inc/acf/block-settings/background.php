<?php
/**
 * Block setting: background and text color.
 *
 * @package stheme
 */

/**
 * Setting: background — background/text color, output as --section-bg/--section-text CSS vars.
 *
 * @return array The ACF field definitions for the background setting.
 */
function stheme_block_setting_background_fields(): array {
	return array(
		array(
			'label'          => 'Background Color',
			'name'           => '_bg',
			'type'           => 'color_picker',
			'enable_opacity' => 1,
			'wrapper'        => array( 'width' => '50' ),
			'instructions'   => 'Optional. Sets the section background.',
		),
		array(
			'label'          => 'Text Color',
			'name'           => '_text_color',
			'type'           => 'color_picker',
			'enable_opacity' => 1,
			'wrapper'        => array( 'width' => '50' ),
			'instructions'   => 'Optional. Sets the section text color.',
		),
	);
}

/**
 * Builds the inline style CSS variables for the block background.
 *
 * @param array $args The block settings values.
 * @return array An array with a 'styles' key holding CSS custom properties.
 */
function stheme_block_setting_background_attrs( $args ): array {
	$styles = array();

	$bg   = stheme_block_setting_value( $args, '_bg' );
	$text = stheme_block_setting_value( $args, '_text_color' );

	if ( is_string( $bg ) && '' !== $bg ) {
		$styles[] = '--section-bg: ' . esc_attr( $bg );
	}
	if ( is_string( $text ) && '' !== $text ) {
		$styles[] = '--section-text: ' . esc_attr( $text );
	}

	return array( 'styles' => $styles );
}
