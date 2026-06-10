<?php
/**
 * Elite Space Theme functions and definitions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function elite_space_theme_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // Register Navigation Menus
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'elite-space-theme' ),
    ) );

    // Switch default core markup for search form, comment form, and comments to output valid HTML5.
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
}
add_action( 'after_setup_theme', 'elite_space_theme_setup' );

/**
 * Enqueue scripts and styles.
 */
function elite_space_theme_scripts() {
    // Google Fonts (Orbitron and Inter)
    wp_enqueue_style( 'elite-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Orbitron:wght@500;700;900&display=swap', array(), null );

    // Theme stylesheet
    wp_enqueue_style( 'elite-space-theme-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );

    // Optional: add a script here if needed
}
add_action( 'wp_enqueue_scripts', 'elite_space_theme_scripts' );
