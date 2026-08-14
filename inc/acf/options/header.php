<?php
/**
 * Registers the header ACF options sub-page and fields.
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
					'page_title'  => 'Header',
					'menu_title'  => 'Header',
					'menu_slug'   => 'theme-options-header',
					'parent_slug' => 'theme-options',
					'capability'  => 'edit_theme_options',
				)
			);
		}

		ACFComposer::registerFieldGroup(
			array(
				'name'     => 'header_options',
				'title'    => 'Header Options',
				'fields'   => array(
					array(
						'label'         => 'CTA Button',
						'name'          => 'cta-button',
						'type'          => 'link',
						'return_format' => 'array',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'options_page',
							'operator' => '==',
							'value'    => 'theme-options-header',
						),
					),
				),
			)
		);
	}
);
