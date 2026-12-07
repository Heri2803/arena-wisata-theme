<?php
/*
Template Name: Aktivitas
*/
get_header();

$activities = array(
    array(
        'tag'      => 'Praktik Lapangan',
        'location' => 'Yogyakarta',
        'date'     => 'September 2025',
        'title'    => 'Simulasi Pemasangan Fall Arrest & Rescue TKBT Tingkat 2',
        'desc'     => 'Peserta mempraktikkan langsung teknik pengamanan tubuh di ketinggian bersama asesor KEMNAKER RI.',
    ),
    array(
        'tag'      => 'Sertifikasi KEMNAKER',
        'location' => 'Jakarta',
        'date'     => 'Agustus 2025',
        'title'    => 'Batch 48 Pembinaan Calon Ahli K3 Umum Nasional',
        'desc'     => 'Pembekalan regulasi K3, observasi lapangan industri, dan seminar akhir bersama 35 peserta perusahaan.',
    ),
    array(
        'tag'      => 'In-House Training',
        'location' => 'Surabaya',
        'date'     => 'Agustus 2025',
        'title'    => 'In-House Training Basic Fire Fighting & Tanggap Darurat',
        'desc'     => 'Latihan pemadaman api menggunakan APAR dan hidran untuk tim tanggap darurat pabrik manufaktur.',
    ),
    array(
        'tag'      => 'Praktik Lapangan',
        'location' => 'Bandung',
        'date'     => 'Juli 2025',
        'title'    => 'Uji Kompetensi & Praktik Operator Forklift Kelas 2',
        'desc'     => 'Evaluasi manuver aman, pengecekan harian unit, dan uji teori keselamatan operasional gudang.',
    ),
    array(
        'tag'      => 'In-House Training',
        'location' => 'Yogyakarta',
        'date'     => 'Juli 2025',
        'title'    => 'Workshop Penyusunan HIRADC & Audit Internal ISO 45001',
        'desc'     => 'Pendampingan langsung bagi tim HSE dan supervisor proyek dalam menyusun dokumen penilaian risiko.',
    ),
    array(
        'tag'      => 'Sertifikasi KEMNAKER',
        'location' => 'Jakarta',
        'date'     => 'Juni 2025',
        'title'    => 'Pembinaan Petugas P3K di Tempat Kerja & Simulasi CPR',
        'desc'     => 'Pelatihan pertolongan pertama gawat darurat kerja bersama dokter hiperkes dan instruktur bersertifikat.',
    ),
);
?>

<main id="main-content" class="site-main subpage">
    <section class="subpage-hero">
        <div class="container">
            <p class="subpage-kicker">Dokumentasi &amp; Portofolio</p>
            <h1 class="subpage-title">Aktivitas Pelatihan Fresh Consultant</h1>
            <p class="subpage-lead">
                Rekam jejak kegiatan kelas sertifikasi, simulasi praktik lapangan, dan in-house training bersama mitra perusahaan.
            </p>
        </div>
    </section>

    <section class="subpage-section">
        <div class="container">
            <div class="activity-filters" role="group" aria-label="Filter kategori aktivitas">
                <button type="button" class="activity-filter-btn is-active" data-activity-filter="all">Semua</button>
                <button type="button" class="activity-filter-btn" data-activity-filter="Sertifikasi KEMNAKER">Sertifikasi KEMNAKER</button>
                <button type="button" class="activity-filter-btn" data-activity-filter="Praktik Lapangan">Praktik Lapangan</button>
                <button type="button" class="activity-filter-btn" data-activity-filter="In-House Training">In-House Training</button>
            </div>

            <div class="activity-grid">
                <?php foreach ( $activities as $act ) : ?>
                    <article class="activity-card" data-activity-tag="<?php echo esc_attr( $act['tag'] ); ?>">
                        <div class="activity-card__banner">
                            <span class="activity-badge"><?php echo esc_html( $act['tag'] ); ?></span>
                            <span class="activity-loc"><?php echo esc_html( $act['location'] ); ?> &bull; <?php echo esc_html( $act['date'] ); ?></span>
                        </div>
                        <div class="activity-card__body">
                            <h2><?php echo esc_html( $act['title'] ); ?></h2>
                            <p><?php echo esc_html( $act['desc'] ); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>