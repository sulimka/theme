<?php
/**
 * Image + Text block ACF field definitions.
 *
 * @package stheme
 */

/**
 * Returns the ACF field definitions for the Image + Text block.
 *
 * @return array The block's ACF field definitions.
 */
function stheme_acf_fields_image_text(): array {
	return stheme_block_fields(
		array(
			array(
				'label'         => 'Image Position',
				'name'          => 'image-text-image-position',
				'type'          => 'button_group',
				'choices'       => array(
					'left'  => '<span class="dashicons dashicons-align-pull-left"></span>',
					'right' => '<span class="dashicons dashicons-align-pull-right"></span>',
				),
				'default_value' => 'left',
				'return_format' => 'value',
				'required'      => 0,
				'wrapper'       => array( 'width' => '50' ),
			),
			array(
				'label'         => 'Image',
				'name'          => 'image-text-image',
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'required'      => 0,
				'wrapper'       => array( 'width' => '50' ),
			),
			array(
				'label'        => 'Text',
				'name'         => 'image-text-text',
				'type'         => 'wysiwyg',
				'tabs'         => 'all',
				'toolbar'      => 'full',
				'media_upload' => 1,
				'required'     => 0,
			),
		),
		array( 'id', 'spacings', 'background', 'classes', 'visibility' )
	);
}
