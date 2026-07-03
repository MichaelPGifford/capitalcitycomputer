<?php

@ini_set( 'upload_max_size', '5M' );
@ini_set( 'post_max_size', '5M' );
@ini_set( 'max_execution_time', '300' );

/**
 * Register the theme's supported features.
 */
function ccc_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'style', 'script', 'search-form', 'gallery', 'caption' ) );
}
add_action( 'after_setup_theme', 'ccc_theme_setup' );

/**
 * Enqueue the compiled stylesheet and script.
 *
 * The asset version is derived from the file's modification time so browsers
 * automatically pick up a fresh copy whenever the build changes.
 */
function ccc_theme_scripts() {
    $css_path = get_template_directory() . '/dist/app.css';
    $js_path  = get_template_directory() . '/dist/app.js';

    $css_version = file_exists( $css_path ) ? filemtime( $css_path ) : '1.1.0';
    $js_version  = file_exists( $js_path ) ? filemtime( $js_path ) : '1.1.0';

    wp_enqueue_style( 'ccc-style', get_template_directory_uri() . '/dist/app.css', array(), $css_version, 'all' );

    wp_enqueue_script( 'jquery' );
    wp_enqueue_script( 'ccc-app', get_template_directory_uri() . '/dist/app.js', array( 'jquery' ), $js_version, true );
}
add_action( 'wp_enqueue_scripts', 'ccc_theme_scripts' );

/**
 * Route child pages to a template stored under a folder named after their
 * top-level parent, e.g. a child of "services" resolves to
 * services/page-{slug}.php. This keeps service sub-pages grouped on disk.
 */
add_filter( 'page_template', function ( $template ) {
    global $post;

    if ( $post && $post->post_parent ) {
        $ancestors = get_post_ancestors( $post->ID );

        // get_post_ancestors() orders ancestors from closest parent to the
        // top-level page, so the top-level parent is the last element.
        $top_parent_id = end( $ancestors );
        $parent        = get_post( $top_parent_id );

        if ( $parent ) {
            $child_template = locate_template( array(
                $parent->post_name . '/page-' . $post->post_name . '.php',
                $parent->post_name . '/page-' . $post->ID . '.php',
                $parent->post_name . '/page.php',
            ) );

            if ( $child_template ) {
                return $child_template;
            }
        }
    }

    return $template;
} );
