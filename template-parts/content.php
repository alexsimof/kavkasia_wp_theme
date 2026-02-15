

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
  <div class="article-wrapper">
    <header class="entry-header <?php echo get_post_type(); ?>-header" 
      style="background: linear-gradient(0deg, rgba(0, 0, 0, 0.50), rgba(0, 0, 0, 0.50)), url(
        <?php
          if( has_post_thumbnail() ) {
            echo the_post_thumbnail_url();
            }
            else {
              echo get_template_directory_uri().'/assets/images/default-images.jpg" ';
            }
        ?>
      ) no-repeat center;">
      <div class="container">
        <div class="post-header-wrapper">
          <div class="post-header-category">
            <!-- выводим категорию -->
            <?php
              foreach (get_the_category() as $category) {
                printf(
                  '<a href="%s" class="post-header-link %s">%s</a>',
                  esc_url( get_category_link( $category ) ),
                  esc_html( $category -> slug ),
                  esc_html( $category -> name ),
                );
              }
            ?>
          </div>
          
          <!-- выводим тайтл -->
          <?php
            if ( is_singular() ) :
              the_title( '<h1 class="post-header-title">', '</h1>' );
            else :
              the_title( '<h3 class="post-header-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h3>' );
            endif;
          ?>

          <h3 class="post-header-subtitle"><?php echo mb_strimwidth(get_the_excerpt(), 0, 120, ' ... '); ?></h3>
          
          <?php if (get_field('czena')) {
            echo '<span class="post-header-price">' . get_field('czena') . '</span>';
          }
          
          ?>
          
        </div><!-- end wrapper -->
        
      </div><!-- end container -->
    </header><!-- end entry-header -->
    
    <div class="container">
      <div class="post-content">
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
      </div><!-- .post-content -->

      <!--    Подвал поста    -->
      <div class="post-footer">
        
        <?php
          $tags_list = get_the_tag_list('', '  ');
          if ( $tags_list ) {
            /* translators: 1: list of tags. */
            printf( '<span class="post-footer-links">' . esc_html__( '%1$s', 'kavkasiatravel' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
          }
        ?>
      </div> <!-- .post-footer -->
      <div class="btn-post">
        <div class="btn-block">
            <a href="//kavkasia.ge/zanyat-mesto-v-gruppe/" class="btn-link" target="_blank">Занять место</a>
        </div>
      </div>
    </div> <!-- .end container -->
	</div> <!-- .article-wrapper -->
</article>
