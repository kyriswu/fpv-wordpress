<?php

/**
 * Plugin Name: FPV配置清单
 * Plugin URI:
 * Description: 用户搜索FPV配置清单
 * Version: 0.0.1
 * Author: kyris wu
 */

defined( 'ABSPATH' ) || exit;

function gutenberg_register_block_fpv() {

	if ( ! function_exists( 'register_block_type' ) ) {
		// Gutenberg is not active.
		return;
	}

	wp_register_script(
		'gutenberg-fpv-js',
		plugins_url( 'block.js', __FILE__ ),
		array( 'wp-blocks', 'wp-element', 'wp-editor', 'wp-data'),
		filemtime( plugin_dir_path( __FILE__ ) . 'block.js' )
	);

	wp_register_style(
		'gutenberg-fpv-css',
		plugins_url( 'style.css', __FILE__ ),
		array( ),
		filemtime( plugin_dir_path( __FILE__ ) . 'style.css' )
	);

	register_block_type( 'gutenberg-block/fpv', array(
		'style' => 'gutenberg-fpv-css',
		'editor_script' => 'gutenberg-fpv-js',
	) );

}
add_action( 'init', 'gutenberg_register_block_fpv' );
