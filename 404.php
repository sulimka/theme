<?php
/**
 * 404 error page template.
 *
 * @package stheme
 */

get_header();

$stheme_content = get( '404__content', $stheme_options = true ) ?? '<h1>404</h1><p class="h6">The page you were looking for, does not exist</p>';
$stheme_button  = get( '404__button', $stheme_options = true );

?>

<main class="not-found" id="main">
	<section class="not-found | section">
	<div class="content__container | container">
		<div class="not-found__content | content">
		<?php echo wp_kses_post( wpautop( $stheme_content ) ); ?>
		</div>

		<div class="not-found__button | cluster">
		<?php if ( $stheme_button ) : ?>
			<a href="<?php echo esc_url( $stheme_button['url'] ); ?>" class="button">
			<?php echo esc_html( $stheme_button['title'] ); ?>
			</a>
		<?php else : ?>
			<a href="<?php echo esc_url( home_url() ); ?>" class="button">
			<?php esc_html_e( 'Back to home', 'stheme' ); ?>
			</a>
		<?php endif; ?>
		</div>
	</div>
	</section>
</main>

<?php get_footer(); ?>
