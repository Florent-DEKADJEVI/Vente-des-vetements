<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'tout' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         '`` K@[aMiA1g(edsD69cW%%_{?e%S/@Z6g$#ylbAE#:HK+}g;|E+]g2pf)?d2QPB' );
define( 'SECURE_AUTH_KEY',  'EoQkIyh|tB=lRI_r53vjSG32Mfl(qTO6Z9.neSaRZ0yZI0g3aTessYFYAQ)Q_J%W' );
define( 'LOGGED_IN_KEY',    ']-oSXLO>tXw^IZ+Cj^&q.mbZ@T^&SFHOz#BTAM*`}p&b 6l}8zq8)au@JwWKDzTP' );
define( 'NONCE_KEY',        'K7MPl-)N.U+.T]5}ff7p@6Z-Z8Ko10*S2B~<:qZ,]fK%lrLz14(hM`AEIgCTw?r+' );
define( 'AUTH_SALT',        'rld]{=sX<Sse[$4]acVxk=5dw{s;7[g(qC<Sf#A_:+DT 6|evcTX7C kva >S4|1' );
define( 'SECURE_AUTH_SALT', ',yxa;E45-Kkie%`D7dg6&|^/S9]O%?4Xd?uW0{8NCj:28h` k|U2U7cX6UXo~zxq' );
define( 'LOGGED_IN_SALT',   'K1dZGL?{d<QI%Y_uPTv9,wIgG^v&FH`YzhL)+tJU(O)tF-c-~07wvn$%W6X/F L9' );
define( 'NONCE_SALT',       'K<{5#0F2/&/Tw{Dp&i<*<P_c#iV+x:-)(Z>d$iR90kj(L6;XFW.Yr!z%Xq?C,ks.' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
