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
define( 'DB_NAME', 'exondb' );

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
define( 'AUTH_KEY',         'yWsDbYg6,|6;L/s4V}1}d5{{Fe{H#|&Nmb#O;~2Pkq(Dl1VC,s/6;00FnKtD7RQ@' );
define( 'SECURE_AUTH_KEY',  'OMg|a*Sw)^FMskIh[au~?<W!iHkwn=NYh;mvbD,`wEjF}ff 0Q3Pspk=W0x-`/9T' );
define( 'LOGGED_IN_KEY',    ']{Qvk6-c}1yibf]q9Mlaej-6kEqS0R+1b*Idhw!3`X@>`<URwxv~GWRl9hET,y`c' );
define( 'NONCE_KEY',        'pj:g#o[on2z9)^^41I+60OmRT z#I]w-w i.2Sq}5[~]A-K#Vl(b.?J Ta!Hq1lh' );
define( 'AUTH_SALT',        'c%My=kb<C8Ilhe h%f`26PgOL&/G,CwW5Fec8rm6)1/pTSB/#Z7gJrNE-YT;(v&2' );
define( 'SECURE_AUTH_SALT', 'Zi$d1S8:m%Q[Z$8vXf;y3HEf_$vso~9[by&9Y/z~Y(t:S3#(|JCW9_73RJ=C6q5E' );
define( 'LOGGED_IN_SALT',   '?i*b# +fTUT id:{f2u57 N48l5zzVB {]@h{+swVK2@L%0HUYud3&}P9sHkaQJc' );
define( 'NONCE_SALT',       'ERywuBt&g5c${%0W=yiPB6gD@/T )CPqvJa1LeX~lp?H{7 ibsEe%j^%3O0mn/(%' );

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
