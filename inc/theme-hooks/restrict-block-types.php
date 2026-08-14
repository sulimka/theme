<?php
/**
 * Restricts the block editor to an allowed set of core block types.
 *
 * @package stheme
 */

add_filter( 'allowed_block_types_all', 'stheme_restrict_block_types' );

/**
 * Returns the list of block types allowed in the block editor.
 *
 * @return string[] The allowed block type names.
 */
function stheme_restrict_block_types() {
	return array(
		'core/heading',
		'core/paragraph',
		'core/list',
		'core/list-item',
		'core/quote',
		'core/pullquote',
		'core/details',
		'core/table',
		'core/verse',
		'core/image',
		'core/gallery',
		'core/media-text',
		'core/video',
		'core/separator',
		'core/spacer',
		'core/embed',
		'core/shortcode',
	);
}
