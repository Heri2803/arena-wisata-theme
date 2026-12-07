<?php
/*
Template Name: Artikel
*/
get_header();

$articles = array(
    array(
        'category' => 'Regulasi K3',
        'date'     => '10 September 2025',
        'read'     => '4 menit baca',
        'title'    => 'Panduan Lengkap Sertifikasi TKBT Tingkat 2 KEMNAKER RI untuk Pekerja Ketinggian',
        'excerpt'  => 'Pahami syarat wajib, standar APD fall arrest, serta masa berlaku lisensi TKBT Tingkat 2 sesuai Permenaker No. 9 Tahun 2016.',
    ),
    array(
        'category' => 'Manajemen K3',
        'date'     => '04 September 2025',
        'read'     => '5 menit baca',
        'title'    => 'Langkah Praktis Menyusun HIRADC Sebelum Proyek Konstruksi Dimulai',
        'excerpt'  => 'Cara sistematis mengidentifikasi potensi bahaya, menilai tingkat risiko, dan menetapkan hierarki pengendalian di lapangan.',
    ),
    array(
        'category' => 'Sertifikasi',
        'date'     => '28 Agustus 2025',
        'read'     => '3 menit baca',
        'title'    => 'Perbedaan Pelatihan Ahli K3 Umum Sertifikasi vs Non Sertifikasi',
        'excerpt'  => 'Kenali kapan perusahaan membutuhkan lisensi resmi KEMNAKER RI dan kapan cukup menggunakan workshop awareness internal.',
    ),
    array(
        'category' => 'Audit & ISO',
        'date'     => '19 Agustus 2025',
        'read'     => '6 menit baca',
        'title'    => 'Checklist Persiapan Audit Internal ISO 45001:2018 Tanpa Panik',
        'excerpt'  => 'Dokumen wajib, bukti implementasi lapangan, dan peran manajemen puncak agar audit sistem manajemen K3 berjalan lancar.',
    ),
    array(
        'category' => 'Tanggap Darurat',
        'date'     => '11 Agustus 2025',
        'read'     => '4 menit baca',
        'title'    => 'Prosedur Dasar Evakuasi Korban di Ruang Terbatas (Confined Space)',
        'excerpt'  => 'Pengujian gas berbahaya, izin kerja aman (PTW), dan peran tim rescue dalam mencegah kecelakaan fatal di ruang terbatas.',
    ),
    array(
        'category' => 'Alat Berat',
        'date'     => '02 Agustus 2025',
        'read'     => '4 menit baca',
        'title'    => 'Kenapa Operator Forklift Wajib Memiliki SIO Resmi di Area Gudang?',
        'excerpt'  => 'Mengenal kelas lisensi SIO operator pesawat angkat angkut serta sanksi kepatuhan K3 bagi perusahaan manufaktur dan logistik.',
    ),
);
?>

<main id="main-content" class="site-main subpage">
    <section class="subpage-hero">
        <div class="container">
            <p class="subpage-kicker">Wawasan &amp; Edukasi</p>
            <h1 class="subpage-title">Artikel K3 &amp; Pengembangan Kompetensi</h1>
            <p class="subpage-lead">
                Informasi terbaru seputar regulasi KEMNAKER RI, tips keselamatan kerja lapangan, dan panduan sertifikasi profesi.
            </p>
        </div>
    </section>

    <section class="subpage-section">
        <div class="container">
            <div class="article-grid">
                <?php foreach ( $articles as $art ) : ?>
                    <article class="article-card">
                        <div class="article-card__meta">
                            <span class="article-tag"><?php echo esc_html( $art['category'] ); ?></span>
                            <span class="article-date"><?php echo esc_html( $art['date'] ); ?> &bull; <?php echo esc_html( $art['read'] ); ?></span>
                        </div>
                        <h2 class="article-card__title"><?php echo esc_html( $art['title'] ); ?></h2>
                        <p class="article-card__excerpt"><?php echo esc_html( $art['excerpt'] ); ?></p>
                        <a href="<?php echo esc_url( home_url( '/pendaftaran/' ) ); ?>" class="article-card__link">
                            Diskusikan Topik Ini &rarr;
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>