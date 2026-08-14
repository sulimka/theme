<?php
/**
 * Outputs custom scripts entered in theme options into the head, body, and footer.
 *
 * @package stheme
 */

add_action(
	'wp_head',
	function () {
		$scripts = get( 'scripts-header', true );
		if ( ! empty( $scripts ) ) {
			echo $scripts; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Raw custom scripts entered by an administrator in theme options; must be output verbatim.
		}
	},
	100
);

add_action(
	'wp_body_open',
	function () {
		$scripts = get( 'scripts-body-top', true );
		if ( ! empty( $scripts ) ) {
			echo $scripts; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Raw custom scripts entered by an administrator in theme options; must be output verbatim.
		}
	},
	10
);

add_action(
	'wp_footer',
	function () {
		$scripts = get( 'scripts-footer', true );
		if ( ! empty( $scripts ) ) {
			echo $scripts; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Raw custom scripts entered by an administrator in theme options; must be output verbatim.
		}
	},
	10
);

add_action(
	'wp_footer',
	function () {
		$scripts = get( 'scripts-body-bottom', true );
		if ( ! empty( $scripts ) ) {
			echo $scripts; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Raw custom scripts entered by an administrator in theme options; must be output verbatim.
		}
	},
	PHP_INT_MAX
);
