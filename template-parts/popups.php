<?php
/**
 * Renders all published popups as dialog elements.
 *
 * @package stheme
 */

$stheme_popups = new WP_Query(
	array(
		'post_type'      => 'popups',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'no_found_rows'  => true,
	)
);

if ( $stheme_popups->have_posts() ) :
	while ( $stheme_popups->have_posts() ) :
		$stheme_popups->the_post();

		$stheme_popup_id       = get( 'popup-id' );
		$stheme_autoopen       = get( 'autoopen' );
		$stheme_content        = get( 'content' );
		$stheme_form_shortcode = get( 'form-shortcode' );

		// A popup is only usable if it has an id to target.
		if ( ! $stheme_popup_id ) {
			continue;
		}
		?>
		<dialog class="popup" id="<?php echo esc_attr( $stheme_popup_id ); ?>"
		<?php
		if ( null !== $stheme_autoopen && '' !== $stheme_autoopen ) :
			?>
			data-autoopen="<?php echo esc_attr( $stheme_autoopen ); ?>"<?php endif; ?>>
			<button class="popup__close" type="button">
				<?php echo get_inline_svg( 'close-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted inline SVG markup from bundled theme assets. ?>
				<span class="visually-hidden"><?php esc_html_e( 'Close popup', 'stheme' ); ?></span>
			</button>

			<div class="popup__content | content">
				<?php echo wp_kses_post( $stheme_content ); ?>
			</div>

			<div class="popup__form">
				<?php
				if ( $stheme_form_shortcode ) {
					echo do_shortcode( $stheme_form_shortcode );}
				?>
			</div>
		</dialog>
		<?php
	endwhile;
	wp_reset_postdata();
endif;
