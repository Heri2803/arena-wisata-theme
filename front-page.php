<?php
get_header();

$all_trainings = arena_wisata_get_trainings();
$sertifikasi      = array_values( array_filter( $all_trainings, fn( $item ) => 'Sertifikasi' === $item['type'] ) );
$non_sertifikasi  = array_values( array_filter( $all_trainings, fn( $item ) => 'Non Sertifikasi' === $item['type'] ) );
?>

<main id="main-content" class="site-main">
    <!-- 1. HERO BANNER -->
    <section class="catalog-hero">
        <div class="catalog-hero__overlay"></div>
        <div class="container catalog-hero__inner">
            <div class="catalog-hero__content">
                <p class="catalog-hero__kicker">Program Pelatihan</p>
                <h1 class="catalog-hero__title">
                    Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional
                </h1>
            </div>
        </div>
    </section>

    <!-- 2. SEARCH & FILTER BAR -->
    <section class="catalog-filter" id="catalogSearch" aria-label="Pencarian dan Filter Pelatihan">
        <div class="container">
            <form class="filter-search-row" id="catalogSearchForm" role="search">
                <div class="search-input-wrap">
                    <svg class="search-input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input
                        type="search"
                        id="filterKeyword"
                        class="search-input"
                        placeholder="Cari pelatihan atau topik..."
                        aria-label="Cari pelatihan atau topik"
                    >
                </div>
                <button type="submit" class="btn btn-primary btn-pill search-submit-btn">
                    Cari Pelatihan
                </button>
            </form>

            <div class="filter-pills-row">
                <select id="filterCategory" class="filter-select" aria-label="Filter Kategori">
                    <option value="">Kategori</option>
                    <option value="K3 & Safety">K3 &amp; Safety</option>
                    <option value="Konstruksi">Konstruksi</option>
                    <option value="Manajemen K3">Manajemen K3</option>
                    <option value="Alat Berat">Alat Berat</option>
                </select>

                <select id="filterMethod" class="filter-select" aria-label="Filter Metode">
                    <option value="">Metode</option>
                    <option value="Online">Online</option>
                    <option value="Offline">Offline</option>
                </select>

                <select id="filterType" class="filter-select" aria-label="Filter Sertifikasi">
                    <option value="">Sertifikasi</option>
                    <option value="Sertifikasi">Sertifikasi</option>
                    <option value="Non Sertifikasi">Non Sertifikasi</option>
                </select>

                <select id="filterLocation" class="filter-select" aria-label="Filter Lokasi">
                    <option value="">Lokasi</option>
                    <option value="Yogyakarta">Yogyakarta</option>
                    <option value="Jakarta">Jakarta</option>
                    <option value="Surabaya">Surabaya</option>
                    <option value="Bandung">Bandung</option>
                </select>

                <select id="filterSort" class="filter-select" aria-label="Urutkan Pelatihan">
                    <option value="date-asc">Urutan: Jadwal Terdekat</option>
                    <option value="title-asc">Judul A - Z</option>
                    <option value="title-desc">Judul Z - A</option>
                </select>

                <button type="button" id="filterReset" class="filter-reset-btn" hidden>
                    Reset Filter
                </button>
            </div>
        </div>
    </section>

    <!-- 3. SECTION SERTIFIKASI -->
    <section class="catalog-section" id="sertifikasi" data-catalog-group="Sertifikasi">
        <div class="container">
            <h2 class="section-heading">Sertifikasi</h2>

            <div class="training-grid" data-grid="Sertifikasi">
                <?php
                foreach ( $sertifikasi as $item ) {
                    get_template_part( 'template-parts/card-pelatihan', null, $item );
                }
                ?>
            </div>

            <p class="catalog-empty" data-empty="Sertifikasi" hidden>
                Tidak ada pelatihan Sertifikasi yang cocok dengan filter Anda.
            </p>

            <nav class="catalog-pagination" data-pagination="Sertifikasi" aria-label="Navigasi halaman Sertifikasi"></nav>
        </div>
    </section>

    <!-- 4. SECTION NON SERTIFIKASI -->
    <section class="catalog-section catalog-section--tinted" id="non-sertifikasi" data-catalog-group="Non Sertifikasi">
        <div class="container">
            <h2 class="section-heading">Non Sertifikasi</h2>

            <div class="training-grid" data-grid="Non Sertifikasi">
                <?php
                foreach ( $non_sertifikasi as $item ) {
                    get_template_part( 'template-parts/card-pelatihan', null, $item );
                }
                ?>
            </div>

            <p class="catalog-empty" data-empty="Non Sertifikasi" hidden>
                Tidak ada pelatihan Non Sertifikasi yang cocok dengan filter Anda.
            </p>

            <nav class="catalog-pagination" data-pagination="Non Sertifikasi" aria-label="Navigasi halaman Non Sertifikasi"></nav>
        </div>
    </section>
</main>

<?php get_footer(); ?>