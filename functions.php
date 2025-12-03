<?php
/**
 * Theme functions and definitions
 *
 * @package HelloElementorChild
 */

/**
 * Load child theme css and optional scripts
 *
 * @return void
 */

function hello_elementor_child_enqueue_scripts() {
	wp_enqueue_style(
		'hello-elementor-child-style',
		get_stylesheet_directory_uri() . '/style.css',
		[
			'hello-elementor-theme-style',
		],
		rand()
	);
	
	wp_enqueue_style( 'slick-css', get_stylesheet_directory_uri() . '/css/slick.css');
	
	wp_enqueue_script( 'slick-js', get_stylesheet_directory_uri() . '/js/slick.min.js', array( 'jquery' ), '', true );
	wp_enqueue_script( 'custom-js', get_stylesheet_directory_uri() . '/js/function.js', array( 'jquery' ), '', true );
	
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_child_enqueue_scripts', 20 );