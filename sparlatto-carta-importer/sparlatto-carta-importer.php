<?php
/**
 * Plugin Name: Sparlatto - Importador de Carta
 * Description: Crea y actualiza los productos de WooCommerce a partir de un archivo CSV editable con la carta de Sparlatto. Permite subir una nueva versión del CSV y reimportar cuando cambien productos o precios.
 * Version: 1.0.0
 * Author: Sparlatto
 * Text Domain: sparlatto-carta-importer
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SPARLATTO_CARTA_DIR', plugin_dir_path(__FILE__));
define('SPARLATTO_CARTA_DEFAULT_CSV', SPARLATTO_CARTA_DIR . 'data/carta-productos.csv');
define('SPARLATTO_CARTA_ATTRIBUTE_SLUG', 'tamano');
define('SPARLATTO_CARTA_ATTRIBUTE_NAME', 'Tamaño');

/**
 * Ruta del CSV activo: si el usuario subió uno propio desde el panel se usa ese,
 * si no, se usa el que viene incluido con el plugin.
 */
function sparlatto_carta_get_csv_path() {
    $upload_dir = wp_upload_dir();
    $custom_path = trailingslashit($upload_dir['basedir']) . 'sparlatto-carta/carta-productos.csv';
    if (file_exists($custom_path)) {
        return $custom_path;
    }
    return SPARLATTO_CARTA_DEFAULT_CSV;
}

function sparlatto_carta_parse_price($raw) {
    $raw = trim((string) $raw);
    if ($raw === '') {
        return null;
    }
    $digits = preg_replace('/[^0-9]/', '', $raw);
    if ($digits === '') {
        return null;
    }
    return (int) $digits;
}

/**
 * Lee el CSV y devuelve un arreglo de filas asociativas.
 */
/**
 * Detecta si el CSV usa ";" o "," como separador, mirando la primera línea.
 * Excel (con configuración regional en español) guarda con ";", pero Google
 * Sheets y otros programas suelen guardar con "," — así el importador
 * funciona igual sin importar cuál se haya usado para editar el archivo.
 */
function sparlatto_carta_detect_delimiter($primera_linea) {
    $punto_y_coma = substr_count($primera_linea, ';');
    $coma = substr_count($primera_linea, ',');
    return $punto_y_coma >= $coma ? ';' : ',';
}

function sparlatto_carta_read_csv($path) {
    $rows = array();
    if (!file_exists($path)) {
        return $rows;
    }

    $handle = fopen($path, 'r');
    if ($handle === false) {
        return $rows;
    }

    $primera_linea = fgets($handle);
    if ($primera_linea === false) {
        fclose($handle);
        return $rows;
    }
    rewind($handle);
    $delimitador = sparlatto_carta_detect_delimiter($primera_linea);

    $header = fgetcsv($handle, 0, $delimitador);
    if ($header === false) {
        fclose($handle);
        return $rows;
    }
    $header = array_map('trim', $header);

    while (($line = fgetcsv($handle, 0, $delimitador)) !== false) {
        if (count($line) === 1 && trim($line[0]) === '') {
            continue; // fila vacía
        }
        $line = array_pad($line, count($header), '');
        $row = array_combine($header, $line);
        if (trim($row['nombre_es']) === '') {
            continue;
        }
        $rows[] = $row;
    }
    fclose($handle);

    return $rows;
}

/**
 * Busca o crea la categoría de producto y devuelve su term_id.
 */
function sparlatto_carta_get_or_create_category($name) {
    $name = trim($name);
    if ($name === '') {
        return 0;
    }
    $term = term_exists($name, 'product_cat');
    if ($term) {
        return (int) (is_array($term) ? $term['term_id'] : $term);
    }
    $inserted = wp_insert_term($name, 'product_cat');
    if (is_wp_error($inserted)) {
        return 0;
    }
    return (int) $inserted['term_id'];
}

/**
 * Asegura que exista el atributo global "Tamaño" usado por los productos con variantes.
 */
function sparlatto_carta_ensure_size_attribute() {
    global $wpdb;

    $taxonomy = wc_attribute_taxonomy_name(SPARLATTO_CARTA_ATTRIBUTE_SLUG);

    if (!taxonomy_exists($taxonomy)) {
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT attribute_id FROM {$wpdb->prefix}woocommerce_attribute_taxonomies WHERE attribute_name = %s",
            SPARLATTO_CARTA_ATTRIBUTE_SLUG
        ));

        if (!$existing) {
            wc_create_attribute(array(
                'name'         => SPARLATTO_CARTA_ATTRIBUTE_NAME,
                'slug'         => SPARLATTO_CARTA_ATTRIBUTE_SLUG,
                'type'         => 'select',
                'order_by'     => 'menu_order',
                'has_archives' => false,
            ));
            delete_transient('wc_attribute_taxonomies');
        }

        // WooCommerce necesita registrar la taxonomía en este mismo request.
        WC_Post_Types::register_taxonomies();
    }

    return $taxonomy;
}

function sparlatto_carta_get_or_create_size_term($taxonomy, $label) {
    $label = trim($label);
    if ($label === '') {
        return 0;
    }
    $term = term_exists($label, $taxonomy);
    if ($term) {
        return (int) (is_array($term) ? $term['term_id'] : $term);
    }
    $inserted = wp_insert_term($label, $taxonomy);
    if (is_wp_error($inserted)) {
        return 0;
    }
    return (int) $inserted['term_id'];
}

function sparlatto_carta_build_description($row) {
    $parts = array();
    if (!empty($row['descripcion_es'])) {
        $parts[] = '<p>' . esc_html($row['descripcion_es']) . '</p>';
    }
    if (!empty($row['descripcion_en'])) {
        $parts[] = '<p><em>' . esc_html($row['descripcion_en']) . '</em></p>';
    }
    if (!empty($row['nota'])) {
        $parts[] = '<p><small>' . esc_html($row['nota']) . '</small></p>';
    }
    return implode("\n", $parts);
}

/**
 * Crea o actualiza un producto (simple o variable según cuántos precios traiga la fila).
 * Devuelve una línea de texto para el log.
 */
function sparlatto_carta_upsert_product($row) {
    $sku = sanitize_title($row['nombre_es']);
    if ($sku === '') {
        return null;
    }

    $tiers = array();
    for ($i = 1; $i <= 3; $i++) {
        $label = isset($row["variante$i"]) ? trim($row["variante$i"]) : '';
        $price = sparlatto_carta_parse_price(isset($row["precio$i"]) ? $row["precio$i"] : '');
        if ($price !== null) {
            $tiers[] = array('label' => $label, 'price' => $price);
        }
    }

    $title = trim($row['nombre_es']);
    if (!empty($row['nombre_en'])) {
        $title .= ' / ' . trim($row['nombre_en']);
    }

    $existing_id = wc_get_product_id_by_sku($sku);
    $is_variable = count($tiers) > 1;

    if ($existing_id) {
        $product = wc_get_product($existing_id);
        $needs_swap = ($is_variable && !$product->is_type('variable')) || (!$is_variable && $product->is_type('variable'));
        if ($needs_swap) {
            wp_delete_post($existing_id, true);
            $existing_id = 0;
            $product = null;
        }
    }

    if (!$existing_id) {
        $product = $is_variable ? new WC_Product_Variable() : new WC_Product_Simple();
        $product->set_sku($sku);
    }

    $product->set_name($title);
    $product->set_description(sparlatto_carta_build_description($row));
    $product->set_status('publish');
    $product->set_catalog_visibility('visible');

    $cat_id = sparlatto_carta_get_or_create_category($row['categoria']);
    if ($cat_id) {
        $product->set_category_ids(array($cat_id));
    }

    if (!$is_variable) {
        if (!empty($tiers)) {
            $product->set_regular_price((string) $tiers[0]['price']);
        }
        $product_id = $product->save();
        sparlatto_carta_save_bilingual_meta($product_id, $row);
        return ($existing_id ? 'Actualizado' : 'Creado') . " (simple): {$title}" . (empty($tiers) ? ' [sin precio, revisar]' : '');
    }

    // Producto variable con atributo "Tamaño".
    $taxonomy = sparlatto_carta_ensure_size_attribute();
    $term_ids = array();
    foreach ($tiers as $tier) {
        $term_id = sparlatto_carta_get_or_create_size_term($taxonomy, $tier['label']);
        if ($term_id) {
            $term_ids[] = $term_id;
        }
    }

    $attribute = new WC_Product_Attribute();
    $attribute_id = wc_attribute_taxonomy_id_by_name(SPARLATTO_CARTA_ATTRIBUTE_SLUG);
    $attribute->set_id($attribute_id);
    $attribute->set_name($taxonomy);
    $attribute->set_options($term_ids);
    $attribute->set_position(0);
    $attribute->set_visible(true);
    $attribute->set_variation(true);
    $product->set_attributes(array($attribute));
    $product_id = $product->save();

    // wp_set_object_terms necesita el post ya guardado si el producto es nuevo.
    wp_set_object_terms($product_id, $term_ids, $taxonomy);

    // Elimina variaciones previas para volver a crearlas limpias con los precios actuales.
    foreach ($product->get_children() as $child_id) {
        wp_delete_post($child_id, true);
    }

    foreach ($tiers as $tier) {
        $term = get_term_by('name', $tier['label'], $taxonomy);
        if (!$term) {
            continue;
        }
        $variation = new WC_Product_Variation();
        $variation->set_parent_id($product_id);
        $variation->set_attributes(array($taxonomy => $term->slug));
        $variation->set_regular_price((string) $tier['price']);
        $variation->set_status('publish');
        $variation->save();
    }

    WC_Product_Variable::sync($product_id);
    sparlatto_carta_save_bilingual_meta($product_id, $row);

    return ($existing_id ? 'Actualizado' : 'Creado') . " (variable, " . count($tiers) . ' tamaños): ' . $title;
}

/**
 * Guarda nombre/descripción en español e inglés por separado como meta,
 * para que las plantillas puedan mostrarlos sin tener que parsear el título o la descripción HTML.
 */
function sparlatto_carta_save_bilingual_meta($product_id, $row) {
    update_post_meta($product_id, '_carta_nombre_es', trim($row['nombre_es']));
    update_post_meta($product_id, '_carta_nombre_en', trim($row['nombre_en']));
    update_post_meta($product_id, '_carta_desc_es', trim($row['descripcion_es']));
    update_post_meta($product_id, '_carta_desc_en', trim($row['descripcion_en']));
    update_post_meta($product_id, '_carta_nota', trim($row['nota']));
}

/**
 * Corre la importación completa. Devuelve un arreglo de líneas de log.
 */
function sparlatto_carta_run_import($csv_path = null) {
    $log = array();

    if (!class_exists('WooCommerce')) {
        $log[] = 'ERROR: WooCommerce no está activo. Actívalo antes de importar.';
        return $log;
    }

    $csv_path = $csv_path ?: sparlatto_carta_get_csv_path();
    if (!file_exists($csv_path)) {
        $log[] = "ERROR: no se encontró el archivo CSV en {$csv_path}";
        return $log;
    }

    $rows = sparlatto_carta_read_csv($csv_path);
    if (empty($rows)) {
        $log[] = 'El CSV no tiene filas para importar.';
        return $log;
    }

    foreach ($rows as $row) {
        try {
            $result = sparlatto_carta_upsert_product($row);
            if ($result) {
                $log[] = $result;
            }
        } catch (Exception $e) {
            $log[] = 'ERROR con "' . $row['nombre_es'] . '": ' . $e->getMessage();
        }
    }

    $log[] = 'Importación finalizada. ' . count($rows) . ' filas procesadas desde ' . basename($csv_path) . '.';

    return $log;
}

/* ------------------------------------------------------------------ */
/* Panel de administración                                            */
/* ------------------------------------------------------------------ */

add_action('admin_menu', function () {
    add_management_page(
        'Importar Carta Sparlatto',
        'Importar Carta Sparlatto',
        'manage_woocommerce',
        'sparlatto-carta-importer',
        'sparlatto_carta_render_admin_page'
    );
});

add_action('admin_post_sparlatto_import_carta', function () {
    if (!current_user_can('manage_woocommerce')) {
        wp_die('No tienes permisos para hacer esto.');
    }
    check_admin_referer('sparlatto_import_carta');

    if (!empty($_FILES['carta_csv']['tmp_name'])) {
        $upload_dir = wp_upload_dir();
        $target_dir = trailingslashit($upload_dir['basedir']) . 'sparlatto-carta/';
        if (!file_exists($target_dir)) {
            wp_mkdir_p($target_dir);
        }
        move_uploaded_file($_FILES['carta_csv']['tmp_name'], $target_dir . 'carta-productos.csv');
    }

    $log = sparlatto_carta_run_import();
    set_transient('sparlatto_carta_import_log', $log, 60);

    wp_safe_redirect(add_query_arg('page', 'sparlatto-carta-importer', admin_url('tools.php')));
    exit;
});

function sparlatto_carta_render_admin_page() {
    $log = get_transient('sparlatto_carta_import_log');
    delete_transient('sparlatto_carta_import_log');
    $csv_path = sparlatto_carta_get_csv_path();
    ?>
    <div class="wrap">
        <h1>Importar Carta Sparlatto</h1>
        <p>Esto crea o actualiza los productos de WooCommerce a partir de un archivo CSV. Los productos existentes se
           encuentran por nombre (SKU), así que puedes correr la importación las veces que quieras a medida que
           agregues o corrijas platos y precios, sin duplicar nada.</p>
        <p><strong>Archivo activo:</strong> <?php echo esc_html($csv_path); ?></p>

        <?php if (!class_exists('WooCommerce')) : ?>
            <div class="notice notice-error"><p>WooCommerce no está activo. Actívalo para poder importar productos.</p></div>
        <?php endif; ?>

        <h2>1. Importar con el archivo actual</h2>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('sparlatto_import_carta'); ?>
            <input type="hidden" name="action" value="sparlatto_import_carta">
            <?php submit_button('Importar / Actualizar productos'); ?>
        </form>

        <h2>2. Subir una nueva versión del CSV y luego importar</h2>
        <p>Cuando termines de cargar todos los productos (o cambien precios), edita el CSV en Excel/Sheets
           (respetando las columnas) y súbelo aquí. Quedará guardado para las próximas importaciones.</p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" enctype="multipart/form-data">
            <?php wp_nonce_field('sparlatto_import_carta'); ?>
            <input type="hidden" name="action" value="sparlatto_import_carta">
            <input type="file" name="carta_csv" accept=".csv">
            <?php submit_button('Subir e importar'); ?>
        </form>

        <?php if (!empty($log)) : ?>
            <h2>Resultado de la última importación</h2>
            <div style="background:#fff;border:1px solid #ccd0d4;padding:12px;max-height:420px;overflow:auto;font-family:monospace;">
                <?php foreach ($log as $line) : ?>
                    <div><?php echo esc_html($line); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

/* ------------------------------------------------------------------ */
/* WP-CLI: wp sparlatto import-carta [--file=<ruta>]                   */
/* ------------------------------------------------------------------ */

if (defined('WP_CLI') && WP_CLI) {
    WP_CLI::add_command('sparlatto import-carta', function ($args, $assoc_args) {
        $file = isset($assoc_args['file']) ? $assoc_args['file'] : null;
        $log = sparlatto_carta_run_import($file);
        foreach ($log as $line) {
            WP_CLI::log($line);
        }
        WP_CLI::success('Importación de carta completada.');
    });
}
