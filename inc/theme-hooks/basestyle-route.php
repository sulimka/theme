<?php
/**
 * Registers a custom rewrite rule and template for the 'BaseStyle' route.
 *
 * The route can be accessed at /BaseStyle/ in the site's permalink structure.
 * The template file used for this route is 'basestyle.php' in the theme's root directory.
 * The document title for this route is set to 'Base Style'.
 *
 * @package stheme
 */

if ( ! defined( 'stheme_BASESTYLE_ROUTE_NAME' ) ) {
	define( 'stheme_BASESTYLE_ROUTE_NAME', 'BaseStyle' );
}

add_action(
	'init',
	function (): void {
		$route_name = stheme_BASESTYLE_ROUTE_NAME;

		add_rewrite_rule( "{$route_name}/?$", "index.php?pagename={$route_name}", 'top' );
		add_rewrite_tag( "%{$route_name}%", '([^&]+)' );
	}
);

add_filter(
	'template_include',
	function ( string $template ): string {
		global $wp_query;

		$route_name = stheme_BASESTYLE_ROUTE_NAME;

		if ( isset( $wp_query->query['pagename'] ) && $wp_query->query['pagename'] === $route_name ) {
			stheme_basestyle_set_document_title();
			add_filter( 'wp_robots', 'wp_robots_no_robots' );
			return get_template_directory() . '/basestyle.php';
		}

		return $template;
	}
);

/**
 * Sets the document title for the BaseStyle route.
 *
 * @return void
 */
function stheme_basestyle_set_document_title(): void {
	add_filter( 'pre_get_document_title', '__return_empty_string', 99 );

	add_filter(
		'document_title_parts',
		function ( array $title ): array {
			$title['title'] = 'Base Style';
			return $title;
		},
		99
	);
}
