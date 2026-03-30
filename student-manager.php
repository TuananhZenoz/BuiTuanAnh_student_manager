<?php
/**
 * Plugin Name: Student Manager
 * Description: Plugin quản lý sinh viên, hỗ trợ Custom Post Type, Meta Box và Shortcode.
 * Version: 1.0.0
 * Author: Tên của bạn
 */

// Ngăn chặn truy cập trực tiếp
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Định nghĩa hằng số đường dẫn
define( 'SM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Nạp các file xử lý logic
require_once SM_PLUGIN_DIR . 'includes/class-cpt.php';
require_once SM_PLUGIN_DIR . 'includes/class-metabox.php';
require_once SM_PLUGIN_DIR . 'includes/class-shortcode.php';

// Nạp CSS cho frontend
function sm_enqueue_scripts() {
    wp_enqueue_style( 'sm-style', SM_PLUGIN_URL . 'assets/style.css' );
}
add_action( 'wp_enqueue_scripts', 'sm_enqueue_scripts' );