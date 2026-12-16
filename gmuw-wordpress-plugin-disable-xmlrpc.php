<?php

/**
 * Plugin to disable xmlrpc
 */

/**
 * Plugin Name:       Mason WordPress: Disable XMLRPC
 * Author:            Mason Web Administration
 * Plugin URI:        https://github.com/mason-its-web/gmuw-wordpress-plugin-disable-xmlrpc
 * Description:       Mason WordPress Plugin to disable xmlrpc
 * Version:           1.0
 */


// Exit if this file is not called directly.
if (!defined('WPINC')) {
	die;
}

/**
 * disable xmlrpc via filter
 */
add_filter('xmlrpc_enabled', '__return_false');
