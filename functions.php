<?php
if (!defined('ABSPATH')) {
    exit;
}

function dbs_configurar_tema() {
    add_theme_support('editor-styles');
    add_editor_style(['tokens.css', 'components.css']);

    register_nav_menus([
        'primary' => 'Menú principal DB System',
    ]);
}
add_action('after_setup_theme', 'dbs_configurar_tema');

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
}
add_action('init', 'dbs_registrar_patrones');