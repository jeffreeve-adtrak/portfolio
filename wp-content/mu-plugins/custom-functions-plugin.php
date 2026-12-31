<?php 

//##########################################################################
// General
//##########################################################################

// Get theme_uri
//
function theme_uri() {
    return get_theme_file_uri();
  }

// Add slug as a body class
//
function add_slug_body_class( $classes ) {
    global $post;
    if ( isset( $post ) ) {
      if ( !is_front_page() ) {
        $classes[] = $post->post_type . '-' . $post->post_name;
      }
    }
    return $classes;
  }
  add_filter( 'body_class', 'add_slug_body_class' );

//##########################################################################
// Add odd / even classes to odd / even posts
//##########################################################################

function oddeven_post_class ( $classes ) {
  global $current_class;
  $classes[] = $current_class;
  $current_class = ($current_class == 'odd') ? 'even' : 'odd';
  return $classes;
}
add_filter ( 'post_class' , 'oddeven_post_class' );
global $current_class;
$current_class = 'odd';

//##########################################################################
// Allow SVG file types to be uploaded to WP
//##########################################################################

function my_myme_types($mime_types){
  $mime_types['svg'] = 'image/svg+xml'; //Adding svg extension
  return $mime_types;
}
add_filter('upload_mimes', 'my_myme_types', 1, 1);

//##########################################################################
// Nav menus
//##########################################################################

// Register custom menu
//
function register_custom_nav_menus() {
	register_nav_menus( array(
		'main-menu' => 'Header Menu'
	) );
}
add_action( 'after_setup_theme', 'register_custom_nav_menus' );

// Active nav class
//
function special_nav_class ($classes, $item) {
  if (in_array('current-menu-item', $classes) ){
    $classes[] = 'is--active ';
  }
  return $classes;
}
add_filter('nav_menu_css_class' , 'special_nav_class' , 10 , 2);

//##########################################################################
// Image breakpoints
//##########################################################################

function mobileLandscapeBreakpoint() {
    return "479px";
  }
  
  function tabletBreakpoint() {
    return "767px";
  }
  
  function desktopBreakpoint() {
    return "991px";
  }
  
  function wideBreakpoint() {
    return "1199px";
  }

//##########################################################################
// Emojis
//##########################################################################

// Remove WP emojis
//
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );

//##########################################################################
// ACF
//##########################################################################

// Add ACF options page
//
if( function_exists('acf_add_options_page') ) {
	acf_add_options_page();
}

// Set custom image sizes
//
add_image_size( 'project_item_lg', 1440, 810, true );
add_image_size( 'project_item_md', 960, 540, true );
add_image_size( 'project_item_sm', 480, 270, true );

// //##########################################################################
// // Edit the WYSIWYG editor
// //##########################################################################

// add_filter('tiny_mce_before_init', 'my_mce4_options');

// function wpb_mce_buttons_2($buttons) {
//   array_unshift($buttons, 'styleselect');
//   return $buttons;
// }
// add_filter('mce_buttons_2', 'wpb_mce_buttons_2');

// // Callback function to filter the MCE settings
// //
// function my_mce_before_init_insert_formats( $init_array ) {

//       $style_formats = array(

//         array(
//             'title' => 'Yellow',
//             'inline' => 'span',
//             'classes' => 'link link--proximity link--yellow',
//             'wrapper' => false,
//         ),
//           array(
//             'title' => 'Pink',
//             'inline' => 'span',
//             'classes' => 'link link--proximity link--pink',
//             'wrapper' => false,
//         ),
//           array(
//             'title' => 'Steel',
//             'inline' => 'span',
//             'classes' => 'link link--proximity link--steel',
//             'wrapper' => false,
//         ),
//           array(
//             'title' => 'Teal',
//             'inline' => 'span',
//             'classes' => 'link link--proximity link--teal',
//             'wrapper' => false,
//         ),
//           array(
//             'title' => 'White',
//             'inline' => 'span',
//             'classes' => 'link link--proximity link--light',
//             'wrapper' => false,
//         ),
//           array(
//             'title' => 'Dark',
//             'inline' => 'span',
//             'classes' => 'link link--proximity link--dark',
//             'wrapper' => false,
//         ),
//       );
//       // Insert the array, JSON ENCODED, into 'style_formats'
//       $init_array['style_formats'] = json_encode( $style_formats );

//       return $init_array;

//   }
//   // Attach callback to 'tiny_mce_before_init'
//   add_filter( 'tiny_mce_before_init', 'my_mce_before_init_insert_formats' );

//   remove_filter('the_content', 'wpautop')
// ?>
