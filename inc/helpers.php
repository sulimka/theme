<?php
/**
 * Auto-loads all helper function files from inc/helpers/.
 *
 * @package stheme
 */

foreach ( glob( stheme_THEME_PATH . '/inc/helpers/*.php' ) as $stheme_file ) {
	require $stheme_file;
}
