<?php get_header(); ?>

<main id="main-content" class="site-main">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h2><?php the_title(); ?></h2>
                <div><?php the_content(); ?></div>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <p><?php esc_html_e( 'Konten belum tersedia.', 'arena-wisata' ); ?></p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>