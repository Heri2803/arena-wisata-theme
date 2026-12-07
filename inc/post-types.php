<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Register Custom Post Type: Pelatihan
 */
function arena_wisata_register_pelatihan_cpt() {
    $labels = array(
        'name'               => __( 'Pelatihan', 'arena-wisata' ),
        'singular_name'      => __( 'Pelatihan', 'arena-wisata' ),
        'menu_name'          => __( 'Pelatihan', 'arena-wisata' ),
        'add_new'            => __( 'Tambah Pelatihan', 'arena-wisata' ),
        'add_new_item'       => __( 'Tambah Program Pelatihan', 'arena-wisata' ),
        'edit_item'          => __( 'Edit Pelatihan', 'arena-wisata' ),
        'view_item'          => __( 'Lihat Pelatihan', 'arena-wisata' ),
        'all_items'          => __( 'Semua Pelatihan', 'arena-wisata' ),
        'search_items'       => __( 'Cari Pelatihan', 'arena-wisata' ),
        'not_found'          => __( 'Belum ada pelatihan.', 'arena-wisata' ),
    );

    register_post_type( 'pelatihan', array(
        'labels'       => $labels,
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-welcome-learn-more',
        'supports'     => array( 'title', 'editor', 'thumbnail' ),
        'rewrite'      => array( 'slug' => 'pelatihan' ),
        'has_archive'  => false,
    ) );
}
add_action( 'init', 'arena_wisata_register_pelatihan_cpt' );

/**
 * 2. Meta Box Detail Pelatihan di WP Admin (Kategori, Metode, Tipe, Lokasi, Tanggal)
 */
function arena_wisata_add_pelatihan_metabox() {
    add_meta_box(
        'arena_wisata_pelatihan_meta',
        __( 'Informasi Program Pelatihan', 'arena-wisata' ),
        'arena_wisata_render_pelatihan_metabox',
        'pelatihan',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'arena_wisata_add_pelatihan_metabox' );

function arena_wisata_render_pelatihan_metabox( $post ) {
    wp_nonce_field( 'arena_wisata_save_pelatihan_meta', 'arena_wisata_pelatihan_nonce' );

    $category = get_post_meta( $post->ID, '_aw_category', true ) ?: 'K3 & Safety';
    $method   = get_post_meta( $post->ID, '_aw_method', true ) ?: 'Online';
    $type     = get_post_meta( $post->ID, '_aw_type', true ) ?: 'Sertifikasi';
    $location = get_post_meta( $post->ID, '_aw_location', true ) ?: 'Yogyakarta';
    $date_lbl = get_post_meta( $post->ID, '_aw_date', true ) ?: '12 September 2025';
    $iso_date = get_post_meta( $post->ID, '_aw_iso_date', true ) ?: '2025-09-12';
    ?>
    <table class="form-table">
        <tr>
            <th><label for="aw_category">Kategori</label></th>
            <td><input type="text" id="aw_category" name="aw_category" value="<?php echo esc_attr( $category ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="aw_method">Metode</label></th>
            <td>
                <select id="aw_method" name="aw_method">
                    <option value="Online" <?php selected( $method, 'Online' ); ?>>Online</option>
                    <option value="Offline" <?php selected( $method, 'Offline' ); ?>>Offline</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="aw_type">Tipe Program</label></th>
            <td>
                <select id="aw_type" name="aw_type">
                    <option value="Sertifikasi" <?php selected( $type, 'Sertifikasi' ); ?>>Sertifikasi</option>
                    <option value="Non Sertifikasi" <?php selected( $type, 'Non Sertifikasi' ); ?>>Non Sertifikasi</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="aw_location">Lokasi</label></th>
            <td><input type="text" id="aw_location" name="aw_location" value="<?php echo esc_attr( $location ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="aw_date">Label Tanggal</label></th>
            <td><input type="text" id="aw_date" name="aw_date" value="<?php echo esc_attr( $date_lbl ); ?>" class="regular-text" placeholder="Contoh: 12 September 2025"></td>
        </tr>
        <tr>
            <th><label for="aw_iso_date">Tanggal Sort (YYYY-MM-DD)</label></th>
            <td><input type="date" id="aw_iso_date" name="aw_iso_date" value="<?php echo esc_attr( $iso_date ); ?>"></td>
        </tr>
    </table>
    <?php
}

function arena_wisata_save_pelatihan_metabox( $post_id ) {
    if ( ! isset( $_POST['arena_wisata_pelatihan_nonce'] ) ||
         ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['arena_wisata_pelatihan_nonce'] ) ), 'arena_wisata_save_pelatihan_meta' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $fields = array(
        'aw_category' => '_aw_category',
        'aw_method'   => '_aw_method',
        'aw_type'     => '_aw_type',
        'aw_location' => '_aw_location',
        'aw_date'     => '_aw_date',
        'aw_iso_date' => '_aw_iso_date',
    );

    foreach ( $fields as $input_key => $meta_key ) {
        if ( isset( $_POST[ $input_key ] ) ) {
            update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input_key ] ) ) );
        }
    }
}
add_action( 'save_post_pelatihan', 'arena_wisata_save_pelatihan_metabox' );

/**
 * 3. Auto-Seed Data Awal CPT Pelatihan (Berjalan Sekali Saja)
 */
function arena_wisata_seed_default_trainings() {
    if ( get_option( 'arena_wisata_seeded_v1' ) ) {
        return;
    }

    $existing = get_posts( array(
        'post_type'      => 'pelatihan',
        'posts_per_page' => 1,
        'post_status'    => 'any',
        'fields'         => 'ids',
    ) );

    if ( empty( $existing ) && function_exists( 'arena_wisata_get_sample_trainings' ) ) {
        $default_desc = 'Pelatihan dan pembinaan ini dirancang secara komprehensif untuk membekali peserta dengan kompetensi teknis, pemahaman regulasi K3 terbaru, serta kesiapan praktik lapangan sesuai standar KEMNAKER RI dan kebutuhan industri modern. Peserta akan dibimbing langsung oleh instruktur bersertifikat dengan pendekatan teori, studi kasus, dan simulasi praktik kerja aman.';

        foreach ( arena_wisata_get_sample_trainings() as $item ) {
            $post_id = wp_insert_post( array(
                'post_type'    => 'pelatihan',
                'post_title'   => $item['title'],
                'post_name'    => $item['slug'],
                'post_content' => $default_desc,
                'post_status'  => 'publish',
            ) );

            if ( $post_id && ! is_wp_error( $post_id ) ) {
                update_post_meta( $post_id, '_aw_category', $item['category'] );
                update_post_meta( $post_id, '_aw_method', $item['method'] );
                update_post_meta( $post_id, '_aw_type', $item['type'] );
                update_post_meta( $post_id, '_aw_location', $item['location'] );
                update_post_meta( $post_id, '_aw_date', $item['date'] );
                update_post_meta( $post_id, '_aw_iso_date', $item['iso_date'] );
                update_post_meta( $post_id, '_aw_accent', $item['accent'] );
            }
        }
    }

    flush_rewrite_rules();
    update_option( 'arena_wisata_seeded_v1', '1' );
}
add_action( 'init', 'arena_wisata_seed_default_trainings', 20 );

/**
 * 4. Ambil Daftar Pelatihan dari CPT (dengan Fallback Sample Data)
 */
function arena_wisata_get_trainings( $exclude_id = 0, $limit = -1 ) {
    $args = array(
        'post_type'      => 'pelatihan',
        'posts_per_page' => $limit,
        'post_status'    => 'publish',
        'orderby'        => 'ID',
        'order'          => 'ASC',
    );

    if ( $exclude_id > 0 ) {
        $args['post__not_in'] = array( $exclude_id );
    }

    $query = new WP_Query( $args );
    $items = array();

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $pid     = get_the_ID();
            $items[] = array(
                'id'            => $pid,
                'slug'          => get_post_field( 'post_name', $pid ),
                'title'         => get_the_title(),
                'url'           => get_permalink(),
                'thumbnail_url' => get_the_post_thumbnail_url( $pid, 'medium' ) ?: '',
                'category'      => get_post_meta( $pid, '_aw_category', true ) ?: 'K3 & Safety',
                'method'        => get_post_meta( $pid, '_aw_method', true ) ?: 'Online',
                'type'          => get_post_meta( $pid, '_aw_type', true ) ?: 'Sertifikasi',
                'location'      => get_post_meta( $pid, '_aw_location', true ) ?: 'Yogyakarta',
                'date'          => get_post_meta( $pid, '_aw_date', true ) ?: '12 September 2025',
                'iso_date'      => get_post_meta( $pid, '_aw_iso_date', true ) ?: '2025-09-12',
                'accent'        => get_post_meta( $pid, '_aw_accent', true ) ?: '#1d56b3',
            );
        }
        wp_reset_postdata();
    }

    return ! empty( $items ) ? $items : arena_wisata_get_sample_trainings();
}

/**
 * 5. Data Detail Kurikulum, Persyaratan, Fasilitas, Method & Jadwal
 */
function arena_wisata_get_training_detail_sections( $method = 'Online', $location = 'Yogyakarta', $date = '12 September 2025' ) {
    return array(
        'modules' => array(
            array(
                'group' => 'Kelompok Dasar',
                'open'  => true,
                'items' => array(
                    'Peraturan Perundang-Undangan K3 dan Kebijakan Keselamatan Kerja pada Ketinggian',
                ),
            ),
            array(
                'group' => 'Kelompok Inti',
                'open'  => true,
                'items' => array(
                    'Identifikasi Bahaya, Penilaian, dan Pengendalian Risiko Bekerja di Ketinggian',
                    'Pengenalan dan Pemeriksaan Alat Pelindung Diri (APD) & Fall Arrest System',
                    'Prinsip Kerja Aman pada Lantai Kerja Tetap dan Sementara',
                    'Teknik Pemasangan Angkur, Jalur Tambat, dan Sistem Penahan Jatuh Kolektif',
                    'Prosedur Kerja Aman Penggunaan Perancah, Tangga, dan Platform Kerja',
                    'Teknik Pertolongan Darurat (Emergency Rescue) dan Evakuasi Korban di Ketinggian',
                ),
            ),
            array(
                'group' => 'Kelompok Penunjang',
                'open'  => false,
                'items' => array(
                    'Evaluasi Ujian Teori, Praktik Lapangan, dan Pembekalan Sertifikasi KEMNAKER RI',
                ),
            ),
        ),
        'requirements' => array(
            'Pendidikan minimal SLTA / Sederajat',
            'Sehat jasmani dan rohani (surat keterangan sehat & tidak takut ketinggian)',
            'Fotokopi KTP dan pas foto terbaru latar belakang merah',
            'Surat rekomendasi dari perusahaan (apabila utusan instansi/perusahaan)',
        ),
        'facilities' => array(
            'Training Kit Eksklusif',
            'Modul Pelatihan & Materi Digital',
            'Sertifikat & Lisensi Resmi KEMNAKER RI',
            'Instruktur & Praktisi K3 Berpengalaman',
            'Dokumentasi & Konsultasi Pasca Pelatihan',
        ),
        'methods' => array(
            'Pemaparan Teori Interaktif',
            'Diskusi & Tanya Jawab',
            'Presentasi Kelompok',
            'Workshop & Studi Kasus',
            'Praktik Lapangan & Simulasi APD',
            'Evaluasi & Ujian Sertifikasi',
        ),
        'schedules' => array(
            array(
                'date'     => $date,
                'method'   => $method,
                'location' => $location,
            ),
            array(
                'date'     => '10 Oktober 2025',
                'method'   => 'Offline',
                'location' => 'Yogyakarta',
            ),
            array(
                'date'     => '24 Oktober 2025',
                'method'   => 'Online',
                'location' => 'Jakarta',
            ),
        ),
    );
}

/**
     * 6. Pastikan Halaman "/pendaftaran/" Otomatis Tersedia (Idempotent)
     */
    function arena_wisata_ensure_registration_page() {
        if ( get_option( 'arena_wisata_reg_page_created' ) ) {
            return;
        }

        if ( ! get_page_by_path( 'pendaftaran' ) ) {
            $page_id = wp_insert_post( array(
                'post_type'    => 'page',
                'post_title'   => 'Pendaftaran Pelatihan',
                'post_name'    => 'pendaftaran',
                'post_content' => '',
                'post_status'  => 'publish',
            ) );

            if ( $page_id && ! is_wp_error( $page_id ) ) {
                update_post_meta( $page_id, '_wp_page_template', 'page-pendaftaran.php' );
            }
            flush_rewrite_rules();
        }

        update_option( 'arena_wisata_reg_page_created', '1' );
    }
    add_action( 'init', 'arena_wisata_ensure_registration_page', 25 );

    /**
 * 7. Auto-Create Halaman Navigasi: Tentang Kami, Artikel, dan Aktivitas
 */
function arena_wisata_ensure_extra_pages() {
    if ( get_option( 'arena_wisata_extra_pages_v1' ) ) {
        return;
    }

    $pages = array(
        array(
            'slug'     => 'tentang-kami',
            'title'    => 'Tentang Kami',
            'template' => 'page-tentang-kami.php',
        ),
        array(
            'slug'     => 'artikel',
            'title'    => 'Artikel',
            'template' => 'page-artikel.php',
        ),
        array(
            'slug'     => 'aktivitas',
            'title'    => 'Aktivitas',
            'template' => 'page-aktivitas.php',
        ),
    );

    $created_any = false;
    foreach ( $pages as $pg ) {
        if ( ! get_page_by_path( $pg['slug'] ) ) {
            $page_id = wp_insert_post( array(
                'post_type'    => 'page',
                'post_title'   => $pg['title'],
                'post_name'    => $pg['slug'],
                'post_content' => '',
                'post_status'  => 'publish',
            ) );

            if ( $page_id && ! is_wp_error( $page_id ) ) {
                update_post_meta( $page_id, '_wp_page_template', $pg['template'] );
                $created_any = true;
            }
        }
    }

    if ( $created_any ) {
        flush_rewrite_rules();
    }

    update_option( 'arena_wisata_extra_pages_v1', '1' );
}
add_action( 'init', 'arena_wisata_ensure_extra_pages', 26 );