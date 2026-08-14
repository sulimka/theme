<?php
/**
 * Auto-loads all theme hook files from inc/theme-hooks/.
 *
 * @package stheme
 */

foreach ( glob( stheme_THEME_PATH . '/inc/theme-hooks/*.php' ) as $stheme_file ) {
	require $stheme_file;
}
