<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kavkasia</title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="header">
  <div class="container">
    <div class="header-wrapper">
      <?php
        if( has_custom_logo() ){
            echo '<div class="logo">' . get_custom_logo() . '</div>';
        } else {
            echo '<span class="logo-name">' . get_bloginfo('name') . '</span>';
        }
      ?>
      <div class="header-nav">
        <?php
          wp_nav_menu( [
              'theme_location'  => 'header_menu',
              'container'       => '',
              'container_class' => '',
              'menu_class'      => 'header-menu', 
              'echo'            => true,

          ] );
        ?>
        
      </div>  <!-- //.--header-nav -->
      <!-- кнопка поиска -->
      <a href="#" class="btn">
        <img src="<?php echo get_template_directory_uri() . '/assets/images/search.png' ?>" alt="" class="btn-img">
      </a>
      
      <!-- мобильное меню -->
      <a href="#" class="header-menu-toggle">
          <span></span>
          <span></span>
          <span></span>
      </a>
    </div>  <!-- //.---header-wrapper -->
    <div class="wrapper-popup">
      <div class="popup">
        <?php get_search_form();?>
      </div>
    </div>
  </div>
</header> 
