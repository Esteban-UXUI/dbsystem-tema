<?php
function dbs_cargar_estilos() {
    $dir = get_theme_file_path();
    wp_enqueue_style(
        'dbs-roboto',
        'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&display=swap',
        [],
        null
    );
    wp_enqueue_style(
        'dbs-tokens',
        get_theme_file_uri('/tokens.css'),
        [],
        file_exists($dir . '/tokens.css') ? filemtime($dir . '/tokens.css') : '1.0.1'
    );
    wp_enqueue_style(
        'dbs-components',
        get_theme_file_uri('/components.css'),
        ['dbs-tokens'],
        file_exists($dir . '/components.css') ? filemtime($dir . '/components.css') : '1.0.1'
    );
}
add_action('wp_enqueue_scripts', 'dbs_cargar_estilos');
add_action('enqueue_block_editor_assets', 'dbs_cargar_estilos');

function dbs_registrar_patrones() {
    register_block_pattern_category(
        'dbsystem',
        ['label' => 'DB System']
    );

    register_block_pattern(
        'dbsystem/hero-b2b',
        [
            'title'      => 'Hero DB System',
            'categories' => ['dbsystem'],
            'content'    => '<!-- wp:group {"className":"dbs-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group dbs-hero"><!-- wp:heading {"level":1,"className":"dbs-hero__title"} -->
<h1 class="wp-block-heading dbs-hero__title">Infraestructura TI y Nube Privada para empresas</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"dbs-hero__text"} -->
<p class="dbs-hero__text">Diseñamos y operamos entornos seguros, escalables y de alta disponibilidad.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"dbs-btn"} -->
<div class="wp-block-button dbs-btn"><a class="wp-block-button__link wp-element-button" href="#contacto">Hablar con un especialista</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->',
        ]
    );
}
add_action('init', 'dbs_registrar_patrones');