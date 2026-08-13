<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'pressipmiac_wp_op4to' );

/** Database username */
define( 'DB_USER', 'pressipmiac_wp_tveog' );

/** Database password */
define( 'DB_PASSWORD', '&ymW!v5pa3g1IN9s' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3306' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY', 'tTa/d-]w*)rm002ZV227l8[QvcB:z59zm7m1Kn*#nM&~1I&8a38qo-kC7C|2BT-s');
define('SECURE_AUTH_KEY', '7t440~5-6L)h1ZKAt7aZiL5&n5;V22[0GDq7ww)hg)nUDQkED)adFGV)i[0|REx)');
define('LOGGED_IN_KEY', 'xsmcI8)y5a36!At|[3nI13)8~4@]v76TX1-u4OY7Qn!L5TF(y;)f:6:~m7~~[onn');
define('NONCE_KEY', 'D*cE21_|A0gY&PjrKEraz_xMS6_TU*1m0Ag6!iBAwZo/;*4(Yt5j-[&61M7D3K72');
define('AUTH_SALT', 'j2w;[(hCQ3@TYNl8#1C576WDkams[89YyF6/;RLD]TZSK_42z[aCtM-J3p+|q%+X');
define('SECURE_AUTH_SALT', '5/lK1A%:GacCPzL+80FwJQi:54ce5_tr75029;-qy~rQ7A+yccDbmX6W7SBWc]6#');
define('LOGGED_IN_SALT', ']5fso(;h6[!ox&:2Uf5ngd;cFn;Bl6-KXnLM#2b|%J:0tV[w23s|lWua_U19jp(D');
define('NONCE_SALT', '2h7|0Nx[#V5WfwV5(Nl3+gRhJoe#8C7k%(9%)9)Dx_080e0[05V%H_X9Ey~ca/Hy');


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = '1YagAuB_';


/* Add any custom values between this line and the "stop editing" line. */

define('WP_ALLOW_MULTISITE', true);
/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-setting.php';
