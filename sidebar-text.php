<?php
/**
 * The sidebar containing the main widget area
 *
 *
 * @package kavkasiatravel
 */

if ( ! is_active_sidebar( 'text-sidebar' ) ) {
	return;
}
?>


<aside class="sidebar-text">
	<?php dynamic_sidebar( 'text-sidebar' ); ?>
</aside>


<!-- sidebar-text-sidebar -->
