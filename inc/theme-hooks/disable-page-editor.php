<?php
/**
 * Disables the classic editor for pages that do not use the content page template.
 *
 * @package stheme
 */

add_action(
	'admin_init',
	function () {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended,WordPress.Security.NonceVerification.Missing -- Reading current admin screen context, not processing form data.
		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : ( isset( $_POST['post_ID'] ) ? absint( wp_unslash( $_POST['post_ID'] ) ) : 0 );

		if ( ! $post_id ) {
			remove_post_type_support( 'page', 'editor' );
			return;
		}

		$template = get_post_meta( $post_id, '_wp_page_template', true );

		if ( 'page-templates/content-page.php' !== $template ) {
			remove_post_type_support( 'page', 'editor' );
		}
	}
);
