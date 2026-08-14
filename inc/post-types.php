<?php
/**
 * Auto-loads all custom post type files from inc/post-types/.
 *
 * @package stheme
 */

foreach ( glob( stheme_THEME_PATH . '/inc/post-types/*.php' ) as $stheme_file ) {
	require $stheme_file;
}
