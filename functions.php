<?php

add_action( 'after_setup_theme', 'tailwind_theme_setup' );
/**
 * Theme setup.
 */
function tailwind_theme_setup() {
	add_theme_support( 'title-tag' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'tailwind' ),
		)
	);

	// add_theme_support(
	// 	'html5',
	// 	array(
	// 		'search-form',
	// 		'comment-form',
	// 		'comment-list',
	// 		'gallery',
	// 		'caption',
	// 	)
	// );

	add_theme_support( 'custom-logo' );
	add_theme_support( 'post-thumbnails' );
}

add_action( 'wp_enqueue_scripts', 'tailwind_enqueue_styles' );
function tailwind_enqueue_styles(): void {
	// Enqueue Inter Google Font.
	wp_enqueue_style( 'inter', 'https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap' );

	// Enqueue style.css with version based on last modified time
	$css_path    = '/style.css';
	$css_uri     = get_stylesheet_directory_uri() . $css_path;
	$css_version = filemtime( get_stylesheet_directory() . $css_path );

	wp_enqueue_style( 'tailwind', $css_uri, [], $css_version );
}

//add_action( 'wp_enqueue_scripts', 'remove_block_library_css' );
/**
 * Remove Gutenberg Block Library CSS from loading on the frontend
 */
function remove_block_library_css() {
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    // wp_dequeue_style( 'wc-block-style' ); // Remove WooCommerce block CSS if using WooCommerce
}
