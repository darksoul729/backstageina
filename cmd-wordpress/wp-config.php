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
define( 'DB_NAME', 'backstage' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',         '!#{faR{8_EFc9;A{2h$g%yGv[z,-k5ASp38pL9x(w=f$/W-qG #Q ShtaF~[niwY' );
define( 'SECURE_AUTH_KEY',  '0CxaV;W]tJ.H()xxGLZ%98)P+2N1r$TUN@lP1x}tbs!c+S1(kz5Ns4)BVqG78ZLt' );
define( 'LOGGED_IN_KEY',    '>eJ*VPm+?i>u6Nt.u?UKIelcy?[Ib_!Y~x+jor3u~1pwxAFH(|$Q%/j@?mq7r4FF' );
define( 'NONCE_KEY',        '6T[)FGb)m,)</qDn4>8M5t3+a[@V/tHH.[o;,]iVAtTk`S5%W]py{2ncoT}&z&b+' );
define( 'AUTH_SALT',        '5D:}aGKFSx1<T`$![2iDQmVKByQcZD[n}&x^DKc=Ap!nHW*{(^me|x3d{ #[Sh~Y' );
define( 'SECURE_AUTH_SALT', ' Y9J?<;uM;!99:DGt~68SIw0X8px*qCj!QgWZ!pgBS^%u-Ah-5$e`&zDphUMdYHg' );
define( 'LOGGED_IN_SALT',   'k_~o:pfd0QixjT);{=9b,+rr72-CI!7x/Z5elc4t$HoN* N@O}mYj7$sQ>RHHy`4' );
define( 'NONCE_SALT',       'v@cDee!@zBF%6>LjIuESlb8I2EmV)D0190<_}h7a&JMy.Brc5.N7{z)$<_$RZ^MF' );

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

/* Add any custom values between this line and the "stop editing" line. */

// Izinkan React frontend mengakses REST API WordPress

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
