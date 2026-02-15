

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
  <div class="article-wrapper">
    <div class="container">
      <div class="testimonials-wrapper">
        <a href="<?php the_field('ssylka_na_profil'); ?>" class="testimonials-post-link" target="_blank">
          <img class="testimonials-thumb" src="
            <?php
            if (has_post_thumbnail() ) {
              echo the_post_thumbnail_url();
                }
                else {
                  echo get_template_directory_uri().'/assets/images/avatar.png" ';
                }
            ?>" alt="Фото автора">
          
          <?php the_title( '<h2 class="testimonials-post-title">', '</h2>' ); ?>
        </a>
      </div><!-- end wrapper -->
      <div class="testimonials-post-content">
        <?php
        the_content(
          sprintf(
            wp_kses(
              /* translators: %s: Name of current post. Only visible to screen readers */
              __( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'kavkasiatravel' ),
              array(
                'span' => array(
                'class' => array(),
                ),
              )
            ),
            wp_kses_post( get_the_title() )
          )
        );
        ?>
        
      </div> <!-- .post-content -->
      <!-- <div class="social">
        <?php if( get_field('imya_polzovatelya') ): ?>
        <a href="<?php get_field('ssylka_na_profil'); ?>" class="social-link" target="_blank">
          <img class="social-img" src="<?php echo esc_url( get_template_directory_uri() ) ?>/assets/images/fb-icon.png">
          <h3 class="social-title"><?php the_field('imya_polzovatelya'); ?></h3>
        </a>
        <?php endif; ?>
      </div> -->
    </div> <!-- .end container -->
	</div> <!-- .article-wrapper -->
</article>
