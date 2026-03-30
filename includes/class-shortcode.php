<?php
function sm_student_list_shortcode() {
    // Sử dụng output buffering để không làm vỡ giao diện
    ob_start();

    $args = array(
        'post_type'      => 'sinh_vien',
        'posts_per_page' => -1, // Lấy tất cả
        'post_status'    => 'publish',
    );

    $query = new WP_Query( $args );

    if ( $query->have_posts() ) {
        echo '<table class="sm-student-table">';
        echo '<thead><tr><th>STT</th><th>MSSV</th><th>Họ tên</th><th>Lớp</th><th>Ngày sinh</th></tr></thead>';
        echo '<tbody>';
        
        $stt = 1;
        while ( $query->have_posts() ) {
            $query->the_post();
            
            // Lấy meta data
            $mssv = get_post_meta( get_the_ID(), '_sm_mssv', true );
            $lop = get_post_meta( get_the_ID(), '_sm_lop', true );
            $ngay_sinh = get_post_meta( get_the_ID(), '_sm_ngay_sinh', true );

            // Format lại ngày sinh (tuỳ chọn)
            $ngay_sinh_format = $ngay_sinh ? date( 'd/m/Y', strtotime( $ngay_sinh ) ) : '';

            echo '<tr>';
            echo '<td>' . $stt . '</td>';
            echo '<td>' . esc_html( $mssv ) . '</td>';
            echo '<td>' . esc_html( get_the_title() ) . '</td>';
            echo '<td>' . esc_html( $lop ) . '</td>';
            echo '<td>' . esc_html( $ngay_sinh_format ) . '</td>';
            echo '</tr>';
            
            $stt++;
        }
        
        echo '</tbody></table>';
        wp_reset_postdata();
    } else {
        echo '<p>Chưa có sinh viên nào.</p>';
    }

    return ob_get_clean();
}
add_shortcode( 'danh_sach_sinh_vien', 'sm_student_list_shortcode' );