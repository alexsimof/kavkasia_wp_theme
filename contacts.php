<?php
/*
Template Name: Страница контакты
Template Post Type: page
*/
get_header('contacts');
?> 
<section class="contacts-page-wrapper">
  <div class="container">
    <?php the_title('<h2 class="contacts-page-title">', '</h2>', true); ?>
    <div class="contacts-wrapper">

      <div class="contacts-left">

        <!-- Урсуленко -->
        <div class="contacts-manager">
          <?php
          $foto = get_field('foto');
          if ($foto) {
            echo '<img class="contacts-img" src="' . $foto . '">';
          }
          ?>
          <div class="contacts-content">

            <?php
            $name = get_field('name-manager');
            if ($name) {
              echo '<h4 class="contacts-head">' . $name . '</h4>';
            }

            $manager = get_field('manager'); /* ..должность */
            if ($manager) {
              echo '<h5 class="contacts-head">' . $manager . '</h5>';
            }

            $phonege = get_field('phonege');
            if ($phonege) { 
              echo 
              '<div class="contacts-block"><img class="contacts-img-phone" src="' . get_template_directory_uri() . '/assets/images/phone-blue.svg" title="Телефон">
              <a class="contacts-phonege" href="tel:' . $phonege . '">' . $phonege . '</a></div>';
            }

            $phoneua = get_field('phoneua');
            if ($phoneua) {
              echo 
              '<div class="contacts-block"><img class="contacts-img-phone" src="' . get_template_directory_uri() . '/assets/images/viber-icon.png" title="Телефон">
              <a class="contacts-phoneua" href="tel:' . $phoneua . '">' . $phoneua . ' </a></div>';
            }

            $email = get_field('email');
            if ($email) { 
              echo
              '<div class="contacts-block"><img class="contacts-img-mail" src="' . get_template_directory_uri() . '/assets/images/mail-blue.svg" title="Email"> 
              <a class="contacts-mail" href="mailto:' . $email . '">' . $email . ' </a></div>';
            }
            ?>
          </div>   <!-- /.contacts-content -->
        </div> <!-- /.contacts-manager Урсуленко -->
        
        <?php
        if (have_rows('teams')): while(have_rows('teams')): the_row();
          $foto = get_sub_field('foto');
          $name = get_sub_field('name');
          $manager = get_sub_field('manager');
          $phone = get_sub_field('phone');
          $email = get_sub_field('mail');
        ?>
          <div class="contacts-manager">
            <img class="contacts-img" src="<?php echo esc_url($foto['url']);?>" alt="<?php echo esc_attr($foto['alt']);?>">
            <div class="contacts-content">
              <h4 class="contacts-head"><?php echo esc_html( $name );?></h4>
              <h5 class="contacts-head"><?php echo esc_html( $manager );?></h5>
              
              <div class="contacts-block">
                <img class="contacts-img-phone" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/phone-blue.svg" title="Телефон" alt="phone-icon">
                <a class="contacts-phonege" href="tel:<?php echo esc_html($phone); ?>"><?php echo esc_html($phone); ?></a>
              </div>
              
              <div class="contacts-block">
                <img class="contacts-img-mail" src="<?php echo esc_url( get_template_directory_uri() );?>/assets/images/mail-blue.svg" title="Email" alt="email-icon">
                <a class="contacts-mail" href="mailto:<?php echo esc_html($email); ?>"><?php echo esc_html($email); ?></a>
              </div>
            </div>
          </div> <!-- /.contacts-manager other -->
        <?php endwhile;
        endif;
        ?>

      </div>  <!-- /. left -->

      <div class="contacts-right">
        <h3 class="contacts-title">Или через форму обратной связи</h3>
        <div class="contacts-page-form"><?php the_content(); ?></div>
        <?php get_sidebar('contacts'); ?>
      </div> <!-- /. right -->
      
    </div> <!-- /.contacts-wrapper -->
    
  </div> <!-- /.container -->
</section> <!-- /.section -->
<?php get_footer('contacts'); ?>