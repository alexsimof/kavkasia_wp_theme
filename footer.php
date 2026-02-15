    <footer class="footer">
      <div class="container">
        
        <div class="footer-wrapper">
          
          <div class="footer-contacts">
            <h3 class="footer-title">Контакты:</h3>
            <?php
              $phoneua = get_field('phoneua', 28);
              if ($phoneua) {echo 
                '<div class="footer-block"><img class="footer-img-phone" src="' . get_template_directory_uri() . '/assets/images/phone-blue.svg" title="Телефон">
                <a class="footer-phone" title="Телефон" href="tel:' . $phoneua . '">' . $phoneua . '</a></div>';}

              $phonege = get_field('phonege', 28);
              if ($phonege) {echo 
                '<div class="footer-block"><img class="footer-img-phone" src="' . get_template_directory_uri() . '/assets/images/phone-blue.svg" title="Телефон">
                <a class="footer-phone" title="Телефон" href="tel:' . $phonege . '">' . $phonege . '</a></div>';}

              $email = get_field('email', 28);
              if ($email) {echo 
                '<div class="footer-block"><img class="footer-img-mail" src="' . get_template_directory_uri() . '/assets/images/mail-blue.svg" title="Email">
                <a class="footer-mail" title="Email" href="mailto:' . $email . '">' . $email . '</a></div>';}

              $viber = get_field('viber', 28);
              if ($viber) {echo 
                '<div class="footer-block"><img class="footer-img-viber" src="' . get_template_directory_uri() . '/assets/images/viber-icon.png" title="Вайбер">
                <a class="footer-viber" title="Вайбер" href="tel:' . $viber . '">' . $viber . '</a></div>';}
            ?>
          </div> <!-- //.footer-contacts -->
          <div class="footer-nav-wrapper">
            <h3 class="footer-nav-title">Наши туры:</h3>
            <?php 
              wp_nav_menu( [
                  'theme_location'  => 'footer_menu',
                  'container'       => '',
                  'container_class' => '',
                  'menu_class'      => 'footer-nav',
                  'echo'            => true,

              ] );  
            ?>
          </div> <!-- //.footer-nav-wrapper -->
          <?php get_sidebar('baners'); ?>
          <?php get_sidebar('social'); ?>
        </div>  <!-- //.footer-wrapper -->
        <div class="footer-text-wrapper">
          <?php get_sidebar('text'); ?>
          <span class="footer-copyright"><?php echo date(' Y ') . '&copy; ' . get_bloginfo(); ?></span>
        </div>
      </div>  <!-- //.container -->

    </footer>
    <?php  wp_footer(); ?>
  </body>
</html>