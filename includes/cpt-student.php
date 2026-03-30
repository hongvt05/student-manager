<?php
function sm_register_student_cpt() {
    $labels = array(
        'name'               => 'Sinh viên',
        'singular_name'      => 'Sinh viên',
        'menu_name'          => 'Sinh viên',
        'add_new'            => 'Thêm Sinh viên mới',
        'add_new_item'       => 'Thêm Sinh viên',
        'edit_item'          => 'Sửa thông tin',
        'all_items'          => 'Tất cả Sinh viên',
        'search_items'       => 'Tìm kiếm',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-welcome-learn-more', // Icon mũ cử nhân
        'supports'           => array( 'title', 'editor' ), // Hỗ trợ Họ tên và Tiểu sử
    );

    register_post_type( 'sinh_vien', $args );
}
add_action( 'init', 'sm_register_student_cpt' );