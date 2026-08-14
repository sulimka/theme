<?php
/**
 * Render all published popups in the footer so their #id links work site-wide.
 *
 * @package stheme
 */

add_action(
	'wp_footer',
	function (): void {
		get_template_part( 'template-parts/popups' );
	}
);
