<?php
/**
 * Default page template that renders ACF flexible content blocks.
 *
 * @package stheme
 */

get_header();

$stheme_blocks = get_field( 'page-blocks' );

if ( $stheme_blocks ) :
	foreach ( $stheme_blocks as $stheme_block ) :
		$stheme_layout = $stheme_block['acf_fc_layout'];

		get_template_part( 'template-parts/blocks/' . $stheme_layout, null, $stheme_block );
	endforeach;
endif;

get_footer();
