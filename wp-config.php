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
define( 'DB_NAME', 'mygem' );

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
define( 'AUTH_KEY',         'HTJ-kf]hY}z_^47y=y7^T>evnfX53i9v$i6^b7..LPF?#[QrFbdMCSPe6nooC jE' );
define( 'SECURE_AUTH_KEY',  'J#x6`~B`Y{sz3hJmZR^1uQ?/#{+ojwxOx?o$G@vVN5 @/%*]U!I{v$q.^P/fjM*%' );
define( 'LOGGED_IN_KEY',    'j?Opxsw3Q^^A3`ckiwP|i%+l+NG>mp0,cZ/q+N}7$}Sk]VEzmPJ^fj1:TT{$5j;?' );
define( 'NONCE_KEY',        '!djm}PGiDmm:ryQpB=f[)m/}`_Sxp!{s0$x@r Rz#rGxZO#e%}+S4902-.S^O{>W' );
define( 'AUTH_SALT',        'k42g9?0Jko@]j1G[;Khe8O:u!EUP:esf~fBoH[4f)P:LR^m3OtIdT$7VTm<4Q|2I' );
define( 'SECURE_AUTH_SALT', 'b>>?-G-x=H?upa}0Su>K-wG9~S6yX@F21A=Vj.~i?Q;!2GX,l!*egS4x7/ s`b7a' );
define( 'LOGGED_IN_SALT',   'd[(;VSccDyN@mqp#QEpSA^n67Yp$,_l>2G0qu-7k%a<l$,HJx2uaCoRvce873n8e' );
define( 'NONCE_SALT',       '@h]f.]pU@%/cKid%CO#`!]tZR@+R={xm./1!<[y0cM&Om`qn*Us.}On;O[oXWN)L' );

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
