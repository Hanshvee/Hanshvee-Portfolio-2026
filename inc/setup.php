<?php
/**
 * Theme setup, assets, and block registration.
 *
 * @package Hanshvee_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports.
 */
function hanshvee_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
}
add_action( 'after_setup_theme', 'hanshvee_setup' );

/**
 * Enqueue the front-end stylesheet.
 *
 * Block themes do not load style.css on their own.
 */
function hanshvee_enqueue_assets() {
	wp_enqueue_style(
		'hanshvee-portfolio',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'hanshvee_enqueue_assets' );

/**
 * Register dynamic blocks that ship with the theme.
 */
function hanshvee_register_blocks() {
	$blocks = array(
		'site-header',
		'site-footer',
	);

	foreach ( $blocks as $block ) {
		register_block_type( get_template_directory() . '/blocks/' . $block );
	}
}
add_action( 'init', 'hanshvee_register_blocks' );
