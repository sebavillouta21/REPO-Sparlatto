<?php
function sparlatto_theme_setup() {
    add_theme_support('woocommerce');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(array(
        'primary' => __('Menú Principal', 'sparlatto')
    ));
}
add_action('after_setup_theme', 'sparlatto_theme_setup');

function sparlatto_enqueue_styles() {
    wp_enqueue_style('sparlatto-style', get_stylesheet_uri());
    
    // Tailwind and Fonts will be loaded directly in header.php for simplicity since they use CDNs
}
add_action('wp_enqueue_scripts', 'sparlatto_enqueue_styles');

/**
 * Lee todas las fotos que existan en assets/images/decoraciones/.
 * El mantenedor real de la vitrina de decoración es esa carpeta: cada foto
 * que se agregue ahí aparece automáticamente donde se use esta función,
 * sin tocar código.
 */
function sparlatto_decoracion_fotos() {
    $dir = get_template_directory() . '/assets/images/decoraciones';
    $fotos = array();
    if (!is_dir($dir)) {
        return $fotos;
    }
    $permitidas = array('jpg', 'jpeg', 'png', 'webp');
    $archivos = scandir($dir);
    natsort($archivos);
    foreach ($archivos as $archivo) {
        $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
        if (in_array($ext, $permitidas, true)) {
            $fotos[] = get_template_directory_uri() . '/assets/images/decoraciones/' . rawurlencode($archivo);
        }
    }
    return $fotos;
}
