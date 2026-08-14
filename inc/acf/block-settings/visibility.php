<?php
/**
 * Block setting: per-breakpoint visibility toggles.
 *
 * @package stheme
 */

/**
 * Setting: visibility — per-breakpoint hide toggles, output as .is-hidden-* utility classes.
 *
 * @return array The ACF field definitions for the visibility setting.
 */
function stheme_block_setting_visibility_fields(): array {
	return array(
		array(
			'label'   => 'Hide on Desktop',
			'name'    => '_hide_desktop',
			'type'    => 'true_false',
			'ui'      => 1,
			'wrapper' => array( 'width' => '33' ),
		),
		array(
			'label'   => 'Hide on Tablet',
			'name'    => '_hide_tablet',
			'type'    => 'true_false',
			'ui'      => 1,
			'wrapper' => array( 'width' => '33' ),
		),
		array(
			'label'   => 'Hide on Mobile',
			'name'    => '_hide_mobile',
			'type'    => 'true_false',
			'ui'      => 1,
			'wrapper' => array( 'width' => '34' ),
		),
	);
}

/**
 * Builds the visibility utility class array for the block wrapper.
 *
 * @param array $args The block settings values.
 * @return array An array with a 'classes' key holding hide utility classes.
 */
function stheme_block_setting_visibility_attrs( $args ): array {
	$classes = array();

	$visibility_map = array(
		'_hide_desktop' => 'is-hidden-desktop',
		'_hide_tablet'  => 'is-hidden-tablet',
		'_hide_mobile'  => 'is-hidden-mobile',
	);
	foreach ( $visibility_map as $field => $class ) {
		if ( stheme_block_setting_value( $args, $field ) ) {
			$classes[] = $class;
		}
	}

	return array( 'classes' => $classes );
}
