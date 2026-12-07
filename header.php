<?php
$header_variant = is_front_page() ? 'site-header--transparent' : 'site-header--solid';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content">Lewati ke konten utama</a>

<header class="site-header <?php echo esc_attr( $header_variant ); ?>" id="siteHeader">
    <div class="container header-inner">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" aria-label="Fresh Consultant Beranda">
            <span class="logo-arc" aria-hidden="true"></span>
            <span class="logo-top">FRESH</span>
            <span class="logo-bottom">Consultant</span>
        </a>

        <nav class="primary-nav" id="primaryNav" aria-label="Navigasi Utama">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-list',
                'fallback_cb'    => 'arena_wisata_fallback_menu',
            ) );
            ?>
        </nav>

        <div class="header-actions">
            <a href="<?php echo esc_url( home_url( '/#catalogSearch' ) ); ?>" class="icon-btn" aria-label="Cari pelatihan">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </a>

            <a href="<?php echo esc_url( home_url( '/pendaftaran/' ) ); ?>" class="btn btn-primary btn-pill header-cta">
                Hubungi Kami
            </a>

            <button type="button" class="menu-toggle" id="menuToggle" aria-label="Buka navigasi" aria-expanded="false" aria-controls="primaryNav">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>