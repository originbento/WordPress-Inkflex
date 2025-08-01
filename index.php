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
    <!-- admax -->
<script src="https://adm.shinobi.jp/s/7c936d0f0d8cacd71d70a6522cb51d55"></script>
<!-- admax -->
      </section>
  <?php get_sidebar(); ?>
<?php get_footer(); ?>