<?php get_header()?>

<main class="front-page">
  <?php
  global $post;

  $myposts = get_posts([ 
    'numberposts' => 1,
    'category_name' => 'eksklyuzivnye-tury'
  ]);

  if( $myposts ){
    foreach( $myposts as $post ){
      setup_postdata( $post );
      ?>
      <!-- Вывода постов, функции цикла: the_title() и т.д. -->
      <section class="post" style="background: linear-gradient(0deg, rgba(0, 0, 0, 0.30), rgba(0, 0, 0, 0.15)), url(<?php echo get_the_post_thumbnail_url();?>) no-repeat center center">
        <div class="post-wrap">
          <div class="container">
            <div class="post-title">
              <?php 
                  foreach (get_the_category() as $category) {
                      printf(
                          '<a href="%s" class="category-link %s">%s</a>',
                          esc_url( get_category_link( $category ) ),
                          esc_html( $category -> slug ),
                          esc_html( $category -> name ),
                      );
                  }
              ?>
              <h1 class="title"><?php the_title();?></h1>
              <h3 class="subtitle"><?php echo mb_strimwidth(get_the_excerpt(), 0, 130, ' ... ');?></h3>
              <a href="<?php the_permalink(); ?>" class="button"><?php the_field( 'knopka', 21 );?></a>
            </div>
          </div>
        </div>
      </section>
      <?php 
    }
  } else {
    // Постов не найдено
  }
 
  wp_reset_postdata(); // Сбрасываем $post
  ?>
</main>
<section class="best-tour">
  <div class="container">
    <div class="tour">
      <?php
        global $post;

        $myposts = get_posts([ 
          'numberposts' => 0,
          'category_name' => 'nashi-tury'
        ]);

        if( $myposts ){
          foreach( $myposts as $post ){
            setup_postdata( $post );
            ?>
            <!-- Вывода постов, функции цикла: the_title() и т.д. -->
            <div class="tour-card">
              <a href="<?php the_permalink(); ?>" class="tour-card-link">
                <img src="<?php echo get_the_post_thumbnail_url();?>" class="tour-card-thumb">
                <span class="tour-card-price"><?php the_field('czena'); ?></span>
                <h3 class="tour-card-title"><?php the_title(); ?></h3>
                <p class="tour-card-day"><?php the_field('dlitelnost_tura'); ?></p>
                <div class="tour-card-list">
                  <?php echo get_field('opisanie'); ?>
                </div>
              </a>
            </div>
            <?php 
          }
        } else {
          // Постов не найдено
        }

        wp_reset_postdata(); // Сбрасываем $post
      ?>
    </div>
  </div>
</section> <!-- .карточки туров -->
<section class="order-tour" style="background: linear-gradient(0deg, rgba(0, 0, 0, 0.15), rgba(0, 0, 0, 0.15)), url(<?php echo get_the_post_thumbnail_url();?>) no-repeat center">
  <div class="container">
    <?php the_content(); ?>
  </div>
</section> <!-- .заказ туров -->
<section class="avail">
  <div class="container">
    <?php
      global $post;

      $myposts = get_posts([ 
        'numberposts' => 1,
        'include' => 26,
        'post_type' => 'page'
      ]);

      if( $myposts ){
        foreach( $myposts as $post ){
          setup_postdata( $post );
          ?>
          <!-- Вывода постов, функции цикла: the_title() и т.д. -->
          <a href="<?php the_permalink();?>" class="avail-link">
            <h2 class="avail-title"><?php the_field('title')?></h2>
            <div class="avail-block">
              <div class="avail-card">
                <img src="<?php the_field('icon_one')?>">
                <span><?php the_field('subtitle_one')?></span>
              </div>
              <div class="avail-card">
                <img src="<?php the_field('icon_two')?>">
                <span><?php the_field('subtitle_two')?></span>
              </div>
              <div class="avail-card">
                <img src="<?php the_field('icon_three')?>">
                <span><?php the_field('subtitle_three')?></span>
              </div>
            </div>
          </a>
          <?php 
        }
      } else {
        // Постов не найдено
      }

      wp_reset_postdata(); // Сбрасываем $post
    ?>
  </div>
</section> <!-- .avail -->
<section class="testimonials">
  <div class="container">
    <a href="<?php echo get_permalink( 2564 ); ?>" class="testimonials-title-link">
      <h2 class="testimonials-title">
        <?php $testi = get_post_type_object( 'testimonials' );
          echo $testi->labels->name;
        ?>
      </h2>
    </a>
    <div class="testimonials-block">
      <?php
        global $post;

        $myposts = get_posts([ 
          'numberposts' => 3,
          'post_type' => 'testimonials'
          
        ]);

        if( $myposts ){
          foreach( $myposts as $post ){
            setup_postdata( $post );
            ?>
              <a href="<?php echo get_permalink(); ?>" class="testimonials-link">
                <div class="testimonials-card">
                  <img class="testimonials-thumb"
                  src="<?php if( has_post_thumbnail() ) { echo the_post_thumbnail_url(); }
                          else { echo get_template_directory_uri().'/assets/images/avatar.png';} ?>">
                  <h3 class="testimonials-card-title"><?php the_title();?></h3>
                  <p><?php the_excerpt(); ?></p>
                </div>
              </a>
            <?php 
          }
        } else {
          // Постов не найдено
        }

        wp_reset_postdata(); // Сбрасываем $post
      ?>
    </div>
    <!-- <div class="testimonials-link-button">
      <a href="<?php echo get_field('link_knopki', 21); ?>" class="testimonials-button" target="_blank"><?php the_field('knopka_testi', 21);?></a>
    </div> -->
  </div>
</section>
<?php get_footer();?>