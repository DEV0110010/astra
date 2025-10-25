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
define( 'AUTH_KEY',          'd#z$LC3r?u#t7O%lIX8>f.Qi~I7fx-/:#1L0hq87ur|aCYF;BLkC~fZNj1C~sRez' );
define( 'SECURE_AUTH_KEY',   'gxLXLgxW,h|r7l_f&I<UY|O}@o%OMQo|M(;5<C{2t`9aKCmC8;Im|EVFpQxeltw&' );
define( 'LOGGED_IN_KEY',     'F!sLq]-&[oC^o?(sR`m![{X_6o56v=8cK`:G 22Lbx[ QfmI86PC=qim4*PN}:I1' );
define( 'NONCE_KEY',         'v]^uF5G=@jnGrB2]lMDYOA5he;QaXF*)p1D#l=bZ_7vt37@ cg2/A*~,TeJP3lRO' );
define( 'AUTH_SALT',         'f&<]vL@3U:O/4OJI;KhP1P52sT%Tn$Q`|I? Y>.s4;Lfq3+Hm,X2YooolRsDPmY3' );
define( 'SECURE_AUTH_SALT',  '0wLd[~oyZagu;%S7oD=6A(k/UC)&2>U>cn986xVG>o)pI*h+UQIno( BxqU c3q`' );
define( 'LOGGED_IN_SALT',    'r)^|-cmqP{)y%DsKrI#sK1,eT0Dq$Jsi;9u+W|UoxS#uJ=YhM jWDXy//0oNYUud' );
define( 'NONCE_SALT',        '/^c9G(r)1.a=)s_+JhEvWD&HkmjD.y-!-uLKEx{3f*A 3#x4d*M!-+L7HofXG>:d' );
define( 'WP_CACHE_KEY_SALT', 'nHE. v0$fz>jR2|cJge/7.ZSYu|F-YER6?E0}^%Ixz)m`/ze4;#gn;(4sN.R3w$7' );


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
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
