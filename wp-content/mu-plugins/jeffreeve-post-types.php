<?php

function jeffreeve_post_types() {

  register_post_type('work', array(
    'supports' => array('title', 'editor', 'thumbnail'),
    'public' => true,
    'show_in_nav_menus' => true,
    'labels' => array(
      'name' => 'Work',
      'add_new_item' => 'Work',
      'edit_item' => 'Work',
      'all_items' => 'Work',
      'singular_name' => 'Work',
    ),
    'menu_icon' => 'dashicons-admin-site'
  ));
}

add_action('init', 'jeffreeve_post_types');