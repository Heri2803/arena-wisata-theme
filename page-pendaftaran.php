<?php
/*
Template Name: Pendaftaran Pelatihan
*/

get_header();

$prefill_training = isset( $_GET['pelatihan'] ) ? sanitize_text_field( wp_unslash( $_GET['pelatihan'] ) ) : '';
$training_options = function_exists( 'arena_wisata_get_trainings' ) ? arena_wisata_get_trainings() : array();
?>

<main id="main-content" class="site-main registration-page">
    <section class="registration-section">
        <div class="container">
            <div class="registration-card">
                <!-- PANEL KIRI: BANNER NAVY -->
                <div class="registration-banner">
                    <div class="registration-banner__text">
                        <h1>Pendaftaran <br>Pelatihan</h1>
                        <p>Lengkapi data secara bertahap</p>
                    </div>

                    <!-- Ilustrasi Placeholder Pekerja K3 (Helm Putih + Tablet) -->
                    <div class="registration-banner__art" aria-hidden="true">
                        <svg viewBox="0 0 280 320" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Motif lengkungan dekoratif -->
                            <circle cx="240" cy="210" r="120" stroke="white" stroke-opacity="0.08" stroke-width="26" />
                            <circle cx="40" cy="290" r="80" stroke="white" stroke-opacity="0.06" stroke-width="18" />
                            <!-- Kepala & Helm Putih -->
                            <circle cx="140" cy="112" r="34" fill="#FDE68A" />
                            <path d="M98 106C98 81 117 62 140 62C163 62 182 81 182 106H98Z" fill="#FFFFFF" />
                            <rect x="92" y="102" width="96" height="10" rx="5" fill="#E2E8F0" />
                            <path d="M132 63H148V102H132V63Z" fill="#F1F5F9" />
                            <!-- Kacamata Safety -->
                            <rect x="116" y="108" width="20" height="10" rx="4" stroke="#94A3B8" stroke-width="2" fill="white" fill-opacity="0.4" />
                            <rect x="144" y="108" width="20" height="10" rx="4" stroke="#94A3B8" stroke-width="2" fill="white" fill-opacity="0.4" />
                            <!-- Seragam Biru Tua K3 -->
                            <path d="M74 235C74 186 102 162 140 162C178 162 206 186 206 235V320H74V235Z" fill="#1E3A5F" />
                            <path d="M126 162L140 198L154 162" fill="#0F172A" />
                            <!-- Garis Reflektif -->
                            <rect x="86" y="218" width="108" height="8" rx="4" fill="#CBD5E1" fill-opacity="0.65" />
                            <!-- Tablet di Tangan -->
                            <rect x="148" y="210" width="84" height="62" rx="8" transform="rotate(-10 148 210)" fill="#0F172A" stroke="#64748B" stroke-width="3" />
                            <rect x="156" y="218" width="66" height="44" rx="4" transform="rotate(-10 156 218)" fill="#1D56B3" fill-opacity="0.35" />
                        </svg>
                    </div>
                </div>

                <!-- PANEL KANAN: FORM 3 LANGKAH -->
                <div class="registration-form-wrap">
                    <h2 class="registration-heading">Daftarkan kebutuhan pelatihan Anda</h2>

                    <!-- Progress Bar 3 Segmen -->
                    <div class="step-progress" aria-label="Progres pendaftaran">
                        <div class="step-progress__bars">
                            <span class="step-bar is-active" data-bar="1"></span>
                            <span class="step-bar" data-bar="2"></span>
                            <span class="step-bar" data-bar="3"></span>
                        </div>
                        <div class="step-progress__meta">
                            <span id="stepCounter">Langkah 1 dari 3</span>
                            <span id="stepTitle">Kebutuhan Pelatihan</span>
                        </div>
                    </div>

                    <form id="multiStepForm" class="aw-ajax-form" data-form-type="multistep_registration" novalidate>
                        <?php wp_nonce_field( 'arena_wisata_form_nonce', 'aw_nonce' ); ?>

                        <!-- LANGKAH 1: INFORMASI PELATIHAN -->
                        <div class="form-step is-active" data-step="1" data-step-label="Kebutuhan Pelatihan">
                            <h3 class="step-subheading">Informasi Pelatihan</h3>

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label for="ms_judul">Judul Pelatihan <span class="req">*</span></label>
                                    <input
                                        type="text"
                                        id="ms_judul"
                                        name="training_title"
                                        class="pill-input"
                                        list="trainingSuggestions"
                                        value="<?php echo esc_attr( $prefill_training ); ?>"
                                        placeholder="Masukkan judul pelatihan"
                                        required
                                    >
                                    <datalist id="trainingSuggestions">
                                        <?php foreach ( $training_options as $opt ) : ?>
                                            <option value="<?php echo esc_attr( $opt['title'] ); ?>"></option>
                                        <?php endforeach; ?>
                                    </datalist>
                                    <span class="field-error" aria-live="polite"></span>
                                </div>

                                <div class="form-group">
                                    <label for="ms_peserta">Jumlah Peserta <span class="req">*</span></label>
                                    <input
                                        type="number"
                                        id="ms_peserta"
                                        name="jumlah_peserta"
                                        class="pill-input"
                                        min="1"
                                        placeholder="Contoh : 10 Peserta"
                                        required
                                    >
                                    <span class="field-error" aria-live="polite"></span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="ms_perusahaan">Nama Perusahaan <span class="req">*</span></label>
                                <input
                                    type="text"
                                    id="ms_perusahaan"
                                    name="nama_perusahaan"
                                    class="pill-input"
                                    placeholder="Masukkan nama perusahaan"
                                    required
                                >
                                <span class="field-error" aria-live="polite"></span>
                            </div>

                            <div class="step-actions step-actions--end">
                                <button type="button" class="btn btn-primary btn-pill" data-next-step="2">
                                    Selanjutnya &rsaquo;
                                </button>
                            </div>
                        </div>

                        <!-- LANGKAH 2: DATA KONTAK & PIC -->
                        <div class="form-step" data-step="2" data-step-label="Data Kontak & PIC" hidden>
                            <h3 class="step-subheading">Data Kontak &amp; Penanggung Jawab (PIC)</h3>

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label for="ms_nama">Nama Lengkap PIC <span class="req">*</span></label>
                                    <input type="text" id="ms_nama" name="nama_lengkap" class="pill-input" placeholder="Masukkan nama lengkap" required>
                                    <span class="field-error" aria-live="polite"></span>
                                </div>

                                <div class="form-group">
                                    <label for="ms_jabatan">Jabatan / Divisi</label>
                                    <input type="text" id="ms_jabatan" name="jabatan" class="pill-input" placeholder="Contoh : HSE / HRD">
                                </div>
                            </div>

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label for="ms_email">Email <span class="req">*</span></label>
                                    <input type="email" id="ms_email" name="email" class="pill-input" placeholder="nama@perusahaan.com" required>
                                    <span class="field-error" aria-live="polite"></span>
                                </div>

                                <div class="form-group">
                                    <label for="ms_hp">No HP / WhatsApp <span class="req">*</span></label>
                                    <input type="tel" id="ms_hp" name="no_hp" class="pill-input" placeholder="08xxxxxxxxxx" required>
                                    <span class="field-error" aria-live="polite"></span>
                                </div>
                            </div>

                            <div class="step-actions">
                                <button type="button" class="btn btn-outline btn-pill" data-prev-step="1">
                                    &lsaquo; Sebelumnya
                                </button>
                                <button type="button" class="btn btn-primary btn-pill" data-next-step="3">
                                    Selanjutnya &rsaquo;
                                </button>
                            </div>
                        </div>

                        <!-- LANGKAH 3: JADWAL & KONFIRMASI -->
                        <div class="form-step" data-step="3" data-step-label="Jadwal & Konfirmasi" hidden>
                            <h3 class="step-subheading">Preferensi Jadwal &amp; Konfirmasi</h3>

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label for="ms_metode">Metode Pelatihan <span class="req">*</span></label>
                                    <select id="ms_metode" name="metode" class="pill-input" required>
                                        <option value="">Pilih metode pelatihan</option>
                                        <option value="Online">Online (Zoom / Live Class)</option>
                                        <option value="Offline">Offline (Public Class)</option>
                                        <option value="In-House Training">In-House Training (Di Lokasi Perusahaan)</option>
                                    </select>
                                    <span class="field-error" aria-live="polite"></span>
                                </div>

                                <div class="form-group">
                                    <label for="ms_tanggal">Rencana Tanggal Mulai <span class="req">*</span></label>
                                    <input type="date" id="ms_tanggal" name="rencana_tanggal" class="pill-input" min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" required>
                                    <span class="field-error" aria-live="polite"></span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="ms_pesan">Catatan Tambahan</label>
                                <textarea id="ms_pesan" name="pesan" class="pill-input pill-textarea" rows="3" placeholder="Tuliskan catatan khusus, lokasi in-house, atau pertanyaan lainnya (opsional)"></textarea>
                            </div>

                            <!-- Ringkasan Otomatis -->
                            <div class="step-summary" id="registrationSummary">
                                <strong>Ringkasan Pendaftaran:</strong>
                                <p id="summaryText">Silakan periksa kembali data Anda sebelum mengirim.</p>
                            </div>

                            <div class="step-actions">
                                <button type="button" class="btn btn-outline btn-pill" data-prev-step="2">
                                    &lsaquo; Sebelumnya
                                </button>
                                <button type="submit" class="btn btn-primary btn-pill">
                                    Kirim Pendaftaran
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>