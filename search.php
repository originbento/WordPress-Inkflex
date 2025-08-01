<?php get_header(); ?>
    <section>
<?php if ( have_posts() ) : ?>
          <?php while ( have_posts() ) : the_post(); ?>
      <article>
      <h2><?php echo get_search_query(); ?> の検索結果</h2>
      <time>⏰<?php the_time('Y/m/d'); ?></time>
      <span>👤<?php the_author(); ?></span>
      <?php the_excerpt(); ?>
      <?php endwhile; ?>
        <?php else : ?>
          <p>検索キーワードに該当する記事がありませんでした。</p>
        <?php endif; ?>
      </article>
      </section>
  <?php get_sidebar(); ?>
<?php get_footer(); ?>