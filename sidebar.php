<aside id="secondary" class="sidebar">
    <nav>
    <?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
      <?php dynamic_sidebar( 'sidebar-1' ); ?>
    <?php endif; ?>
    <?php get_search_form(); ?>
    </nav>
</aside>