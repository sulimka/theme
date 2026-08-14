<?php // phpcs:ignore WordPress.Files.FileName.NotHyphenatedLowercase -- Filename mirrors the helper it defines and is required by the autoloader.
/**
 * Helper to retrieve a value from an array with a fallback.
 *
 * @package stheme
 */

/**
 * Retrieve a value from an array with a default fallback.
 *
 * This function checks if a specified key exists in the provided array
 * and whether its value is not empty. If both conditions are met,
 * the value associated with the key is returned. Otherwise, a fallback
 * value is returned.
 *
 * @param   array      $arr      The array from which to retrieve the value.
 * @param   string|int $key      The key whose value should be retrieved.
 * @param   mixed      $fallback The value to return when the key is absent or empty. Defaults to `false`.
 * @return  mixed
 */
function get_array_value( $arr, $key, $fallback = false ) {
	return isset( $arr[ $key ] ) && ! empty( $arr[ $key ] )
	? $arr[ $key ]
	: $fallback;
}
