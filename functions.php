<?php
/**
 * Enqueue the child theme stylesheet after the parent theme styles.
 */
function flacso_uruguay_theme_enqueue_styles() {
	wp_enqueue_style(
		'flacso-uruguay-theme',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'flacso_uruguay_theme_enqueue_styles', 20 );
