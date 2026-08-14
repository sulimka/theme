<?php
/**
 * Modular block settings.
 *
 * Each setting key injects a field group under the "Settings" tab AND a matching
 * piece of <section> output (style / class / id). Pass the SAME key array on both sides.
 *
 * Available keys: 'spacings', 'background', 'id', 'classes', 'visibility'.
 *
 * Each key is backed by its own file in this folder (e.g. spacings.php), defining:
 *   - stheme_block_setting_{key}_fields(): array
 *   - stheme_block_setting_{key}_attrs($args): array  // ['styles'=>[], 'classes'=>[], 'id'=>'']
 * Drop a new file following that convention to add a setting — no changes needed here.
 *
 * 1. ACF block definition (inc/acf/blocks/my-block.php):
 *
 *    function stheme_acf_fields_my_block(): array {
 *        return stheme_block_fields([
 *            ['label' => 'Heading', 'name' => 'heading', 'type' => 'text'],
 *        ], ['spacings', 'background', 'id', 'classes', 'visibility']);
 *    }
 *
 * 2. Block template (template-parts/blocks/my-block.php):
 *
 *    <section <?= stheme_block_attrs($args, ['spacings', 'background', 'id', 'classes', 'visibility'], 'my-block | section') ?>>
 *
 *    Output e.g.:
 *      id="promo" class="my-block | section is-hidden-mobile" style="--section-pt: 120px; --section-bg: #fff"
 *
 * 3. SCSS — the `.section` class (src/scss/layout/_section.scss) consumes
 *    --section-pt*, --section-pb*, --section-bg and --section-text. Visibility
 *    utilities (.is-hidden-desktop/tablet/mobile) live in utilities/_display.scss.
 *
 * @package stheme
 */

/**
 * Assembles the content and settings ACF fields for a block.
 *
 * @param array $content_fields The block's content field definitions.
 * @param array $settings       The setting keys to append (e.g. 'spacings').
 * @return array The merged field definitions.
 */
function stheme_block_fields( array $content_fields, array $settings = array( 'spacings' ) ): array {
	$content_tab = array(
		array(
			'label'     => 'Content',
			'name'      => '_content_tab',
			'type'      => 'tab',
			'placement' => 'top',
		),
	);

	$fields = array_merge( $content_tab, $content_fields );

	if ( ! empty( $settings ) ) {
		$settings_tab = array(
			array(
				'label'     => 'Settings',
				'name'      => '_settings_tab',
				'type'      => 'tab',
				'placement' => 'top',
			),
		);
		$fields       = array_merge( $fields, $settings_tab );

		foreach ( $settings as $key ) {
			$fields = array_merge( $fields, stheme_block_setting_fields( $key ) );
		}
	}

	return $fields;
}

/**
 * Field-group registry. Returns the ACF fields for a single setting key by
 * dispatching to its per-setting file (stheme_block_setting_{key}_fields).
 *
 * @param string $key The setting key to resolve.
 * @return array The setting's ACF field definitions, or empty if unknown.
 */
function stheme_block_setting_fields( string $key ): array {
	$fn = "stheme_block_setting_{$key}_fields";
	return function_exists( $fn ) ? $fn() : array();
}

/**
 * Read a setting value from the $args block array, falling back to get_field().
 * Mirrors the get_array_value($args, $key, get($key)) pattern used in templates.
 *
 * @param array  $args  The block data array.
 * @param string $field The field name to read.
 * @return mixed The field value, or null when unavailable.
 */
function stheme_block_setting_value( $args, string $field ) {
	if ( is_array( $args ) && array_key_exists( $field, $args ) ) {
		return $args[ $field ];
	}
	if ( function_exists( 'get_field' ) ) {
		return get_field( $field );
	}
	return null;
}

/**
 * Build the <section> attribute string (id + class + style) for the enabled settings.
 * Each enabled key contributes via stheme_block_setting_{key}_attrs($args).
 *
 * @param array  $args       The block data array.
 * @param array  $settings   The enabled setting keys.
 * @param string $base_class Optional base class prepended to the class list.
 * @return string The assembled HTML attribute string.
 */
function stheme_block_attrs( $args, array $settings, string $base_class = '' ): string {
	$styles  = array();
	$classes = '' !== $base_class ? array( $base_class ) : array();
	$id      = '';

	foreach ( $settings as $key ) {
		$fn = "stheme_block_setting_{$key}_attrs";
		if ( ! function_exists( $fn ) ) {
			continue;
		}
		$part    = $fn( $args );
		$styles  = array_merge( $styles, $part['styles'] ?? array() );
		$classes = array_merge( $classes, $part['classes'] ?? array() );
		if ( ! empty( $part['id'] ) ) {
			$id = $part['id'];
		}
	}

	// --- assemble ---
	$attrs = array();
	if ( '' !== $id ) {
		$attrs[] = 'id="' . esc_attr( $id ) . '"';
	}
	if ( ! empty( $classes ) ) {
		$attrs[] = 'class="' . esc_attr( implode( ' ', $classes ) ) . '"';
	}
	if ( ! empty( $styles ) ) {
		$attrs[] = 'style="' . esc_attr( implode( '; ', $styles ) ) . '"';
	}

	return implode( ' ', $attrs );
}
