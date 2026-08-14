<?php
/**
 * Testimonials block ACF field definitions.
 *
 * @package stheme
 */

/**
 * Returns the ACF field definitions for the Testimonials block.
 *
 * @return array The block's ACF field definitions.
 */
function stheme_acf_fields_testimonials(): array {
	return stheme_block_fields(
		array(
			array(
				'label'    => 'Title',
				'name'     => 'testimonials-title',
				'type'     => 'text',
				'required' => 0,
			),
			array(
				'label'    => 'Subtitle',
				'name'     => 'testimonials-subtitle',
				'type'     => 'textarea',
				'rows'     => 3,
				'required' => 0,
			),
			array(
				'label'         => 'Button',
				'name'          => 'testimonials-button',
				'type'          => 'link',
				'return_format' => 'array',
				'required'      => 0,
			),
		),
		array( 'id', 'spacings', 'background', 'classes', 'visibility' )
	);
}
