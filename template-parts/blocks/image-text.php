<?php
/**
 * Image + text block template.
 *
 * @package stheme
 */

$stheme_image_position = get_array_value( $args, 'image-text-image-position', get( 'image-text-image-position' ) );
$stheme_image_position = $stheme_image_position ? $stheme_image_position : 'left';
$stheme_image          = get_array_value( $args, 'image-text-image', get( 'image-text-image' ) );
$stheme_text           = get_array_value( $args, 'image-text-text', get( 'image-text-text' ) );

if ( ! $stheme_image && ! $stheme_text ) {
	return;
}

$stheme_attrs = stheme_block_attrs( $args, array( 'spacings', 'background', 'id', 'classes', 'visibility' ), 'image-text | section' );

?>

<section
	<?php echo $stheme_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Already escaped internally via esc_attr(). ?>
	data-image-position="<?php echo esc_attr( $stheme_image_position ); ?>"
>
	<div class="container">
		<div class="image-text__inner">

			<?php if ( $stheme_image ) : ?>
				<figure class="image-text__media">
					<?php
					echo wp_get_attachment_image(
						$stheme_image,
						'large',
						false,
						array(
							'class'   => 'image-text__img',
							'loading' => 'lazy',
						)
					);
					?>
				</figure>
			<?php endif; ?>

			<?php if ( $stheme_text ) : ?>
				<div class="image-text__content | content">
					<?php echo wp_kses_post( $stheme_text ); ?>
				</div>
			<?php endif; ?>

		</div>
	</div>
</section>
