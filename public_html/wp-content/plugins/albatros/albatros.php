<?php

/**
 * @package karim_engine
 * @link    https://developer.wordpress.org/themes/basics/theme-functions/
 */
/*
Plugin Name: Aviarium - Albatros
Plugin URI: https://almuhdilkarim.com/
Description: Event Management module, based on rozard development framework .  
Version: 0.0.1
Author: Al Muhdil Karim
Author URI: https://almuhdilkarim.com/karim-engine/
License: Copyright @ Al Muhdil Karim, Distriuted by Lektor Media Utama
Text Domain: karim
*/




// Make sure we don't expose any info if called directly
if ( ! function_exists( 'add_action' ) ) 
{
    echo 'Hi there!  I\'m just a extended module, not much I can do when called directly.';
    exit;
}

// Abort if this file is called directly
if ( ! defined( 'ABSPATH' ) ) 
{
    die;
}

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}



// VERSIONING
define( 'KARIM_ALBATROS', '0.0.1' );
define( 'KARIM_ALBATROS_WP_VERSION', '1.0' );



function albatros_activation(){
    require_once plugin_dir_path( __FILE__ ) . 'include/activation.php';
	albatros_activation::activate();
}
register_activation_hook( __FILE__, 'albatros_activation' );


function albatros_deactivation(){
    require_once plugin_dir_path( __FILE__ ) . 'include/deactivation.php';
    albatros_deactivation::deactivate();
}
register_deactivation_hook( __FILE__, 'albatros_deactivation' );


function albatros_uninstall(){
    require_once plugin_dir_path( __FILE__ ) . 'include/uninstall.php';
    albatros_uninstall::uninstall();
}
register_deactivation_hook( __FILE__, 'albatros_uninstall' );



function albatros_initialize() {
    define( 'alb_dir', plugin_dir_path( __FILE__ ) );
    define( 'alb_url', plugins_url( basename(dirname(__FILE__) ) ) . '/');
    require_once plugin_dir_path( __FILE__ ) . 'include/initialize.php';
    albatros_loader::init();
}
albatros_initialize();
