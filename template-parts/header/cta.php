<?php
/**
 * Header CTA button.
 *
 * @package stheme
 */

$stheme_cta = get( 'cta-button', true );

if ( ! $stheme_cta || empty( $stheme_cta['url'] ) ) {
	return;
}

?>

<a class="header__cta-button | button display-md-none"
	href="<?php echo esc_url( $stheme_cta['url'] ); ?>"
	<?php
	if ( ! empty( $stheme_cta['target'] ) ) {
		echo 'target="' . esc_attr( $stheme_cta['target'] ) . '"';}
	?>
	>
	<?php echo esc_html( $stheme_cta['title'] ); ?>
</a>
