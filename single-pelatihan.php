<?php
get_header();

while ( have_posts() ) :
    the_post();

    $post_id  = get_the_ID();
    $title    = get_the_title();
    $category = get_post_meta( $post_id, '_aw_category', true ) ?: 'K3 & Safety';
    $method   = get_post_meta( $post_id, '_aw_method', true ) ?: 'Online';
    $type     = get_post_meta( $post_id, '_aw_type', true ) ?: 'Sertifikasi';
    $location = get_post_meta( $post_id, '_aw_location', true ) ?: 'Yogyakarta';
    $date_lbl = get_post_meta( $post_id, '_aw_date', true ) ?: '12 September 2025';
    $thumb    = get_the_post_thumbnail_url( $post_id, 'large' );

    $detail  = arena_wisata_get_training_detail_sections( $method, $location, $date_lbl );
    $related = array_slice( arena_wisata_get_trainings( $post_id, 3 ), 0, 3 );
?>

<main id="main-content" class="site-main detail-page">
    <!-- 1. HERO 2 KOLOM -->
    <section class="detail-hero">
        <div class="container detail-hero__grid">
            <div class="detail-hero__content">
                <h1 class="detail-hero__title"><?php echo esc_html( $title ); ?></h1>

                <div class="detail-cert-notice">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                    <span>Sertifikat resmi dikeluarkan oleh KEMNAKER RI dan berlaku nasional</span>
                </div>

                <div class="detail-hero__cta">
                    <a href="#quickRegForm" class="btn btn-primary btn-pill">
                        Daftar Pelatihan Sekarang
                    </a>
                </div>
            </div>

            <div class="detail-hero__media">
                <?php if ( $thumb ) : ?>
                    <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $title ); ?>">
                <?php else : ?>
                    <div class="detail-hero__placeholder" aria-hidden="true">
                        <svg viewBox="0 0 460 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="460" height="300" rx="18" fill="url(#heroBg)" />
                            <rect x="24" y="24" width="120" height="252" rx="10" fill="white" fill-opacity="0.35" />
                            <rect x="40" y="44" width="26" height="26" rx="4" fill="#93C5FD" />
                            <rect x="78" y="44" width="26" height="26" rx="4" fill="#93C5FD" />
                            <rect x="40" y="84" width="26" height="26" rx="4" fill="#93C5FD" />
                            <rect x="78" y="84" width="26" height="26" rx="4" fill="#93C5FD" />
                            <rect x="40" y="124" width="26" height="26" rx="4" fill="#93C5FD" />
                            <rect x="78" y="124" width="26" height="26" rx="4" fill="#93C5FD" />
                            <!-- Worker 1 -->
                            <circle cx="205" cy="112" r="28" fill="#FDE68A" />
                            <path d="M172 106C172 86 187 72 205 72C223 72 238 86 238 106H172Z" fill="#F97316" />
                            <rect x="166" y="103" width="78" height="9" rx="4.5" fill="#EA580C" />
                            <path d="M155 215C155 178 175 158 205 158C235 158 255 178 255 215V300H155V215Z" fill="#1D4ED8" />
                            <path d="M168 164H242L248 300H162L168 164Z" fill="#F97316" />
                            <path d="M188 164L205 218L222 164" stroke="#FFFFFF" stroke-width="8" stroke-linecap="round" />
                            <!-- Worker 2 -->
                            <circle cx="315" cy="100" r="30" fill="#FED7AA" />
                            <path d="M280 94C280 73 296 58 315 58C334 58 350 73 350 94H280Z" fill="#FFFFFF" />
                            <rect x="274" y="91" width="82" height="9" rx="4.5" fill="#E2E8F0" />
                            <path d="M262 210C262 170 284 148 315 148C346 148 368 170 368 210V300H262V210Z" fill="#0F172A" />
                            <path d="M276 156H354L362 300H268L276 156Z" fill="#EA580C" />
                            <path d="M296 156L315 214L334 156" stroke="#FFFFFF" stroke-width="8" stroke-linecap="round" />
                            <defs>
                                <linearGradient id="heroBg" x1="0" y1="0" x2="460" y2="300" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#EFF6FF" />
                                    <stop offset="1" stop-color="#BFDBFE" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 2. INFO STRIP 3 METADATA -->
    <section class="detail-meta-strip" aria-label="Ringkasan Pelatihan">
        <div class="container detail-meta-strip__list">
            <div class="meta-strip-item">
                <span class="meta-strip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                </span>
                <div>
                    <span class="meta-strip-label">Metode</span>
                    <strong><?php echo esc_html( $method ); ?> &bull; <?php echo esc_html( $type ); ?></strong>
                </div>
            </div>

            <div class="meta-strip-item">
                <span class="meta-strip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </span>
                <div>
                    <span class="meta-strip-label">Jadwal Terdekat</span>
                    <strong><?php echo esc_html( $date_lbl ); ?></strong>
                </div>
            </div>

            <div class="meta-strip-item">
                <span class="meta-strip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </span>
                <div>
                    <span class="meta-strip-label">Lokasi</span>
                    <strong><?php echo esc_html( $location ); ?></strong>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. STICKY ANCHOR TABS -->
    <nav class="detail-tabs" id="detailTabs" aria-label="Navigasi Bagian Pelatihan">
        <div class="container detail-tabs__list">
            <a href="#deskripsi" class="detail-tab is-active">Deskripsi</a>
            <a href="#kurikulum" class="detail-tab">Kurikulum</a>
            <a href="#persyaratan" class="detail-tab">Persyaratan</a>
            <a href="#fasilitas" class="detail-tab">Fasilitas</a>
            <a href="#training-method" class="detail-tab">Training Method</a>
            <a href="#jadwal" class="detail-tab">Jadwal</a>
        </div>
    </nav>

    <!-- 4. MAIN 2-COLUMN CONTENT + STICKY SIDEBAR FORM -->
    <section class="detail-body">
        <div class="container detail-layout">
            <!-- KIRI: KONTEN DETAIL -->
            <div class="detail-content">
                <!-- Tentang Pelatihan -->
                <div class="detail-block" id="deskripsi">
                    <h2 class="detail-block__heading">Tentang Pelatihan</h2>
                    <div class="detail-prose">
                        <?php the_content(); ?>
                    </div>
                </div>

                <!-- Modul yang Dipelajari (Accordion) -->
                <div class="detail-block" id="kurikulum">
                    <h2 class="detail-block__heading">Modul yang Dipelajari</h2>
                    <div class="accordion-list">
                        <?php foreach ( $detail['modules'] as $index => $mod ) : ?>
                            <div class="accordion-item <?php echo $mod['open'] ? 'is-open' : ''; ?>">
                                <button
                                    type="button"
                                    class="accordion-trigger"
                                    aria-expanded="<?php echo $mod['open'] ? 'true' : 'false'; ?>"
                                    aria-controls="acc-panel-<?php echo esc_attr( $index ); ?>"
                                >
                                    <span><?php echo esc_html( $mod['group'] ); ?></span>
                                    <svg class="accordion-chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </button>
                                <div class="accordion-panel" id="acc-panel-<?php echo esc_attr( $index ); ?>" <?php echo $mod['open'] ? '' : 'hidden'; ?>>
                                    <ul class="module-items">
                                        <?php foreach ( $mod['items'] as $module_title ) : ?>
                                            <li>
                                                <span class="list-check-icon" aria-hidden="true">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                                </span>
                                                <span><?php echo esc_html( $module_title ); ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Persyaratan Peserta -->
                <div class="detail-block" id="persyaratan">
                    <h2 class="detail-block__heading">Persyaratan Peserta</h2>
                    <ul class="soft-checklist">
                        <?php foreach ( $detail['requirements'] as $req ) : ?>
                            <li>
                                <span class="list-check-icon" aria-hidden="true">&#10003;</span>
                                <span><?php echo esc_html( $req ); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Fasilitas -->
                <div class="detail-block" id="fasilitas">
                    <h2 class="detail-block__heading">Fasilitas</h2>
                    <ul class="soft-checklist">
                        <?php foreach ( $detail['facilities'] as $fac ) : ?>
                            <li>
                                <span class="list-check-icon" aria-hidden="true">&#10003;</span>
                                <span><?php echo esc_html( $fac ); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Training Method -->
                <div class="detail-block" id="training-method">
                    <h2 class="detail-block__heading">Training Method</h2>
                    <ul class="soft-checklist">
                        <?php foreach ( $detail['methods'] as $tm ) : ?>
                            <li>
                                <span class="list-check-icon" aria-hidden="true">&#10003;</span>
                                <span><?php echo esc_html( $tm ); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Jadwal Pelatihan Tersedia -->
                <div class="detail-block" id="jadwal">
                    <h2 class="detail-block__heading">Jadwal Pelatihan Tersedia</h2>
                    <div class="schedule-table-wrap">
                        <table class="schedule-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Metode</th>
                                    <th>Kota</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ( $detail['schedules'] as $sch ) : ?>
                                    <tr>
                                        <td>
                                            <span class="schedule-date-cell">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                                <?php echo esc_html( $sch['date'] ); ?>
                                            </span>
                                        </td>
                                        <td><?php echo esc_html( $sch['method'] ); ?></td>
                                        <td><?php echo esc_html( $sch['location'] ); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- KANAN: STICKY SIDEBAR FORM -->
            <aside class="detail-sidebar" aria-label="Formulir Pendaftaran Cepat">
                <div class="sidebar-form-card" id="quickRegForm">
                    <form class="aw-ajax-form" data-form-type="quick_registration" novalidate>
                        <?php wp_nonce_field( 'arena_wisata_form_nonce', 'aw_nonce' ); ?>
                        <input type="hidden" name="training_title" value="<?php echo esc_attr( $title ); ?>">

                        <div class="form-group">
                            <label for="qr_nama">Nama Lengkap <span class="req">*</span></label>
                            <input type="text" id="qr_nama" name="nama_lengkap" class="pill-input" placeholder="Masukkan nama lengkap" required>
                            <span class="field-error" aria-live="polite"></span>
                        </div>

                        <div class="form-group">
                            <label for="qr_perusahaan">Nama Perusahaan <span class="req">*</span></label>
                            <input type="text" id="qr_perusahaan" name="nama_perusahaan" class="pill-input" placeholder="Masukkan nama perusahaan" required>
                            <span class="field-error" aria-live="polite"></span>
                        </div>

                        <div class="form-group">
                            <label for="qr_email">Email <span class="req">*</span></label>
                            <input type="email" id="qr_email" name="email" class="pill-input" placeholder="contoh@perusahaan.com" required>
                            <span class="field-error" aria-live="polite"></span>
                        </div>

                        <div class="form-group">
                            <label for="qr_hp">No HP <span class="req">*</span></label>
                            <input type="tel" id="qr_hp" name="no_hp" class="pill-input" placeholder="08xxxxxxxxxx" required>
                            <span class="field-error" aria-live="polite"></span>
                        </div>

                        <div class="form-group">
                            <label for="qr_peserta">Jumlah Peserta <span class="req">*</span></label>
                            <input type="number" id="qr_peserta" name="jumlah_peserta" class="pill-input" min="1" placeholder="Contoh: 5" required>
                            <span class="field-error" aria-live="polite"></span>
                        </div>

                        <div class="form-group">
                            <label for="qr_pesan">Pesan <span class="req">*</span></label>
                            <textarea id="qr_pesan" name="pesan" class="pill-input pill-textarea" rows="3" placeholder="Tuliskan kebutuhan pelatihan Anda" required></textarea>
                            <span class="field-error" aria-live="polite"></span>
                        </div>

                        <button type="submit" class="btn btn-primary btn-pill btn-block">
                            Daftar Pelatihan Sekarang
                        </button>

                        <p class="sidebar-form-alt">
                            Ingin mendaftar secara bertahap?
                            <a href="<?php echo esc_url( add_query_arg( 'pelatihan', rawurlencode( $title ), home_url( '/pendaftaran/' ) ) ); ?>">Buka Form 3 Langkah &rarr;</a>
                        </p>
                    </form>
                </div>
            </aside>
        </div>
    </section>

    <!-- 5. PELATIHAN YANG MUNGKIN ANDA BUTUHKAN -->
    <section class="related-section">
        <div class="container">
            <h2 class="section-heading">Pelatihan yang Mungkin Anda Butuhkan</h2>
            <div class="training-grid">
                <?php
                foreach ( $related as $rel_item ) {
                    get_template_part( 'template-parts/card-pelatihan', null, $rel_item );
                }
                ?>
            </div>
        </div>
    </section>
</main>

<?php
endwhile;
get_footer();