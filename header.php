<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="趣味のテキストサイト">
  <meta charset="UTF-8" />
  <meta property="og:title" content="極小キロバイト文庫" />
  <meta property="og:type" content="website" />
  <meta property="og:url" content="https://89saba.zombie.jp/" />
  <meta property="og:image"
    content="https://res.cloudinary.com/de6lgx4lf/image/upload/v1753730253/OGP_img_zlvsjy.png" />
  <meta property="og:site_name" content="極小メガバイト宣言！" />
  <meta property="og:description" content="コンセプトパロディサイトの一つ" />
  <meta name="twitter:card" content="summary_large_image" />
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/destyle.css@1.0.15/destyle.css" />
  <script src="<?php echo get_template_directory_uri(); ?>/js/app.js"></script>
  <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
  <title>極小キロバイト文庫</title>
  <?php wp_head(); ?>
</head>

<body>
  <header>
    <h1><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo('name'); ?></h1></a><p><?php bloginfo('description'); ?></p>
    <nav>
    <ul>
    <?php
      wp_list_pages(array(
        'title_li' => '',
        'depth' => 1 // または必要に応じて調整
      ));
    ?>
    <li class="nav-open">▼</li>
    </ul>
    </nav>
    <nav class="menu-wrapper">
    <?php wp_nav_menu();?>
  </nav>
  </header>
  <main>