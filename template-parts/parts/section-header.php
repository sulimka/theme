<?php
/**
 * Section header part: title, subtitle and optional button.
 *
 * @package stheme
 */

$stheme_title    = get_array_value( $args, 'title' );
$stheme_subtitle = get_array_value( $args, 'subtitle' );
$stheme_button   = get_array_value( $args, 'button' );

if ( ! $stheme_title && ! $stheme_subtitle && ! $stheme_button ) {
	return;
}

?>

<div class="section-header">
	<?php if ( $stheme_title ) : ?>
		<h2 class="section-header__title"><?php echo esc_html( $stheme_title ); ?></h2>
	<?php endif; ?>
	<?php if ( $stheme_subtitle ) : ?>
		<p class="section-header__subtitle"><?php echo esc_html( $stheme_subtitle ); ?></p>
	<?php endif; ?>
	<?php if ( $stheme_button && ! empty( $stheme_button['url'] ) ) : ?>
		<a class="section-header__button | button"
			href="<?php echo esc_url( $stheme_button['url'] ); ?>"
			<?php
			if ( ! empty( $stheme_button['target'] ) ) {
				echo 'target="' . esc_attr( $stheme_button['target'] ) . '"';}
			?>
			>
			<?php echo esc_html( $stheme_button['title'] ); ?>
		</a>
	<?php endif; ?>
</div>
