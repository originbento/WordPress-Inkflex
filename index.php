<?php get_header(); ?>
    <section>
<?php
    if ( have_posts() ) : while ( have_posts() ) : the_post();
    ?>
      <article>
      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <time>⏰<?php the_time('Y/m/d'); ?></time>
      <span>👤<?php the_author(); ?></span>
      <?php the_excerpt(); ?>
      </article>
<?php
    endwhile;
    endif;
    ?>
      </section>
  <?php get_sidebar(); ?>
<?php get_footer(); ?>