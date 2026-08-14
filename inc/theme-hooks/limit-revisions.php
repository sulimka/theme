<?php
/**
 * Limit post revisions to 3.
 *
 * @package stheme
 */

add_filter(
	'wp_revisions_to_keep',
	function () {
		return 3;
	}
);
