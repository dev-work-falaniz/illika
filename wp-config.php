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
define( 'DB_NAME', "db_illika_deluxe" );

/** Database username */
define( 'DB_USER', "root" );

/** Database password */
define( 'DB_PASSWORD', "root" );

/** Database hostname */
define( 'DB_HOST', "localhost" );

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
define( 'AUTH_KEY',         'o9pv.~N{`]24-~4d?T80wGx#n,2Ty/)K*UAv`J>Xr}SSjwt]=S.kxea;n?[oyIW&' );
define( 'SECURE_AUTH_KEY',  '[<d`$Yg<w]f+ 4/&I1,#)kgH9dD]mo7e`|mQgTmO*8y,v)Up5T`Ue&m532n0/u^:' );
define( 'LOGGED_IN_KEY',    '7e}[yXPQlHn7A/3,5Qp@i-7G{ <ag?[/.4;A9*dHq6zj=kc6UH.&_v6OAe{47N<F' );
define( 'NONCE_KEY',        '`OUah^?R@(=9]dTc4-fxi>THr6+?`#,]#mG} &TKVm+W1;GoRipc8itlE>aSW20*' );
define( 'AUTH_SALT',        'GK kw0Ik{6YeV`4Zk0_Ul4M[&LE9q#=p=0M83S([XVVw^/yU}&G;h{f-^Rg 06:q' );
define( 'SECURE_AUTH_SALT', '9G=qf|zzh.To7N|k,[` eLn!DvTU9 <:@(74LH!-0}g&if`{6rY<k,>jl}q9S]/N' );
define( 'LOGGED_IN_SALT',   '!v[L;iY{}Tn>*oZCOa?]g=]&)HVj%rLV%xpa(XcvHBJw^u]0,R,YD?OG+9/z#MKM' );
define( 'NONCE_SALT',       '}TZrfl_jZ?jA/#CM[LW+#}7n3!Zd}WkceW,<2oKQ+k;$&TxzSxgh|s~U/*&xJqP_' );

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
$table_prefix = 'illide_';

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
