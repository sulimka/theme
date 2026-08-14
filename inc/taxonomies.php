<?php
/**
 * Auto-loads all taxonomy files from inc/taxonomies/.
 *
 * @package stheme
 */

foreach ( glob( stheme_THEME_PATH . '/inc/taxonomies/*.php' ) as $stheme_file ) {
	require $stheme_file;
}
