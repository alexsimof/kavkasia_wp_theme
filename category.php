<?php get_header(); ?>
<div class="wrapper">
  <div class="container">
    
    <h2 class="category-title"><?php single_cat_title(); ?></h2>
    <?php while ( have_posts() ){ the_post(); ?>
	<!-- Вывода постов, функции цикла: the_title() и т.д. -->
      <a href="<?php the_permalink(); ?>" class="category-card-link">
        <div class="category-card">
          <img class="category-img" src="
          <?php
            if( has_post_thumbnail() ) {
              echo the_post_thumbnail_url();
              }
              else {
                echo get_template_directory_uri().'/assets/images/default-images.jpg';
              }
          ?>">
          <div class="category-post">
            <h3 class="category-post-title"><?php the_title(); ?></h3>
            <span class="category-post-field"><?php the_field( 'dlitelnost_tura' ); ?></span>
            <span class="category-post-excerpt"><?php echo get_the_excerpt(); ?></span>
          </div> <!-- .category-post -->
          <div class="category-price">
            <span class="price"><?php the_field( 'czena' ); ?></span>
          </div> <!-- .category-price -->
        </div> <!-- .category-card -->
      </a>
    <?php } ?>
    <?php if ( ! have_posts() ){ ?>
      Записей нет.
    <?php } ?>
    
    <div class="category-pagination">
        <?php the_posts_pagination(array(
            
            'end_size' => 2,  // количество страниц на концах
            'prev_next' => true,  // выводить ли боковые ссылки "предыдущая/следующая страница".
            
        )); ?>
    
    </div>
    
  </div> <!-- .container -->
</div> <!-- .wrapper -->
<?php get_footer(); ?>