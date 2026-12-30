<?php
if (!defined('ABSPATH')) {
    exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="dbs-header" role="banner">
    <div class="dbs-header__bar">
        <a class="dbs-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="DB System">
            <img
                src="<?php echo esc_url(get_theme_file_uri('/assets/img/logo-db-system.svg')); ?>"
                alt="DB System"
                class="dbs-brand__logo"
            >
            <span class="dbs-brand__name">DB System</span>
        </a>

        <nav class="dbs-nav" aria-label="Navegación principal">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'dbs-nav__list',
                'fallback_cb'    => function () {
                    echo '<ul class="dbs-nav__list">';
                    echo '<li><a href="#inicio">Inicio</a></li>';
                    echo '<li><a href="#nosotros">Nosotros</a></li>';
                    echo '<li><a href="#portafolio">Portafolio</a></li>';
                    echo '<li><a href="#empleo">Únete al equipo</a></li>';
                    echo '<li><a href="#casos">Casos de éxito</a></li>';
                    echo '</ul>';
                },
            ]);
            ?>
        </nav>

        <div class="dbs-header__actions">
            <form class="dbs-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                <label class="screen-reader-text" for="dbs-search-input">Buscar</label>
                <input id="dbs-search-input" type="search" name="s" placeholder="Buscar" aria-label="Buscar">
                <button type="submit" class="dbs-icon-btn" aria-label="Abrir búsqueda">
                    <span aria-hidden="true">&#128269;</span>
                </button>
            </form>

            <a class="dbs-btn-primary" href="#contacto">Agendar asesoría</a>
            <a class="dbs-btn-outline" href="#mesa-de-servicio">Mesa de servicio</a>

            <div class="dbs-region" aria-label="Región">
                <span class="dbs-region__flag" aria-hidden="true">CO</span>
                <span class="dbs-region__chevron" aria-hidden="true">&#9662;</span>
            </div>
        </div>
    </div>
</header>