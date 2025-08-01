<?php
function inkflex_widgets_init() {
    register_sidebar(array(
        'name'          => 'サイドバー',
        'id'            => 'sidebar-1',
        'description'   => 'サイドバーウィジェットエリアです。',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget_title">',
        'after_title'   => '</h2>',
    ));
}
add_action( 'widgets_init', 'inkflex_widgets_init' );

// ウィジェットブロックエディタのサポートを明示（WordPress 5.8以降向け）
add_theme_support( 'widgets-block-editor' );
add_filter( 'use_widgets_block_editor', '__return_false' );

// functions.php に追加して埋め込みを有効化する（通常は不要）
add_action('init', function () {
  if (!current_theme_supports('embed')) {
    add_theme_support('embed');
  }
});