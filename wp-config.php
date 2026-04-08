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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'e@v3{hUc5x2WW?P>k!Xp_YS(+P),aCfv$7U0aV$x%{Apos:OdX&t19cotw!#p8u9' );
define( 'SECURE_AUTH_KEY',   '~<h;vca#)|@k`9G;nL0oAT2vN?#6!)W$IgE,%@H[_5=)([;G6>`,^22l$p21SXag' );
define( 'LOGGED_IN_KEY',     'K#X$[keAg<(8{c>9+H>BaqJ9uuxZ|h6JVN08TMuk^o1YlqnQEe}17OS3y4@cV`<{' );
define( 'NONCE_KEY',         'kY86vi*3{Vp3cjwJpkN3xM$F3jm-sMyYU+bk`!BV9{[GhtB*/g@r$1=$V*X-U{G|' );
define( 'AUTH_SALT',         '4#G41.)YU-}T1J@fk895qiPts.q8U47V$E|^i$WoOpn{|r|EsyQ~/XR43oC[ 7^_' );
define( 'SECURE_AUTH_SALT',  '!~FW1WT%;|e+b@tZ_H(c$[::n@RE:>fctuIW5T]9(>z;I*PVTw3=MY8Ng9H/nG@{' );
define( 'LOGGED_IN_SALT',    'VJkVrdBw7ZYw@#)6QZP:$7AW >MAjaX^=]B7{g%~<uv6>[sd*M`WFF]&n@)`KLB_' );
define( 'NONCE_SALT',        '$v6.Q6h$7PiC>qV;BW|A$yqU%PlT`pUo!X&GbGNG3_h<>V6}0*+`+}:@HN`ta^Jt' );
define( 'WP_CACHE_KEY_SALT', '>|ZpG.*m;v}|4nK9;~2nPTw.2y}G`$>|uMVvmpp,.0x_X6peXN|N7*=I4&gLC;9+' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
    define( 'WP_DISABLE_FATAL_ERROR_HANDLER', true );
	define( 'WP_DEBUG', true );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
