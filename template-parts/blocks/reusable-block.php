<?php
/**
 * Reusable block: renders the blocks from a selected reusable-blocks post.
 *
 * @package stheme
 */

$stheme_post_id = $args['reusable-block-post'] ?? null;

if ( ! $stheme_post_id ) {
	return;
}

$stheme_blocks = get_field( 'reusable-blocks', $stheme_post_id );

if ( empty( $stheme_blocks ) ) {
	return;
}

foreach ( $stheme_blocks as $stheme_block ) :
	$stheme_layout = $stheme_block['acf_fc_layout'];

	get_template_part( 'template-parts/blocks/' . $stheme_layout, null, $stheme_block );
endforeach;
