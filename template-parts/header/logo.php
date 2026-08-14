<?php
/**
 * Header logo linking to the homepage.
 *
 * @package stheme
 */

?>
<div class="header__logo">
	<a href="<?php echo esc_url( home_url() ); ?>">
	<?php echo get_inline_svg( 'logo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted inline SVG markup from bundled theme assets. ?>
	<span class="visually-hidden"><?php esc_html_e( 'Go to homepage', 'stheme' ); ?></span>
	</a>
</div>
