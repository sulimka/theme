<?php
/**
 * Block setting: anchor ID for the section.
 *
 * @package stheme
 */

/**
 * Setting: id — anchor ID, output as the section's id="…" attribute.
 *
 * @return array The ACF field definitions for the anchor ID setting.
 */
function stheme_block_setting_id_fields(): array {
	return array(
		array(
			'label'        => 'Anchor ID',
			'name'         => '_anchor',
			'type'         => 'text',
			'instructions' => 'Optional. Adds id="…" for in-page links (e.g. #promo). No spaces.',
		),
	);
}

/**
 * Builds the id attribute array for the block wrapper.
 *
 * @param array $args The block settings values.
 * @return array An array with an 'id' key when an anchor is set, otherwise empty.
 */
function stheme_block_setting_id_attrs( $args ): array {
	$anchor = stheme_block_setting_value( $args, '_anchor' );
	if ( is_string( $anchor ) && '' !== $anchor ) {
		return array( 'id' => sanitize_title( $anchor ) );
	}
	return array();
}
