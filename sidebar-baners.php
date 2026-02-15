<?php
/**
 * The sidebar containing the main widget area
 *
 *
 * @package kavkasiatravel
 */

if ( ! is_active_sidebar( 'baners-sidebar' ) ) {
	return;
}
?>


<aside class="sidebar-baners">
	<?php dynamic_sidebar( 'baners-sidebar' ); ?>
</aside>


<!-- sidebar-baners-sidebar -->
