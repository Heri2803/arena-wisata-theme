<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Indexation Hygiene: Halaman form pendaftaran transaksional diset noindex, follow
 */
function arena_wisata_robots_filter( $robots ) {
    if ( is_page( 'pendaftaran' ) || is_page_template( 'page-pendaftaran.php' ) ) {
        $robots['noindex'] = true;
        $robots['follow']  = true;
    }
    return $robots;
}
add_filter( 'wp_robots', 'arena_wisata_robots_filter' );

/**
 * 2. Optimasi Title Beranda agar informatif (50-70 karakter)
 */
function arena_wisata_document_title( $title ) {
    if ( is_front_page() ) {
        return 'Fresh Consultant — Program Pelatihan & Sertifikasi K3 Resmi KEMNAKER RI';
    }
    return $title;
}
add_filter( 'pre_get_document_title', 'arena_wisata_document_title' );

/**
 * 3. Meta Description, Canonical Beranda, Preconnect Fonts, dan JSON-LD Schema
 */
function arena_wisata_seo_head_tags() {
    // Preconnect Google Fonts untuk mempercepat rendering font (CWV)
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";

    // Meta Description & Canonical dinamis
    if ( is_front_page() ) {
        $desc = 'Katalog program pelatihan dan sertifikasi K3 resmi KEMNAKER RI serta pelatihan non-sertifikasi oleh Fresh Consultant (PT Fresh Galang Mandiri).';
        echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
        echo '<link rel="canonical" href="' . esc_url( home_url( '/' ) ) . '">' . "\n";

        // JSON-LD Organization Schema
        $org_schema = array(
            '@context'  => 'https://schema.org',
            '@type'     => 'Organization',
            'name'      => 'Fresh Consultant — PT Fresh Galang Mandiri',
            'url'       => home_url( '/' ),
            'telephone' => '+62-274-4221986',
            'email'     => 'fresh_consultant@yahoo.com',
            'address'   => array(
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo',
                'addressLocality' => 'Kota Yogyakarta',
                'addressRegion'   => 'Daerah Istimewa Yogyakarta',
                'postalCode'      => '55162',
                'addressCountry'  => 'ID',
            ),
        );
        echo '<script type="application/ld+json">' . wp_json_encode( $org_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";

    } elseif ( is_singular( 'pelatihan' ) ) {
        $post_id  = get_the_ID();
        $title    = get_the_title();
        $method   = get_post_meta( $post_id, '_aw_method', true ) ?: 'Online';
        $location = get_post_meta( $post_id, '_aw_location', true ) ?: 'Yogyakarta';
        $desc     = sprintf( 'Ikuti %s (%s, %s) bersama Fresh Consultant. Kurikulum lengkap, instruktur praktisi K3, dan pendaftaran mudah.', $title, $method, $location );

        echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";

        // JSON-LD Course Schema
        $course_schema = array(
            '@context'    => 'https://schema.org',
            '@type'       => 'Course',
            'name'        => $title,
            'description' => $desc,
            'provider'    => array(
                '@type'  => 'Organization',
                'name'   => 'PT Fresh Galang Mandiri (Fresh Consultant)',
                'sameAs' => home_url( '/' ),
            ),
            'hasCourseInstance' => array(
                '@type'      => 'CourseInstance',
                'courseMode' => $method,
            ),
        );
        echo '<script type="application/ld+json">' . wp_json_encode( $course_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";

    } elseif ( is_page( 'pendaftaran' ) || is_page_template( 'page-pendaftaran.php' ) ) {
        $desc = 'Formulir pendaftaran kebutuhan pelatihan dan sertifikasi K3 secara bertahap di Fresh Consultant (PT Fresh Galang Mandiri).';
        echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
    } elseif ( is_page( 'tentang-kami' ) ) {
        $desc = 'Profil PT Fresh Galang Mandiri (Fresh Consultant), PJK3 resmi terdaftar di ALPK3 Indonesia dan tersertifikasi ISO 9001 & ISO 45001 di Yogyakarta.';
        echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
    } elseif ( is_page( 'artikel' ) ) {
        $desc = 'Kumpulan artikel edukasi K3, panduan sertifikasi KEMNAKER RI, tips HIRADC, dan kesiapan audit ISO 45001 dari Fresh Consultant.';
        echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
    } elseif ( is_page( 'aktivitas' ) ) {
        $desc = 'Dokumentasi aktivitas pelatihan sertifikasi KEMNAKER RI, praktik lapangan K3, dan in-house training bersama Fresh Consultant.';
        echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
    }
}
add_action( 'wp_head', 'arena_wisata_seo_head_tags', 5 );

/**
 * 4. Security Headers Ringan di Level Aplikasi
 */
function arena_wisata_security_headers() {
    if ( headers_sent() ) {
        return;
    }
    header( 'X-Content-Type-Options: nosniff' );
    header( 'X-Frame-Options: SAMEORIGIN' );
    header( 'Referrer-Policy: strict-origin-when-cross-origin' );
}
add_action( 'send_headers', 'arena_wisata_security_headers' );