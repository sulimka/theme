<?php
/**
 * Auto-loads all AJAX handler files from inc/ajax/.
 *
 * @package stheme
 */

foreach ( glob( stheme_THEME_PATH . '/inc/ajax/*.php' ) as $stheme_file ) {
	require $stheme_file;
}
