<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function arena_wisata_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'arena-wisata' ),
    ) );
}
add_action( 'after_setup_theme', 'arena_wisata_setup' );

function arena_wisata_enqueue_assets() {
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();

    wp_enqueue_style(
        'arena-wisata-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'arena-wisata-style',
        get_stylesheet_uri(),
        array(),
        filemtime( $theme_dir . '/style.css' )
    );

    wp_enqueue_style(
        'arena-wisata-main',
        $theme_uri . '/assets/css/main.css',
        array( 'arena-wisata-fonts', 'arena-wisata-style' ),
        filemtime( $theme_dir . '/assets/css/main.css' )
    );

    wp_enqueue_script(
        'arena-wisata-main',
        $theme_uri . '/assets/js/main.js',
        array(),
        filemtime( $theme_dir . '/assets/js/main.js' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'arena_wisata_enqueue_assets' );

/**
 * Fallback menu 6 item sesuai desain jika WP Admin belum mengatur Primary Menu.
 */
function arena_wisata_fallback_menu() {
    $home_url = esc_url( home_url( '/' ) );
    ?>
    <ul class="nav-list">
        <li><a href="<?php echo $home_url; ?>">Beranda</a></li>
        <li><a href="<?php echo $home_url; ?>#tentang-kami">Tentang Kami</a></li>
        <li class="menu-item-has-children">
            <a href="<?php echo $home_url; ?>#sertifikasi" class="nav-dropdown-toggle">
                Pelatihan
                <svg class="chevron-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </a>
            <ul class="sub-menu">
                <li><a href="<?php echo $home_url; ?>#sertifikasi">Program Sertifikasi</a></li>
                <li><a href="<?php echo $home_url; ?>#non-sertifikasi">Program Non Sertifikasi</a></li>
                <li><a href="<?php echo esc_url( home_url( '/pendaftaran/' ) ); ?>">Pendaftaran Pelatihan</a></li>
            </ul>
        </li>
        <li><a href="<?php echo $home_url; ?>#artikel">Artikel</a></li>
        <li><a href="<?php echo $home_url; ?>#aktivitas">Aktivitas</a></li>
        <li><a href="#siteFooter">Kontak</a></li>
    </ul>
    <?php
}