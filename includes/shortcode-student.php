<?php
function sm_display_students_shortcode() {
    ob_start();

    $query = new WP_Query( array(
        'post_type'      => 'sinh_vien',
        'posts_per_page' => -1,
        'post_status'    => 'publish'
    ) );
    ?>
    <style>
        .sm-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .sm-table th, .sm-table td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        .sm-table th { background: #f9f9f9; }
    </style>
    <table class="sm-table">
        <thead>
            <tr>
                <th>STT</th><th>MSSV</th><th>Họ tên</th><th>Lớp</th><th>Ngày sinh</th>
            </tr>
        </thead>
        <tbody>
            <?php if ( $query->have_posts() ) : $stt = 1; while ( $query->have_posts() ) : $query->the_post(); 
                $id = get_the_ID();
                $dob = get_post_meta( $id, '_sm_dob', true );
            ?>
            <tr>
                <td><?php echo $stt++; ?></td>
                <td><?php echo esc_html( get_post_meta( $id, '_sm_mssv', true ) ); ?></td>
                <td><?php echo get_the_title(); ?></td>
                <td><?php echo esc_html( get_post_meta( $id, '_sm_lop', true ) ); ?></td>
                <td><?php echo $dob ? date("d/m/Y", strtotime($dob)) : ''; ?></td>
            </tr>
            <?php endwhile; wp_reset_postdata(); else : ?>
            <tr><td colspan="5">Chưa có dữ liệu sinh viên.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <?php
    return ob_get_clean();
}
add_shortcode( 'danh_sach_sinh_vien', 'sm_display_students_shortcode' );