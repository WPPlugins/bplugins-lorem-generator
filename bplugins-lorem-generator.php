<?php
/**
 * Plugin Name: ShortCut and Dummy Text Generator
 * Description: Use Emmet like abbreviations to quickly create dummy content in Gutenberg. supports custom lorem word counts and block replacement.
 * Version: 1.0.1
 * Author: bPlugins
 * Author URI: https://bplugins.com
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain: bplugins-lorem-generator
 */

// ABS PATH
if ( !defined( 'ABSPATH' ) ) { exit; }

// Constant
define( 'RIFE_VERSION', isset( $_SERVER['HTTP_HOST'] ) && 'localhost' === $_SERVER['HTTP_HOST'] ? time() : '1.0.1' );
define( 'RIFE_DIR_URL', plugin_dir_url( __FILE__ ) );
define( 'RIFE_DIR_PATH', plugin_dir_path( __FILE__ ) );

if( !class_exists( 'RIFEPlugin' ) ){
	class RIFEPlugin{
		function __construct(){
			add_action( 'init', [ $this, 'onInit' ] );
		}

		function onInit(){
			register_block_type( __DIR__ . '/build' );
		}
	}
	new RIFEPlugin();
}