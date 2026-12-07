<?php
$item = wp_parse_args( $args, array(
    'title'         => 'Pelatihan Ahli K3 Umum',
    'category'      => 'K3 & Safety',
    'method'        => 'Online',
    'type'          => 'Sertifikasi',
    'location'      => 'Yogyakarta',
    'date'          => '12 September 2025',
    'iso_date'      => '2025-09-12',
    'slug'          => 'tkbt-tingkat-2-kemnaker-ri',
    'url'           => '',
    'thumbnail_url' => '',
    'accent'        => '#1d56b3',
) );

$card_url     = ! empty( $item['url'] ) ? $item['url'] : home_url( '/pelatihan/' . $item['slug'] . '/' );
$method_class = ( 'Offline' === $item['method'] ) ? 'badge-method--offline' : 'badge-method--online';
?>
<article
    class="training-card"
    data-title="<?php echo esc_attr( strtolower( $item['title'] ) ); ?>"
    data-category="<?php echo esc_attr( $item['category'] ); ?>"
    data-method="<?php echo esc_attr( $item['method'] ); ?>"
    data-type="<?php echo esc_attr( $item['type'] ); ?>"
    data-location="<?php echo esc_attr( $item['location'] ); ?>"
    data-date="<?php echo esc_attr( $item['iso_date'] ); ?>"
>
    <a href="<?php echo esc_url( $card_url ); ?>" class="training-card__link">
        <div class="training-card__thumb" style="--thumb-accent: <?php echo esc_attr( $item['accent'] ); ?>;">
            <span class="badge-method <?php echo esc_attr( $method_class ); ?>">
                <?php echo esc_html( $item['method'] ); ?>
            </span>

            <?php if ( ! empty( $item['thumbnail_url'] ) ) : ?>
                <img src="<?php echo esc_url( $item['thumbnail_url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy">
            <?php else : ?>
                <!-- Placeholder Ilustrasi Profesional K3 (otomatis terganti jika Featured Image diupload) -->
                <div class="thumb-placeholder" aria-hidden="true">
                    <svg viewBox="0 0 120 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="120" height="96" fill="url(#cardGrad)" />
                        <circle cx="96" cy="20" r="26" fill="white" fill-opacity="0.08" />
                        <circle cx="44" cy="40" r="11" fill="#FDE68A" />
                        <path d="M31 38C31 31 37 26 44 26C51 26 57 31 57 38H31Z" fill="#F97316" />
                        <rect x="29" y="37" width="30" height="3.5" rx="1.75" fill="#EA580C" />
                        <path d="M27 72C27 59 34 53 44 53C54 53 61 59 61 72V96H27V72Z" fill="#F97316" />
                        <path d="M36 54L44 70L52 54" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" />
                        <circle cx="78" cy="44" r="10" fill="#FED7AA" />
                        <path d="M66 42C66 36 71 31 78 31C85 31 90 36 90 42H66Z" fill="#FFFFFF" />
                        <path d="M63 74C63 62 69 56 78 56C87 56 93 62 93 74V96H63V74Z" fill="#1E293B" />
                        <defs>
                            <linearGradient id="cardGrad" x1="0" y1="0" x2="120" y2="96" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#DBEAFE" />
                                <stop offset="1" stop-color="#93C5FD" />
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
            <?php endif; ?>
        </div>

        <div class="training-card__body">
            <h3 class="training-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
            <p class="training-card__meta">
                <span><?php echo esc_html( $item['category'] ); ?></span>
                <span class="meta-sep">|</span>
                <span><?php echo esc_html( $item['location'] ); ?></span>
            </p>
            <p class="training-card__date">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <span><?php echo esc_html( $item['date'] ); ?></span>
            </p>
        </div>
    </a>
</article>