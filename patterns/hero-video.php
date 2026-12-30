<?php
/**
 * Title: Hero Video DB System
 * Slug: dbsystem/hero-video
 * Categories: dbsystem
 */

$video_url  = esc_url(get_theme_file_uri('/assets/media/hero-bg.mp4'));
$poster_url = esc_url(get_theme_file_uri('/assets/media/hero-poster.jpg'));
$logo_url   = esc_url(get_theme_file_uri('/assets/img/logo-db-system.svg'));
?>
<!-- wp:group {"className":"dbs-hero-video","layout":{"type":"constrained"}} -->
<section class="wp-block-group dbs-hero-video" id="inicio" aria-label="Presentación DB System">
    <div class="dbs-hero-video__media" aria-hidden="true">
        <video
            class="dbs-hero-video__player"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            poster="<?php echo $poster_url; ?>"
        >
            <source src="<?php echo $video_url; ?>" type="video/mp4">
        </video>
        <div class="dbs-hero-video__overlay"></div>
    </div>

    <div class="dbs-hero-video__content">
        <!-- wp:heading {"level":1,"className":"dbs-hero-video__title"} -->
        <h1 class="wp-block-heading dbs-hero-video__title">Más de 29 años acompañando a empresas líderes a evolucionar su ecosistema digital.</h1>
        <!-- /wp:heading -->
    </div>

    <div class="dbs-hero-video__footer">
        <div class="dbs-hero-video__col dbs-hero-video__col--cta">
            <a class="dbs-hero-card" href="#contacto">
                <span class="dbs-hero-card__badge" aria-hidden="true">
                    <img src="<?php echo $logo_url; ?>" alt="">
                </span>
                <span class="dbs-hero-card__copy">
                    <strong>Agenda una conversación con nuestros especialistas.</strong>
                    <span>Analizamos el estado actual de tu operación.</span>
                </span>
                <span class="dbs-hero-card__arrow" aria-hidden="true">&#8594;</span>
            </a>
        </div>

        <div class="dbs-hero-video__col dbs-hero-video__col--meta">
            <p class="dbs-hero-video__subcopy">
                Más de 29 años acompañando<br>
                a empresas líderes a evolucionar su ecosistema digital.
            </p>
            <a class="dbs-scroll-down" href="#siguiente-seccion" aria-label="Bajar a la siguiente sección">&#8595;</a>
        </div>
    </div>
</section>
<!-- /wp:group -->