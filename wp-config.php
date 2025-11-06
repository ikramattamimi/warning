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
define( 'DB_NAME', 'warking' );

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
define( 'AUTH_KEY',         'kI&CekV|L0RAq6~eg!.Wt*mVJaEtL+Z*!J6D$;qhQKY%X70WN.<pSCF kFZ|:#R@' );
define( 'SECURE_AUTH_KEY',  'x-Hoe AMDfJ&;fJE6q/0SA*tlnj,o6ST|/Jg$:-&l^QL|qoIu}N 8M(6G+4%Q61/' );
define( 'LOGGED_IN_KEY',    '8V=bdsedIbe*g6G!%/et0IrI4HzdYL]EnwgSi@X?qT-_}u#RLl9k{+.i{U=[E?qc' );
define( 'NONCE_KEY',        'z0y(<|Ngw#|CP^xCxPDonM%yA+-bkOf0|R!nG+U)16|60R/8Z8V=8.+5)EiXY6Nq' );
define( 'AUTH_SALT',        'h77rGmtD%4t_fw6du0M}GSjs7)E4ND:L5$>B/6p$)zS$p4jx^DlCvnm)s(1,:Uf]' );
define( 'SECURE_AUTH_SALT', ' r-#yTmYCQ[6]F&0.n MeSIXIvrX5=TLCNY?]hrK@8/OpC@R]06x+HB6iuG#)_d(' );
define( 'LOGGED_IN_SALT',   ',3%.$L3vv5`I/C5eg96*IuE%_bB@,(rC:r#d7jzw_DW^_2^:nU^/o7@@[h+$$_?W' );
define( 'NONCE_SALT',       'k&jtVp[^6,*v-dz>IrSBc1?zu2%Isz6D(C,Jif|N{ZU=8[CxaVdGvJ9%6W@2|6pv' );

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
