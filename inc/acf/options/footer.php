<?php
/**
 * Registers the footer ACF options sub-page and fields.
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
					'page_title'  => 'Footer',
					'menu_title'  => 'Footer',
					'menu_slug'   => 'theme-options-footer',
					'parent_slug' => 'theme-options',
					'capability'  => 'edit_theme_options',
				)
			);
		}

		ACFComposer::registerFieldGroup(
			array(
				'name'     => 'footer_options',
				'title'    => 'Footer Options',
				'fields'   => array(
					array(
						'label' => 'Footer Description',
						'name'  => 'footer-description',
						'type'  => 'textarea',
						'rows'  => 3,
					),
					array(
						'label' => 'Company Name',
						'name'  => 'footer-company-name',
						'type'  => 'text',
					),
					array(
						'label'        => 'Social Links',
						'name'         => 'social_links',
						'type'         => 'repeater',
						'layout'       => 'table',
						'button_label' => 'Add Social Link',
						'sub_fields'   => array(
							array(
								'label'   => 'Platform',
								'name'    => 'platform',
								'type'    => 'select',
								'choices' => array(
									'facebook'  => 'Facebook',
									'instagram' => 'Instagram',
									'linkedin'  => 'LinkedIn',
									'twitter'   => 'Twitter / X',
									'youtube'   => 'YouTube',
								),
							),
							array(
								'label' => 'URL',
								'name'  => 'url',
								'type'  => 'url',
							),
						),
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'options_page',
							'operator' => '==',
							'value'    => 'theme-options-footer',
						),
					),
				),
			)
		);
	}
);
