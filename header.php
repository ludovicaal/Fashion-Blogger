<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
 <?php wp_head(); ?>
</head>
<body>
  <header>
  <div class="container nav">
    <a class="brand" href="<?php echo home_url(); ?>" aria-label="Home Fashion Diary">
      <span class="logo" aria-hidden="true">A</span>
      <span class="title">
        <strong>Alessia R.</strong>
        <span>fashion blogger · instagram creator</span>
      </span>
    </a>
    <nav class="navlinks" aria-label="Menu">
      <?php
        wp_nav_menu( array(
            'theme_location' => 'primary',
            'container'      => false,
            'fallback_cb'    => false,
            'items_wrap'     => '%3$s', // niente <ul>, usiamo direttamente i <a> (lo stile li prende lo stesso)
        ) );
      ?>
    </nav>
  </div>
</header>