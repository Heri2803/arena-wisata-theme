<?php
/*
Template Name: Tentang Kami
*/
get_header();
?>

<main id="main-content" class="site-main subpage">
    <section class="subpage-hero">
        <div class="container">
            <p class="subpage-kicker">Profil Perusahaan</p>
            <h1 class="subpage-title">Tentang PT Fresh Galang Mandiri</h1>
            <p class="subpage-lead">
                Mitra terpercaya dalam pembinaan, sertifikasi K3 resmi KEMNAKER RI, dan pengembangan kompetensi SDM industri di seluruh Indonesia.
            </p>
        </div>
    </section>

    <section class="subpage-section">
        <div class="container about-grid">
            <div class="about-text">
                <h2 class="section-heading">Komitmen Kami terhadap Keselamatan &amp; Profesionalisme</h2>
                <p>
                    <strong>Fresh Consultant (PT Fresh Galang Mandiri)</strong> adalah Perusahaan Jasa Keselamatan dan Kesehatan Kerja (PJK3) yang berpusat di Yogyakarta dan terdaftar resmi di <strong>ALPK3 Indonesia</strong> serta tersertifikasi sistem manajemen <strong>ISO 9001 &amp; ISO 45001</strong>.
                </p>
                <p>
                    Kami membantu perusahaan konstruksi, manufaktur, energi, dan perkantoran memenuhi regulasi K3 nasional melalui pelatihan berbasis praktik lapangan bersama instruktur praktisi berpengalaman.
                </p>
                <a href="<?php echo esc_url( home_url( '/pendaftaran/' ) ); ?>" class="btn btn-primary btn-pill">
                    Konsultasi Kebutuhan Pelatihan
                </a>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <strong>10+</strong>
                    <span>Tahun Pengalaman PJK3</span>
                </div>
                <div class="stat-card">
                    <strong>5.000+</strong>
                    <span>Alumni Tersertifikasi</span>
                </div>
                <div class="stat-card">
                    <strong>30+</strong>
                    <span>Program K3 &amp; Teknis</span>
                </div>
                <div class="stat-card">
                    <strong>100%</strong>
                    <span>Instruktur Praktisi</span>
                </div>
            </div>
        </div>
    </section>

    <section class="subpage-section subpage-section--tinted">
        <div class="container vision-grid">
            <div class="info-box-card">
                <h3>Visi Kami</h3>
                <p>Menjadi lembaga pembinaan dan konsultansi K3 terdepan di Indonesia yang melahirkan tenaga kerja kompeten, tersertifikasi, dan berbudaya keselamatan tinggi.</p>
            </div>
            <div class="info-box-card">
                <h3>Misi Kami</h3>
                <ul class="soft-checklist">
                    <li><span class="list-check-icon" aria-hidden="true">&#10003;</span><span>Menyelenggarakan pelatihan sesuai standar KEMNAKER RI dan kebutuhan industri terkini.</span></li>
                    <li><span class="list-check-icon" aria-hidden="true">&#10003;</span><span>Menyediakan layanan kelas publik, daring (online), dan in-house training yang fleksibel.</span></li>
                    <li><span class="list-check-icon" aria-hidden="true">&#10003;</span><span>Mendampingi perusahaan dalam implementasi SMK3 serta sertifikasi ISO berkelanjutan.</span></li>
                </ul>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>