<?php

/**
 * @package karim_engine
 * @link    https://developer.wordpress.org/themes/basics/theme-functions/
 */
/*
Plugin Name: Aviarium - Cuckoo
Plugin URI: https://almuhdilkarim.com/
Description: Shoop Package for book publishing management module.  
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
define( 'KARIM_CUCKOO', '0.0.1' );
define( 'KARIM_CUCKOO_WP_VERSION', '1.0' );



function cuckoo_activation(){
    require_once plugin_dir_path( __FILE__ ) . 'include/activation.php';
	cuckoo_activation::activate();
}
register_activation_hook( __FILE__, 'cuckoo_activation' );


function cuckoo_deactivation(){
    require_once plugin_dir_path( __FILE__ ) . 'include/deactivation.php';
    cuckoo_deactivation::deactivate();
}
register_deactivation_hook( __FILE__, 'cuckoo_deactivation' );


function cuckoo_uninstall(){
    require_once plugin_dir_path( __FILE__ ) . 'include/uninstall.php';
    cuckoo_uninstall::uninstall();
}
register_deactivation_hook( __FILE__, 'cuckoo_uninstall' );



function cuckoo_initialize() {
    define( 'cuc_dir', plugin_dir_path( __FILE__ ) );
    define( 'cuc_url', plugins_url( basename(dirname(__FILE__) ) ) . '/');
    require_once plugin_dir_path( __FILE__ ) . 'include/initialize.php';
    cuckoo_loader::init();
}
cuckoo_initialize();
