<?php
/**
 * Base du thème Motaphoto
 */

function motaphoto_setup() {
    add_theme_support( 'title-tag' );

    register_nav_menu( 'primary', __( 'Menu principal', 'motaphoto' ) );
    register_nav_menu( 'footer', __( 'Menu pied de page', 'motaphoto' ) );
}
add_action( 'after_setup_theme', 'motaphoto_setup' );

function motaphoto_enqueue_styles() {
    wp_enqueue_style( 'motaphoto-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'motaphoto_enqueue_styles' );