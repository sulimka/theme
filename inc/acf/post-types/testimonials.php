<?php
/**
 * Registers the ACF field group for the testimonials post type.
 *
 * @package stheme
 */

use ACFComposer\ACFComposer;

add_action(
	'acf/init',
	function () {
		ACFComposer::registerFieldGroup(
			array(
				'name'     => 'testimonial',
				'title'    => 'Testimonial',
				'fields'   => array(
					array(
						'label' => 'Author Name',
						'name'  => 'author-name',
						'type'  => 'text',
					),
					array(
						'label' => 'Author Position',
						'name'  => 'author-position',
						'type'  => 'text',
					),
					array(
						'label'        => 'Content',
						'name'         => 'content',
						'type'         => 'wysiwyg',
						'media_upload' => 0,
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'testimonials',
						),
					),
				),
			)
		);
	}
);
