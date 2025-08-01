<?php get_header(); ?>
    <section class="page-404">

      <article>
      <h2>404 NOT FOUND</h2>
      <p>お探しのページは見つかりませんでした</p>
      <p><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップに戻る</a></p>
      </article>
      </section>
  <?php get_sidebar(); ?>
<?php get_footer(); ?>