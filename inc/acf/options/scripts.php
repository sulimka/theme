<?php
/**
 * Registers the custom scripts ACF options sub-page and fields.
 *
 * @package stheme
 */

use ACFComposer\ACFComposer;

add_action(
	'acf/init',
	function () {
		if ( function_exists( 'acf_add_options_sub_page' ) ) {
			acf_add_options_sub_page(
				array(
					'page_title'  => 'Scripts',
					'menu_title'  => 'Scripts',
					'menu_slug'   => 'theme-options-scripts',
					'parent_slug' => 'theme-options',
					'capability'  => 'edit_theme_options',
				)
			);
		}

		$code_field = array(
			'type'      => 'textarea',
			'rows'      => 12,
			'new_lines' => '',
			'wrapper'   => array( 'class' => 'stheme-code-field' ),
		);

		ACFComposer::registerFieldGroup(
			array(
				'name'     => 'scripts_options',
				'title'    => 'Scripts',
				'fields'   => array(
					array_merge(
						$code_field,
						array(
							'label'        => 'Header scripts',
							'name'         => 'scripts-header',
							'instructions' => 'Output inside &lt;head&gt; via wp_head.',
						)
					),
					array_merge(
						$code_field,
						array(
							'label'        => 'Body scripts - Top',
							'name'         => 'scripts-body-top',
							'instructions' => 'Output immediately after the opening &lt;body&gt; tag via wp_body_open.',
						)
					),
					array_merge(
						$code_field,
						array(
							'label'        => 'Body scripts - Bottom',
							'name'         => 'scripts-body-bottom',
							'instructions' => 'Output right before the closing &lt;/body&gt; tag.',
						)
					),
					array_merge(
						$code_field,
						array(
							'label'        => 'Footer scripts',
							'name'         => 'scripts-footer',
							'instructions' => 'Output via wp_footer.',
						)
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'options_page',
							'operator' => '==',
							'value'    => 'theme-options-scripts',
						),
					),
				),
			)
		);
	}
);
