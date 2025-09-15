<?php
add_action('wp_enqueue_scripts', function () {
  // Indlæs Hello parent CSS (temaet registrerer selv håndtaget)
  wp_enqueue_style('hello-elementor');

  // Indlæs child CSS med cache-busting via filemtime
  wp_enqueue_style(
    'hello-child',
    get_stylesheet_directory_uri() . '/style.css',
    array('hello-elementor'),
    filemtime(get_stylesheet_directory() . '/style.css')
  );
}, 20);