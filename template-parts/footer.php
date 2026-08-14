<?php
/**
 * Site footer template part.
 *
 * @package stheme
 */

// ACF Options.
$stheme_footer_description  = get( 'footer-description', $stheme_options = true );
$stheme_footer_company_name = get( 'footer-company-name', $stheme_options = true );

// Get all menu locations.
$stheme_locations = get_nav_menu_locations();

// Filter to get only footer menus.
$stheme_locations = array_filter( $stheme_locations, fn( $location ) => str_contains( $location, 'footer-menu' ), ARRAY_FILTER_USE_KEY );
$stheme_locations = array_filter( $stheme_locations, fn( $location ) => 0 !== $location );

// Create array menus to render in html.
$stheme_menus = array_map(
	function ( $menu_id, $location ) {
		$menu = wp_get_nav_menu_object( $menu_id );

		return array(
			'title' => $menu->name ?? 'Menu Title',
			'menu'  => wp_nav_menu(
				array(
					'theme_location' => $location,
					'echo'           => false,
				)
			),
		);
	},
	$stheme_locations,
	array_keys( $stheme_locations ),
	array_values( $stheme_locations )
);

?>

<footer class="footer" id="footer">
	<div class="container">
	<div class="footer__inner | flow">
		<div class="footer__main | repel">
		<div class="footer__info | flow">
			<a href="<?php echo esc_url( home_url() ); ?>" class="footer__logo">
			<?php echo get_inline_svg( 'logo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted inline SVG markup from bundled theme assets. ?>
			<span class="visually-hidden"><?php esc_html_e( 'Go to homepage', 'stheme' ); ?></span>
			</a>

			<?php if ( $stheme_footer_description ) : ?>
			<div class="footer__description | flow">
				<?php echo wp_kses_post( wpautop( $stheme_footer_description ) ); ?>
			</div>
			<?php endif; ?>
		</div>

		<div class="footer__menu-wrapper | cluster">
			<?php foreach ( $stheme_menus as $stheme_menu ) : ?>
			<div class="footer__column | flow">
				<h4 class="h5">
				<?php echo esc_html( $stheme_menu['title'] ); ?>
				</h4>
				<?php echo wp_kses_post( $stheme_menu['menu'] ); ?>
			</div>
			<?php endforeach; ?>
		</div>
		</div>

		<div class="footer__bottom | repel">
		<p class="footer__copyright">
			<?php echo esc_html( gmdate( 'Y' ) ); ?> © <?php echo esc_html( $stheme_footer_company_name ); ?>
		</p>
		<div class="cluster"></div>
		</div>
	</div>
</footer>
