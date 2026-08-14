<?php
/**
 * Remove "aria-current" attribute from anchor menu items.
 *
 * This is added because we don't want to highlight anchor menu items.
 *
 * @package stheme
 */

add_filter( 'nav_menu_link_attributes', 'stheme_remove_aria_current_from_anchor_links' );

/**
 * Removes the aria-current attribute from menu items linking to anchors.
 *
 * @param array $atts The HTML attributes applied to the menu item's anchor element.
 * @return array The filtered attributes.
 */
function stheme_remove_aria_current_from_anchor_links( $atts ) {
	if ( isset( $atts['href'] ) && strpos( $atts['href'], '#' ) !== false ) {
		unset( $atts['aria-current'] );
	}
	return $atts;
}
