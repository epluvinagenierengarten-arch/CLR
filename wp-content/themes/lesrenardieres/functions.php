<?php
/**
 * Thème Les Renardières
 */

// Charge la police des titres (Cormorant Garamond) et style.css sur le site.
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'lesrenardieres-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'lesrenardieres-style',
		get_stylesheet_uri(),
		array( 'lesrenardieres-fonts' ),
		wp_get_theme()->get( 'Version' )
	);
} );

// Applique aussi la police et style.css dans l'éditeur de site.
add_action( 'after_setup_theme', function () {
	add_editor_style( array(
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&display=swap',
		'style.css',
	) );
} );
