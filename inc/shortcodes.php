<?php
/**
 * Auto-loads all shortcode files from inc/shortcodes/.
 *
 * @package stheme
 */

foreach ( glob( stheme_THEME_PATH . '/inc/shortcodes/*.php' ) as $stheme_file ) {
	require $stheme_file;
}
