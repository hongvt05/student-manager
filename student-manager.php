<?php
/*
Plugin Name: Student Manager
Description: Plugin quản lý danh sách sinh viên, đăng ký CPT và hiển thị qua shortcode.
Version: 1.0
Author: Vũ Thị Hồng
*/

// Ngăn chặn truy cập trực tiếp vào file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Gọi các file xử lý logic
require_once plugin_dir_path( __FILE__ ) . 'includes/cpt-student.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/meta-box-student.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/shortcode-student.php';