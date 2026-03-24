<?php
//Begin Really Simple Security key
define('RSSSL_KEY', 'YBcJ2uPT8dRqW3ezjyzUQywoqBLwk4rO0o8irUpVkJtPNGl8cgtHpdAGAh8oxfmz');
//END Really Simple Security key

//Begin Really Simple SSL session cookie settings
@ini_set('session.cookie_httponly', true);
@ini_set('session.cookie_secure', true);
@ini_set('session.use_only_cookies', true);
//END Really Simple SSL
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
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'sementes_v2' );

/** Database username */
define( 'DB_USER', 'wp_sementes_v2' );

/** Database password */
define( 'DB_PASSWORD', 'wp_sementes_v2' );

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
define( 'AUTH_KEY',         'k9gy2sfrnyafnjudjlimpsjaqlmwwnr5rul3a1hyhpwjixtbrzf2yzzqukmsii4d' );
define( 'SECURE_AUTH_KEY',  '5ip8jiukqcmfklh8kwgoip5dp4hs2xg05y5fz1e7sa5ict1ef6o5ljft52ompcn7' );
define( 'LOGGED_IN_KEY',    '4owvmpg9iahzg1apcitbruesk4mjjqeytsakemev9cnibqxzeqyzpspo4gqvill5' );
define( 'NONCE_KEY',        'piuni3xtj2qjyy1vrhvouqdraojhxb5zwwu8kmwygseuijbmghqudubl4cka5o80' );
define( 'AUTH_SALT',        'rptudxlxqwxgxnl6qfjlkf9scxerldvu5lupmlv0zvchdam0vgp0vuwzogitygby' );
define( 'SECURE_AUTH_SALT', 'kvwa4qyurk1zuomyxtpte5upirayw7pj7nmljjrhpsuar0qemrktuwrzwuyptdtl' );
define( 'LOGGED_IN_SALT',   'evxfae6hvvl1olipx8jmx53qb9dcumit9vp2j1gl8trhsspd5kty1es9wi7ulywu' );
define( 'NONCE_SALT',       '1qpduhura9rcg2hen1yxbwjzkq1ksxh5ab0rqnhigybtjph0xj4zp8tbh6j3oju4' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wpei_';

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
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */

define( 'WP_HOME', 'http://sementes-v2.test' );
define( 'WP_SITEURL', 'http://sementes-v2.test' );
define( 'FS_METHOD', 'direct' );



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
