<?php
/**
 * Primary header navigation menu.
 *
 * @package stheme
 */

?>
<div class="header__menu | display-lg-none">
	<?php
	wp_nav_menu(
		array(
			'theme_location' => 'header-menu',
		)
	);
	?>
</div>
