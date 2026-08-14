<?php
/**
 * Registers the ACF field group for the popups post type.
 *
 * @package stheme
 */

use ACFComposer\ACFComposer;

add_action(
	'acf/init',
	function () {
		ACFComposer::registerFieldGroup(
			array(
				'name'     => 'popup',
				'title'    => 'Popup',
				'fields'   => array(
					array(
						'label'        => 'Popup ID',
						'name'         => 'popup-id',
						'type'         => 'text',
						'instructions' => 'Used to open this popup from a link, e.g. &lt;a href="#your-id"&gt;. Use lowercase letters, numbers and dashes only.',
						'required'     => 1,
						'wrapper'      => array( 'width' => '50' ),
					),
					array(
						'label'        => 'Auto-open delay (seconds)',
						'name'         => 'autoopen',
						'type'         => 'number',
						'instructions' => 'Leave empty to disable. Opens automatically once per visitor after this many seconds.',
						'min'          => 0,
						'wrapper'      => array( 'width' => '50' ),
					),
					array(
						'label'        => 'Content',
						'name'         => 'content',
						'type'         => 'wysiwyg',
						'media_upload' => 0,
					),
					array(
						'label'        => 'Form Shortcode',
						'name'         => 'form-shortcode',
						'type'         => 'text',
						'instructions' => 'Optional. Paste a form shortcode (CF7, Gravity Forms, etc.).',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'popups',
						),
					),
				),
			)
		);
	}
);
