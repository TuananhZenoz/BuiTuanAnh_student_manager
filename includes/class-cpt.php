<?php
function sm_register_student_cpt() {
    $labels = array(
        'name'                  => 'Sinh viên',
        'singular_name'         => 'Sinh viên',
        'menu_name'             => 'Sinh viên',
        'add_new'               => 'Thêm sinh viên mới',
        'add_new_item'          => 'Thêm sinh viên',
        'edit_item'             => 'Sửa sinh viên',
        'all_items'             => 'Tất cả sinh viên',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-welcome-learn-more',
        'supports'           => array( 'title', 'editor' ), // Hỗ trợ Tiêu đề và Nội dung
    );

    register_post_type( 'sinh_vien', $args );
}
add_action( 'init', 'sm_register_student_cpt' );