<?php
/*
Template Name: О нас!
Template Post Type: page
*/
get_header(); ?>

<section class="about-page-wrapper">
  <div class="container">
      <h2 class="about-page-title"><?php the_title();?></h2>
      <div class="about-page-content"><?php the_content(); ?></div>
      
  </div>
</section>

<?php get_footer(); ?>