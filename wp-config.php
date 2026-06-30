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
define( 'DB_NAME', 'meridian_website' );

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
define( 'AUTH_KEY',         'a%jO2.q{[5w5t25SsBZ?N$32ntE`.Wm^HkwB:E3WP Qt/f@9:l8N@,^p}&Au3|5a' );
define( 'SECURE_AUTH_KEY',  'r>$9:s.8t8c]E!,Qtw_x$--]bH3fPFT@N6v9RUsj8ZC~mT3_TF)W*N1(~{A-tpO~' );
define( 'LOGGED_IN_KEY',    'E]0G&kUYVOld,SO]zW*vm]iPY2&/&R]]KC$F =U_+_Z_)B]esqnv/_?hFf$q:T8*' );
define( 'NONCE_KEY',        '|A|LrH[lwFf23|n.eIghs;C-oat.H!LH~6M5h[@3`8{M=m]<,_c<<e1XzD3FIUsv' );
define( 'AUTH_SALT',        '8#u~Osa1h+ufTvt>]vwM);A_3,coTOh#o6z=cCqQqvj-Ukw_>3uC{~/Ud]}>7{;[' );
define( 'SECURE_AUTH_SALT', 'hVni&O4lGx(Js2*jO}n0o:w**Lv=zS4P=!YH@.-ipgRju+VMW)O+,M+]E1?&T[)u' );
define( 'LOGGED_IN_SALT',   'x)U<x8jP?7h Lp|Y7~W5{n8,F7zEW&#g$q7vMz_&.V?&iD[Q+@<5Y64M`,tl.LM|' );
define( 'NONCE_SALT',       'vsN6X[Hq)2d>2ffXv[&Us.x-,Ic1kZ=UoqNq+M&r~2H(c%Oj;j*jx7--8!wSb0D*' );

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
