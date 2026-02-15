<?php
/**
 * The sidebar containing the main widget area
 *
 *
 * @package kavkasiatravel
 */

if ( ! is_active_sidebar( 'social-sidebar' ) ) {
	return;
}
?>


<aside class="sidebar-social">
	<?php dynamic_sidebar( 'social-sidebar' ); ?>
</aside>


<!-- sidebar-social-sidebar -->
