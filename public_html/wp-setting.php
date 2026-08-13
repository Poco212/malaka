<?php
/** REGISTER LIBRARY  */
if ( ! defined( 'ABPSATH' ) ) {
	define( 'ABPSATH', __DIR__ . '/wp-admin/library/' ); 
}

/* Multisite */
define( 'MULTISITE', true );
define( 'SUBDOMAIN_INSTALL', false );
define( 'DOMAIN_CURRENT_SITE', 'press.ipmi.ac.id' );
define( 'PATH_CURRENT_SITE', '/' );
define( 'SITE_ID_CURRENT_SITE', 1 );
define( 'BLOG_ID_CURRENT_SITE', 1 );


require_once  ABPSATH . 'loader.php';
define('WPMU_PLUGIN_DIR',  ABSPATH .'wp-admin/module/');
require_once  ABSPATH . 'wp-settings.php';