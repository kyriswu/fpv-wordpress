<?php

/**
 * Plugin Name: FPV配置清单
 * Plugin URI:
 * Description: 用户搜索FPV配置清单
 * Version: 0.0.1
 * Author: kyris wu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load all translations for our plugin from the MO file.

add_action( 'init', 'gutenberg_examples_05_load_textdomain' );

function gutenberg_examples_05_load_textdomain() {
	load_plugin_textdomain( 'gutenberg-examples', false, basename( __DIR__ ) . '/languages' );
}
 * */

/**
 * Registers all block assets so that they can be enqueued through Gutenberg in
 * the corresponding context.
 *
 * Passes translations to JavaScript.
 */
function gutenberg_register_block_fpvpartslist() {

	if ( ! function_exists( 'register_block_type' ) ) {
		// Gutenberg is not active.
		return;
	}

	wp_register_script(
		'gutenberg-fpvpartslist',
		plugins_url( 'block.js', __FILE__ ),
		array( 'wp-blocks', 'wp-i18n', 'wp-element', 'wp-editor', 'underscore' ),
		filemtime( plugin_dir_path( __FILE__ ) . 'block.js' )
	);

	wp_register_style(
		'gutenberg-fpvpartslist',
		plugins_url( 'style.css', __FILE__ ),
		array( ),
		filemtime( plugin_dir_path( __FILE__ ) . 'style.css' )
	);

	register_block_type( 'gutenberg-examples/example-05-recipe-card', array(
		'style' => 'gutenberg-fpvpartslist',
		'editor_script' => 'gutenberg-fpvpartslist',
	) );

//  if ( function_exists( 'wp_set_script_translations' ) ) {
//    /**
//     * May be extended to wp_set_script_translations( 'my-handle', 'my-domain',
//     * plugin_dir_path( MY_PLUGIN ) . 'languages' ) ). For details see
//     * https://make.wordpress.org/core/2018/11/09/new-javascript-i18n-support-in-wordpress/
//     */
//    wp_set_script_translations( 'gutenberg-examples-05', 'gutenberg-examples' );
//  }

}
add_action( 'init', 'gutenberg_register_block_fpvpartslist' );
