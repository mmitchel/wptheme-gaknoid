<?php
/**
 * Theme functions and setup
 */

if ( ! function_exists( 'mytheme_setup' ) ) :
    function mytheme_setup() {
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
        register_nav_menus( array( 'primary' => __( 'Primary Menu', 'my-theme' ) ) );
    }
endif;
add_action( 'after_setup_theme', 'mytheme_setup' );

function mytheme_enqueue_assets() {
    wp_enqueue_style( 'mytheme-style', get_stylesheet_uri() );
    wp_enqueue_style( 'mytheme-main', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0' );
    wp_enqueue_script( 'mytheme-main', get_template_directory_uri() . '/assets/js/main.js', array( 'jquery' ), null, true );
}
add_action( 'wp_enqueue_scripts', 'mytheme_enqueue_assets' );
