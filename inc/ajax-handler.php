<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Private CPT "Pendaftaran Masuk" agar data form bisa dilihat di WP Admin
 */
function arena_wisata_register_submissions_cpt() {
    register_post_type( 'pendaftaran_masuk', array(
        'labels' => array(
            'name'          => __( 'Pendaftaran Masuk', 'arena-wisata' ),
            'singular_name' => __( 'Pendaftaran Masuk', 'arena-wisata' ),
            'menu_name'     => __( 'Pendaftaran Masuk', 'arena-wisata' ),
            'all_items'     => __( 'Semua Pendaftaran', 'arena-wisata' ),
            'not_found'     => __( 'Belum ada pendaftaran masuk.', 'arena-wisata' ),
        ),
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'menu_icon'       => 'dashicons-clipboard',
        'supports'        => array( 'title', 'editor' ),
        'capability_type' => 'post',
    ) );
}
add_action( 'init', 'arena_wisata_register_submissions_cpt' );

/**
 * 2. Kolom Custom di Tabel WP Admin -> Pendaftaran Masuk
 */
function arena_wisata_submission_columns( $columns ) {
    return array(
        'cb'         => $columns['cb'],
        'title'      => __( 'Pendaftar & Pelatihan', 'arena-wisata' ),
        'perusahaan' => __( 'Perusahaan', 'arena-wisata' ),
        'kontak'     => __( 'Email & No HP', 'arena-wisata' ),
        'peserta'    => __( 'Peserta', 'arena-wisata' ),
        'sumber'     => __( 'Sumber Form', 'arena-wisata' ),
        'date'       => $columns['date'],
    );
}
add_filter( 'manage_pendaftaran_masuk_posts_columns', 'arena_wisata_submission_columns' );

function arena_wisata_submission_column_content( $column, $post_id ) {
    switch ( $column ) {
        case 'perusahaan':
            echo esc_html( get_post_meta( $post_id, '_reg_perusahaan', true ) ?: '-' );
            break;
        case 'kontak':
            $email = get_post_meta( $post_id, '_reg_email', true );
            $hp    = get_post_meta( $post_id, '_reg_hp', true );
            echo esc_html( $email ) . '<br><small>' . esc_html( $hp ) . '</small>';
            break;
        case 'peserta':
            echo esc_html( get_post_meta( $post_id, '_reg_peserta', true ) ) . ' orang';
            break;
        case 'sumber':
            $src = get_post_meta( $post_id, '_reg_source', true );
            echo esc_html( 'multistep_registration' === $src ? 'Form 3 Langkah' : 'Sidebar Detail' );
            break;
    }
}
add_action( 'manage_pendaftaran_masuk_posts_custom_column', 'arena_wisata_submission_column_content', 10, 2 );

/**
 * 3. WordPress AJAX Handler (Logged-in & Guest)
 */
function arena_wisata_handle_registration_ajax() {
    // Verifikasi Nonce CSRF
    if ( ! check_ajax_referer( 'arena_wisata_form_nonce', 'aw_nonce', false ) ) {
        wp_send_json_error( array(
            'message' => 'Sesi keamanan tidak valid. Silakan muat ulang halaman dan coba lagi.',
        ), 403 );
    }

    // Sanitasi seluruh input
    $form_type       = isset( $_POST['form_type'] ) ? sanitize_text_field( wp_unslash( $_POST['form_type'] ) ) : 'quick_registration';
    $training_title  = isset( $_POST['training_title'] ) ? sanitize_text_field( wp_unslash( $_POST['training_title'] ) ) : '';
    $nama_lengkap    = isset( $_POST['nama_lengkap'] ) ? sanitize_text_field( wp_unslash( $_POST['nama_lengkap'] ) ) : '';
    $nama_perusahaan = isset( $_POST['nama_perusahaan'] ) ? sanitize_text_field( wp_unslash( $_POST['nama_perusahaan'] ) ) : '';
    $jabatan         = isset( $_POST['jabatan'] ) ? sanitize_text_field( wp_unslash( $_POST['jabatan'] ) ) : '-';
    $email           = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $no_hp           = isset( $_POST['no_hp'] ) ? sanitize_text_field( wp_unslash( $_POST['no_hp'] ) ) : '';
    $jumlah_peserta  = isset( $_POST['jumlah_peserta'] ) ? absint( $_POST['jumlah_peserta'] ) : 0;
    $metode          = isset( $_POST['metode'] ) ? sanitize_text_field( wp_unslash( $_POST['metode'] ) ) : 'Sesuai Jadwal';
    $rencana_tanggal = isset( $_POST['rencana_tanggal'] ) ? sanitize_text_field( wp_unslash( $_POST['rencana_tanggal'] ) ) : '-';
    $pesan           = isset( $_POST['pesan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pesan'] ) ) : '';

    // Validasi Server-Side
    $errors = array();

    if ( empty( $training_title ) ) {
        $errors['training_title'] = 'Judul pelatihan wajib diisi.';
    }
    if ( empty( $nama_lengkap ) ) {
        $errors['nama_lengkap'] = 'Nama lengkap wajib diisi.';
    }
    if ( empty( $nama_perusahaan ) ) {
        $errors['nama_perusahaan'] = 'Nama perusahaan wajib diisi.';
    }
    if ( empty( $email ) || ! is_email( $email ) ) {
        $errors['email'] = 'Format email tidak valid.';
    }
    if ( strlen( preg_replace( '/\D/', '', $no_hp ) ) < 9 ) {
        $errors['no_hp'] = 'Nomor HP minimal 9 digit angka.';
    }
    if ( $jumlah_peserta < 1 ) {
        $errors['jumlah_peserta'] = 'Jumlah peserta minimal 1 orang.';
    }
    if ( 'quick_registration' === $form_type && empty( $pesan ) ) {
        $errors['pesan'] = 'Pesan wajib diisi.';
    }

    if ( ! empty( $errors ) ) {
        wp_send_json_error( array(
            'message' => 'Mohon periksa kembali kolom yang masih belum valid.',
            'fields'  => $errors,
        ), 422 );
    }

    // Simpan ke Database WordPress (CPT pendaftaran_masuk)
    $summary_content = sprintf(
        "Pelatihan: %s\nNama PIC: %s (%s)\nPerusahaan: %s\nEmail: %s\nNo HP: %s\nJumlah Peserta: %d\nMetode: %s\nRencana Tanggal: %s\n\nPesan / Catatan:\n%s",
        $training_title,
        $nama_lengkap,
        $jabatan,
        $nama_perusahaan,
        $email,
        $no_hp,
        $jumlah_peserta,
        $metode,
        $rencana_tanggal,
        $pesan ?: '-'
    );

    $post_id = wp_insert_post( array(
        'post_type'    => 'pendaftaran_masuk',
        'post_title'   => sprintf( '%s — %s', $nama_lengkap, $training_title ),
        'post_content' => $summary_content,
        'post_status'  => 'publish',
    ) );

    if ( is_wp_error( $post_id ) || ! $post_id ) {
        wp_send_json_error( array(
            'message' => 'Terjadi kesalahan saat menyimpan pendaftaran. Silakan coba lagi.',
        ), 500 );
    }

    $reg_code = 'AWM-' . str_pad( (string) $post_id, 4, '0', STR_PAD_LEFT );

    update_post_meta( $post_id, '_reg_code', $reg_code );
    update_post_meta( $post_id, '_reg_source', $form_type );
    update_post_meta( $post_id, '_reg_training', $training_title );
    update_post_meta( $post_id, '_reg_perusahaan', $nama_perusahaan );
    update_post_meta( $post_id, '_reg_email', $email );
    update_post_meta( $post_id, '_reg_hp', $no_hp );
    update_post_meta( $post_id, '_reg_peserta', $jumlah_peserta );
    update_post_meta( $post_id, '_reg_metode', $metode );
    update_post_meta( $post_id, '_reg_tanggal', $rencana_tanggal );

    wp_send_json_success( array(
        'message'           => sprintf( 'Pendaftaran berhasil dikirim! Kode registrasi Anda: %s. Tim kami akan segera menghubungi Anda.', $reg_code ),
        'registration_code' => $reg_code,
        'post_id'           => $post_id,
    ) );
}
add_action( 'wp_ajax_arena_wisata_submit_registration', 'arena_wisata_handle_registration_ajax' );
add_action( 'wp_ajax_nopriv_arena_wisata_submit_registration', 'arena_wisata_handle_registration_ajax' );