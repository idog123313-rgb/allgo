<?php
/**
 * Li-Or Oz theme setup.
 *
 * @package lior-oz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load the theme stylesheet on the front end and in the editor.
 */
function lior_oz_setup() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'lior_oz_setup' );

function lior_oz_enqueue_styles() {
	wp_enqueue_style(
		'lior-oz-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'lior_oz_enqueue_styles' );

/**
 * Block styles the editor can pick from the Styles panel.
 */
function lior_oz_block_styles() {
	register_block_style( 'core/image', array( 'name' => 'arch', 'label' => __( 'קשת', 'lior-oz' ) ) );
	register_block_style( 'core/image', array( 'name' => 'book-cover', 'label' => __( 'כריכת ספר', 'lior-oz' ) ) );
	register_block_style( 'core/group', array( 'name' => 'curve-bottom', 'label' => __( 'קשת בתחתית', 'lior-oz' ) ) );
	register_block_style( 'core/post-template', array( 'name' => 'rule-list', 'label' => __( 'רשימה עם קווים', 'lior-oz' ) ) );
	register_block_style( 'core/quote', array( 'name' => 'opening-line', 'label' => __( 'משפט פתיחה', 'lior-oz' ) ) );
	register_block_style( 'core/post-template', array( 'name' => 'toc', 'label' => __( 'תוכן עניינים', 'lior-oz' ) ) );
	register_block_style( 'core/paragraph', array( 'name' => 'text-link', 'label' => __( 'קישור טקסט', 'lior-oz' ) ) );
}
add_action( 'init', 'lior_oz_block_styles' );

/**
 * Pattern category for the theme's own sections.
 */
function lior_oz_pattern_categories() {
	register_block_pattern_category( 'lior-oz', array( 'label' => __( 'ליאור עוז', 'lior-oz' ) ) );
}
add_action( 'init', 'lior_oz_pattern_categories' );
