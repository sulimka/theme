<?php
/**
 * Setting: spacings — top/bottom padding chosen from a fluid scale, output as
 * --section-pt / --section-pb referencing the --space-* clamp() tokens.
 * Each token scales fluidly across breakpoints, so no per-breakpoint fields are needed.
 *
 * @package stheme
 */

/**
 * Predefined spacing sizes. Keys map to the --space-{key} CSS tokens (see _root.scss).
 *
 * @return array Map of spacing keys to human-readable labels.
 */
function stheme_block_spacing_choices(): array {
	return array(
		'none' => 'None',
		'sm'   => 'Small',
		'md'   => 'Medium',
		'lg'   => 'Large',
		'xl'   => 'Extra Large',
	);
}

/**
 * Setting: spacings — the padding-top and padding-bottom select fields.
 *
 * @return array The ACF field definitions for the spacings setting.
 */
function stheme_block_setting_spacings_fields(): array {
	$choices = stheme_block_spacing_choices();

	return array(
		array(
			'label'        => 'Padding Top',
			'name'         => '_pt',
			'type'         => 'select',
			'choices'      => $choices,
			'allow_null'   => 1,
			'ui'           => 1,
			'wrapper'      => array( 'width' => '50' ),
			'instructions' => 'Optional. Leave empty to use the block default.',
		),
		array(
			'label'        => 'Padding Bottom',
			'name'         => '_pb',
			'type'         => 'select',
			'choices'      => $choices,
			'allow_null'   => 1,
			'ui'           => 1,
			'wrapper'      => array( 'width' => '50' ),
			'instructions' => 'Optional. Leave empty to use the block default.',
		),
	);
}

/**
 * Builds the inline padding CSS variables for the block.
 *
 * @param array $args The block settings values.
 * @return array An array with a 'styles' key holding CSS custom properties.
 */
function stheme_block_setting_spacings_attrs( $args ): array {
	$styles  = array();
	$choices = stheme_block_spacing_choices();

	$size_map = array(
		'_pt' => '--section-pt',
		'_pb' => '--section-pb',
	);

	foreach ( $size_map as $field => $css_var ) {
		$value = stheme_block_setting_value( $args, $field );
		if ( ! is_string( $value ) || ! isset( $choices[ $value ] ) ) {
			continue;
		}
		$styles[] = $css_var . ': var(--space-' . $value . ')';
	}

	return array( 'styles' => $styles );
}
