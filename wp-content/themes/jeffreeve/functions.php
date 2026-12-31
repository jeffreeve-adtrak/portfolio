<?php

//##########################################################################
// Styles
//##########################################################################

function jr_styles() {
// remove microtime when live (prevents caching in browser)
wp_enqueue_style('dist_styles', get_template_directory_uri() . '/dist/styles.css', NULL, microtime());
}
add_action('wp_enqueue_scripts', 'jr_styles');

//##########################################################################
// Scripts
//##########################################################################

function jr_scripts() {
// wp_deregister_script('jquery');
wp_enqueue_script('main', get_template_directory_uri() . '/dist/bundle.js', array(), NULL, true);
// wp_enqueue_script('midnight', get_template_directory_uri() . '/js/vendor/midnight.jquery.min.js', array('jquery'), NULL, true);
// wp_enqueue_script('local', get_template_directory_uri() . '/js/local.js', array(), NULL, true);
}
add_action('wp_enqueue_scripts', 'jr_scripts');

//##########################################################################
// Gutenberg
//##########################################################################

// Disable for posts
//
add_filter('use_block_editor_for_post', '__return_false', 10);

// Disable for post types
//
add_filter('use_block_editor_for_post_type', '__return_false', 10);

//##########################################################################
// Admin bar
//##########################################################################

// Disable admin bar
//
// add_filter('show_admin_bar', '__return_false' );

//##########################################################################
// Contact form 7
//##########################################################################

// Disable auto <p> tags
//
add_filter('wpcf7_autop_or_not', '__return_false');


// Remove span that wraps <input>
//
add_filter('wpcf7_form_elements', function($content) {
  $content = preg_replace('/<(span).*?class="\s*(?:.*\s)?wpcf7-form-control-wrap(?:\s[^"]+)?\s*"[^\>]*>(.*)<\/\1>/i', '\2', $content);

  return $content;
});

//##########################################################################
// Disable file edit in back end
//##########################################################################

define('DISALLOW_FILE_EDIT', true);

//##########################################################################
// Remove version numbers
//##########################################################################

// remove version from head
remove_action('wp_head', 'wp_generator');

// remove version from rss
add_filter('the_generator', '__return_empty_string');

// remove version from scripts and styles
function shapeSpace_remove_version_scripts_styles($src) {
	if (strpos($src, 'ver=')) {
		$src = remove_query_arg('ver', $src);
	}
	return $src;
}
add_filter('style_loader_src', 'shapeSpace_remove_version_scripts_styles', 9999);
add_filter('script_loader_src', 'shapeSpace_remove_version_scripts_styles', 9999);