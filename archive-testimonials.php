<?php
/*
Template Name: Страница отзывы
Template Post Type: page
*/
?>
<?php get_header(); ?>
<div class="wrapper">
  <div class="container">
    
    <h2 class="testimonials-title">
      <?php $testi = get_post_type_object( 'testimonials' );
          echo $testi->labels->name;
      ?>
    </h2>
    <?php
      global $post;

      $myposts = get_posts([ 
        'numberposts' => 0,
        'post_type' => 'testimonials'
        
      ]);

      if( $myposts ){
        foreach( $myposts as $post ){
          setup_postdata( $post );
    ?>
      <a href="<?php the_permalink(); ?>" class="testimonials-title-link">
        <div class="testimonials-card-list">
          <img class="testimonials-thumb" src="
          <?php
            if( has_post_thumbnail() ) {
              echo the_post_thumbnail_url();
              }
              else {
                echo get_template_directory_uri().'/assets/images/avatar.png';
              }
          ?>">
          <div class="testimonials-card-post">
            <h3 class="testimonials-card-title"><?php the_title(); ?></h3>
            <span class="testimonials-card-excerpt"><?php echo get_the_excerpt(); ?></span>
          </div> <!-- .testimonials-card-post -->
        </div> <!-- .testimonials-card-list-->
      </a>
    <?php 
        }
      } else {
        // Постов не найдено
      }

      wp_reset_postdata(); // Сбрасываем $post
    ?>
    
    <div class="category-pagination">
        <?php the_posts_pagination(array(
            
            'end_size' => 2,  // количество страниц на концах
            'prev_next' => true,  // выводить ли боковые ссылки "предыдущая/следующая страница".
            
        )); ?>
    
    </div>
    
  </div> <!-- .container -->
</div> <!-- .wrapper -->
<?php get_footer(); ?>