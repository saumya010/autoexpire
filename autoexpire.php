<?php
/**
 * Plugin Name: AutoExpire
 * Plugin URI:  https://github.com/saumya010/autoexpire
 * Description: Automatically expire posts, pages, or custom post types by date and action (draft, trash, or redirect).
 * Version:     1.0.0
 * Author:      Saumya Sharma
 * Author URI:  https://iamsaumya.com
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: autoexpire
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'AE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'AE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Load core classes
require_once AE_PLUGIN_DIR . 'includes/class-ae-admin.php';
require_once AE_PLUGIN_DIR . 'includes/class-ae-scheduler.php';
require_once AE_PLUGIN_DIR . 'includes/class-ae-settings.php';

// Initialize
add_action( 'plugins_loaded', function() {
  AE_Admin::init();
  AE_Settings::init();
  AE_Scheduler::init();
});
