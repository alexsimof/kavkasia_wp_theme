<?php
/**
 * The sidebar containing the main widget area
 * Сайдбар на странице контакты
 *
 * @package kavkasiatravel
 */

if ( ! is_active_sidebar( 'social-contacts-sidebar' ) ) {
	return;
}
?>


<aside class="sidebar-contacts">
	<?php dynamic_sidebar( 'social-contacts-sidebar' ); ?>
</aside> <!-- sidebar-social-sidebar -->
