<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function arena_wisata_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'arena-wisata' ),
    ) );
}
add_action( 'after_setup_theme', 'arena_wisata_setup' );

function arena_wisata_enqueue_assets() {
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();

    wp_enqueue_style(
        'arena-wisata-style',
        get_stylesheet_uri(),
        array(),
        filemtime( $theme_dir . '/style.css' )
    );

    wp_enqueue_style(
        'arena-wisata-main',
        $theme_uri . '/assets/css/main.css',
        array( 'arena-wisata-style' ),
        filemtime( $theme_dir . '/assets/css/main.css' )
    );

    wp_enqueue_script(
        'arena-wisata-main',
        $theme_uri . '/assets/js/main.js',
        array(),
        filemtime( $theme_dir . '/assets/js/main.js' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'arena_wisata_enqueue_assets' );