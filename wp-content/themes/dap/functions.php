<?php
/**
 * DAP – funkce šablony.
 *
 * @package dap
 */

defined( 'ABSPATH' ) || exit;

define( 'DAP_VERSION', '0.1.0' );
define( 'DAP_DIR', get_template_directory() );
define( 'DAP_URI', get_template_directory_uri() );

require DAP_DIR . '/inc/setup.php';
require DAP_DIR . '/inc/post-types.php';
require DAP_DIR . '/inc/reference-meta.php';
require DAP_DIR . '/inc/helpers.php';
