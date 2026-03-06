<?php
/*
Plugin Name: Newestler
Description: Generador de boletines semanales para Contraplano. Incluye bloque de Gutenberg y 
shortcode para mostrar el boletín
Intrucciones :
1. Instala y activa el plugin.
2-Ve a  entradas o agregar una de estas 
3- Escribe  /new y espera que carge el bloque que se llama Newestler-Boletin semanal
4-selecciona el bloque anterior y en la barra lateral escribe tus filtro de fecha inicio y fin 
5-Selecciona generar reporte y luego publica la entrada o pagina para ver los resultados 
6-Dentro del editor puedes descargar el boletin en html y para ello presiona descargar.
Version: 2.0.2
Author: Constanza Leiva-Eduardo Velazquez
Text Domain: newestler
Domain Path: /languages
*/

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'NEWESTLER_VERSION', '2.0.1' );
define( 'NEWESTLER_DIR',     plugin_dir_path( __FILE__ ) );
define( 'NEWESTLER_URL',     plugin_dir_url( __FILE__ ) );

require_once NEWESTLER_DIR . 'includes/helpers.php';
require_once NEWESTLER_DIR . 'public/class-newestler-public.php';

// ── Registrar scripts y bloque ───────────────────────────────────────────────
add_action( 'init', 'newestler_register_block' );
function newestler_register_block() {

    // Registrar script del editor
    wp_register_script(
        'newestler-editor-script',
        NEWESTLER_URL . 'blocks/boletin/editor.js',
        array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-data' ),
        NEWESTLER_VERSION,
        true
    );

    // Registrar estilo del editor
    wp_register_style(
        'newestler-editor-style',
        NEWESTLER_URL . 'blocks/boletin/editor.css',
        array(),
        NEWESTLER_VERSION
    );

    // Registrar estilo público
    wp_register_style(
        'newestler-public-style',
        NEWESTLER_URL . 'assets/css/public.css',
        array(),
        NEWESTLER_VERSION
    );

    // Pasar variables al JS ANTES de que se use el script
    wp_localize_script(
        'newestler-editor-script',
        'newestlerBlock',
        array(
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'newestler_preview' ),
        )
    );

    // Registrar el bloque leyendo block.json (así respeta el apiVersion)
    register_block_type(
        NEWESTLER_DIR . 'blocks/boletin',
        array(
            'editor_script'   => 'newestler-editor-script',
            'editor_style'    => 'newestler-editor-style',
            'style'           => 'newestler-public-style',
            'render_callback' => 'newestler_render_block',
        )
    );
}

function newestler_render_block( $attributes ) {
    $start_date = $attributes['startDate'] ?? '';
    $end_date = $attributes['endDate'] ?? '';
    return Newestler_Public::instance()->generar_html( $start_date, $end_date, false );
}

// ── AJAX: generar HTML del boletín ──────────────────────────────────────────
add_action( 'wp_ajax_newestler_preview', 'newestler_ajax_preview' );
function newestler_ajax_preview() {
    check_ajax_referer( 'newestler_preview', 'nonce' );

    if ( ! current_user_can( 'edit_posts' ) ) {
        wp_send_json_error( 'Sin permisos.' );
    }

    $start_date = sanitize_text_field( $_POST['start_date'] ?? '' );
    $end_date   = sanitize_text_field( $_POST['end_date']   ?? '' );

    $html = Newestler_Public::instance()->generar_html( $start_date, $end_date );

    wp_send_json_success( array( 'html' => $html ) );
}

// ── Shortcode para mostrar el boletín ───────────────────────────────────────
add_shortcode( 'newestler_boletin', 'newestler_shortcode_boletin' );
function newestler_shortcode_boletin( $atts ) {
    $atts = shortcode_atts( array(
        'start_date' => '',
        'end_date'   => '',
    ), $atts );

    return Newestler_Public::instance()->generar_html( $atts['start_date'], $atts['end_date'], false );
}
?>