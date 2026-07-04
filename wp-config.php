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
define( 'AUTH_KEY',          'U^LyVz*Ln%$qjR_:#&q0f +WwVMlqG{-Z8!bEVE3B,WJCJT{D9;kG{%LyS[We3)z' );
define( 'SECURE_AUTH_KEY',   'JN9j%PG&rfvMa$&Zp.L*n7w6)EF}9Ej#;h&hpy9<>zj/&3Q}rq!Z!P|<-.$,lIbg' );
define( 'LOGGED_IN_KEY',     '%;+k}$Kpdn8i&i!pA=MdqNJClFb@o+8V` 4q9&KK~ostnScO|xx2b$<0}k?wYDqA' );
define( 'NONCE_KEY',         '_vkh{$tUAIw97m;ipeNH0F=de~xWSc=_YMyB<Ne!B-.%RPsIbF/ZO^kP10}gkb|Q' );
define( 'AUTH_SALT',         'qrv+flmVtF#L/(3&9xqCWbzOPNh#^TgI~vstAQX@3~@o0`6V?|j4L5p,%du9b<W~' );
define( 'SECURE_AUTH_SALT',  'D%YF:aDslK.gwa<N![bir<o8@LnoH ci`[>9O5ijg~4P0^U2h@FF+-RRaHoTx,sa' );
define( 'LOGGED_IN_SALT',    'UF~[a|NAY&Jz|`]@ SHS9CqSdxPy?}@PMFQ3:1IfOynY-+NipeoZ^yTXN{Y[-c,o' );
define( 'NONCE_SALT',        '?hGJ}3Z_g]mP0wA-/vS]EM@j:wT$6-(grB;3&{$68T4gt#b>&BkdcACj<W4(s37x' );
define( 'WP_CACHE_KEY_SALT', 'R]-!@/^YcR!a<xJ=~C|dmit{&rVsM~fx-U-p]j3j|4`JdSLr|>/w+:t(]*LLg2z/' );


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
