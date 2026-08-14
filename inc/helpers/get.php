<?php
/**
 * Helper to read an ACF field or option value.
 *
 * @package stheme
 */

/**
 * Reads an ACF field value, or an ACF option value when $options is true.
 *
 * @param string $field   The ACF field name.
 * @param bool   $options Whether to read from the options context.
 * @return mixed The field value, or null when unavailable.
 */
function get( string $field, bool $options = false ): mixed {

	// Get ACF Option.
	if ( function_exists( 'get_field' ) && true === $options ) {
		return get_field( $field, 'option' ) ? get_field( $field, 'option' ) : null;
	}

	// Get ACF Field.
	if ( function_exists( 'get_field' ) && false === $options ) {
		return get_field( $field ) ? get_field( $field ) : null;
	}

	return null;
}
