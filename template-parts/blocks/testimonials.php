<?php
/**
 * Testimonials slider block template.
 *
 * @package stheme
 */

$stheme_title    = get_array_value( $args, 'testimonials-title', get( 'testimonials-title' ) );
$stheme_subtitle = get_array_value( $args, 'testimonials-subtitle', get( 'testimonials-subtitle' ) );
$stheme_button   = get_array_value( $args, 'testimonials-button', get( 'testimonials-button' ) );

$stheme_testimonials = get_posts(
	array(
		'post_type'      => 'testimonials',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
	)
);

if ( empty( $stheme_testimonials ) ) {
	return;
}

$stheme_attrs = stheme_block_attrs( $args, array( 'spacings', 'background', 'id', 'classes', 'visibility' ), 'testimonials | section' );

?>

<section <?php echo $stheme_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Already escaped internally via esc_attr(). ?>>
	<div class="container">

		<?php
		get_template_part(
			'template-parts/parts/section-header',
			null,
			array(
				'title'    => $stheme_title,
				'subtitle' => $stheme_subtitle,
				'button'   => $stheme_button,
			)
		);
		?>

		<div class="testimonials__slider swiper">
			<div class="swiper-wrapper">
				<?php foreach ( $stheme_testimonials as $stheme_testimonial ) : ?>
					<?php
						$stheme_author_name     = get_field( 'author-name', $stheme_testimonial->ID );
						$stheme_author_position = get_field( 'author-position', $stheme_testimonial->ID );
						$stheme_content         = get_field( 'content', $stheme_testimonial->ID );
					?>
					<div class="testimonials__slide swiper-slide">
						<?php if ( $stheme_content ) : ?>
							<div class="testimonials__content"><?php echo wp_kses_post( $stheme_content ); ?></div>
						<?php endif; ?>
						<div class="testimonials__author">
							<?php if ( $stheme_author_name ) : ?>
								<span class="testimonials__author-name"><?php echo esc_html( $stheme_author_name ); ?></span>
							<?php endif; ?>
							<?php if ( $stheme_author_position ) : ?>
								<span class="testimonials__author-position"><?php echo esc_html( $stheme_author_position ); ?></span>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="testimonials__pagination swiper-pagination"></div>
		</div>

	</div>
</section>
