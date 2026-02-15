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
  <div class="top-head">
    <div class="container">
      <div class="wrap">
        <?php
          $phoneua = get_field('phoneua', 28);
          if ($phoneua) {echo 
            '<img class="img-phone" src="' . get_template_directory_uri() . '/assets/images/phone.svg">
            <a class="phone" href="tel:' . $phoneua . '">' . $phoneua . '</a>';}

          $phonege = get_field('phonege', 28);
          if ($phonege) {echo 
            '<img class="img-phone" src="' . get_template_directory_uri() . '/assets/images/phone.svg">
            <a class="phone" href="tel:' . $phonege . '">' . $phonege . '</a>';}

          $email = get_field('email', 28);
          if ($email) {echo 
            '<img class="img-mail" src="' . get_template_directory_uri() . '/assets/images/mail.svg">
            <a class="mail" href="mailto:' . $email . '">' . $email . '</a>';}
        ?>
      </div>
    </div>
  </div>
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
 