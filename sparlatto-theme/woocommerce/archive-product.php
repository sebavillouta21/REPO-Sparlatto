<?php
/**
 * Página "Carta": lista los productos reales de WooCommerce agrupados por categoría.
 * Los productos se cargan/actualizan desde Herramientas > Importar Carta Sparlatto.
 */
get_header();

$carta_categorias = array(
    'Pizzas'              => 'local_pizza',
    'Sandwiches'          => 'lunch_dining',
    'Hamburguesas'        => 'fastfood',
    'Mejores Platos'      => 'outdoor_grill',
    'Agregados'           => 'add_circle',
    'Entradas y Tablas'   => 'tapas',
    'Entrada de ensaladas' => 'eco',
    'Postres'             => 'icecream',
    'Pastelería'          => 'cake',
    'Tragos y Licores'    => 'local_bar',
    'Bebidas'             => 'local_cafe',
);

$carta_bloques = array();
$carta_total_productos = 0;

foreach ($carta_categorias as $cat_name => $icon) {
    $term = get_term_by('name', $cat_name, 'product_cat');
    if (!$term) {
        continue;
    }
    $products = wc_get_products(array(
        'category' => array($term->slug),
        'status'   => 'publish',
        'limit'    => -1,
        'orderby'  => 'title',
        'order'    => 'ASC',
    ));
    if (empty($products)) {
        continue;
    }
    $carta_bloques[] = array(
        'slug'     => $term->slug,
        'name'     => $cat_name,
        'icon'     => $icon,
        'products' => $products,
    );
    $carta_total_productos += count($products);
}
?>
<main class="flex-grow bg-brand-cream">

<!-- HERO -->
<section class="relative overflow-hidden pt-12 pb-10 border-b border-brand-border/70 bg-gradient-to-b from-brand-cream via-white to-brand-cream">
<div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
<div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.2em] text-brand-olive mb-4">
<span>Sparlatto Angol</span>
<span class="text-brand-border">•</span>
<span class="text-brand-primary tracking-widest">Pizzería &amp; Restaurant</span>
</div>
<h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-normal text-brand-charcoal tracking-tight leading-[1.1]">
Nuestra Carta <span class="italic text-brand-primary">Gastronómica</span>
</h1>
<p class="font-sans text-base sm:text-lg text-brand-muted max-w-2xl leading-relaxed pt-3">
Pizzas de horno, sándwiches, hamburguesas, tablas para compartir y mucho más. Precios en CLP.
</p>
</div>
</section>

<!-- BARRA DE BÚSQUEDA Y CATEGORÍAS -->
<section class="sticky top-20 z-40 bg-brand-cream/95 backdrop-blur-md border-b border-brand-border/70 shadow-sm py-3.5">
<div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 flex flex-col gap-3">
<div class="relative max-w-md">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-brand-subtle pointer-events-none text-xl">search</span>
<input class="w-full pl-10 pr-10 py-2 text-sm bg-white border border-brand-border rounded-full font-sans text-brand-charcoal placeholder:text-brand-subtle/80 focus:outline-none focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary transition-all" id="searchInput" placeholder="Buscar por plato o ingrediente..." type="text">
<button class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-brand-subtle hover:text-brand-primary transition-colors" id="clearSearchBtn">
<span class="material-symbols-outlined text-base">close</span>
</button>
</div>
<div class="relative flex items-center gap-1">
<button aria-label="Ver categorías anteriores" class="cat-scroll-btn flex shrink-0 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white border border-brand-border shadow-sm items-center justify-center text-brand-charcoal hover:bg-brand-borderLight transition-all disabled:opacity-0 disabled:pointer-events-none" data-dir="-1" id="catScrollLeft">
<span class="material-symbols-outlined text-lg">chevron_left</span>
</button>
<div class="relative flex-1 min-w-0 overflow-hidden">
<div class="pointer-events-none absolute left-0 top-0 bottom-0 w-6 bg-gradient-to-r from-brand-cream to-transparent z-10" id="catFadeLeft"></div>
<div class="flex items-center gap-2 overflow-x-auto no-scrollbar pt-1 scroll-smooth cursor-grab select-none" id="catPillsTrack">
<button class="cat-pill active-cat shrink-0 px-4 py-2 rounded-full text-xs font-semibold transition-all flex items-center gap-2 bg-brand-primary text-white shadow-sm" data-cat="all">
<span>Toda la Carta</span>
<span class="cat-badge px-1.5 py-0.5 rounded-full bg-white/20 text-[10px] font-bold"><?php echo (int) $carta_total_productos; ?></span>
</button>
<?php foreach ($carta_bloques as $bloque) : ?>
<button class="cat-pill shrink-0 px-4 py-2 rounded-full text-xs font-medium transition-all flex items-center gap-2 bg-white text-brand-muted hover:text-brand-charcoal border border-brand-border hover:border-brand-primary/30" data-cat="<?php echo esc_attr($bloque['slug']); ?>">
<span class="cat-icon material-symbols-outlined text-[16px] text-brand-primary"><?php echo esc_html($bloque['icon']); ?></span>
<span><?php echo esc_html($bloque['name']); ?></span>
<span class="cat-badge px-1.5 py-0.5 rounded-full bg-brand-borderLight text-brand-muted text-[10px] font-bold"><?php echo count($bloque['products']); ?></span>
</button>
<?php endforeach; ?>
</div>
<div class="pointer-events-none absolute right-0 top-0 bottom-0 w-6 bg-gradient-to-l from-brand-cream to-transparent z-10" id="catFadeRight"></div>
</div>
<button aria-label="Ver más categorías" class="cat-scroll-btn flex shrink-0 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white border border-brand-border shadow-sm items-center justify-center text-brand-charcoal hover:bg-brand-borderLight transition-all disabled:opacity-0 disabled:pointer-events-none" data-dir="1" id="catScrollRight">
<span class="material-symbols-outlined text-lg">chevron_right</span>
</button>
</div>
</div>
</section>

<div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 pt-6 flex items-center justify-between text-xs text-brand-muted">
<p id="counterStatus">Mostrando <strong class="text-brand-charcoal font-bold" id="visibleCount"><?php echo (int) $carta_total_productos; ?></strong> de <?php echo (int) $carta_total_productos; ?> preparaciones</p>
</div>

<!-- GRILLA POR CATEGORÍA -->
<section class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 py-6">
<div id="dishGrid" class="flex flex-col gap-14">
<?php foreach ($carta_bloques as $bloque) : ?>
<div class="category-block" data-cat-block="<?php echo esc_attr($bloque['slug']); ?>">
<h2 class="font-serif text-2xl sm:text-3xl font-bold text-brand-charcoal mb-6 flex items-center gap-3">
<span class="material-symbols-outlined text-brand-primary text-3xl"><?php echo esc_html($bloque['icon']); ?></span>
<?php echo esc_html($bloque['name']); ?>
</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<?php foreach ($bloque['products'] as $product) :
    $nombre_es = get_post_meta($product->get_id(), '_carta_nombre_es', true) ?: $product->get_name();
    $nombre_en = get_post_meta($product->get_id(), '_carta_nombre_en', true);
    $desc_es   = get_post_meta($product->get_id(), '_carta_desc_es', true);
    $desc_en   = get_post_meta($product->get_id(), '_carta_desc_en', true);
    $nota      = get_post_meta($product->get_id(), '_carta_nota', true);
    $is_variable = $product->is_type('variable');
    $search_text = strtolower($nombre_es . ' ' . $nombre_en . ' ' . $desc_es . ' ' . $desc_en);
    ?>
<article class="dish-card bg-white border border-brand-border rounded-2xl p-5 flex flex-col justify-between shadow-sm hover:shadow-md hover:border-brand-primary/30 transition-all duration-300" data-cat="<?php echo esc_attr($bloque['slug']); ?>" data-search="<?php echo esc_attr($search_text); ?>">
<div>
<div class="flex items-baseline justify-between gap-3 mb-1">
<h3 class="font-serif text-lg font-bold text-brand-charcoal leading-snug"><?php echo esc_html($nombre_es); ?></h3>
<?php if (!$is_variable) : ?>
<?php if ($product->get_price() !== '') : ?>
<span class="font-sans text-base font-bold text-brand-primary whitespace-nowrap"><?php echo wp_kses_post($product->get_price_html()); ?></span>
<?php endif; ?>
<?php endif; ?>
</div>
<?php if ($nombre_en) : ?>
<p class="text-xs italic text-brand-subtle mb-2"><?php echo esc_html($nombre_en); ?></p>
<?php endif; ?>
<?php if ($desc_es) : ?>
<p class="text-xs text-brand-muted leading-relaxed mb-1"><?php echo esc_html($desc_es); ?></p>
<?php endif; ?>
<?php if ($desc_en) : ?>
<p class="text-[11px] italic text-brand-subtle leading-relaxed mb-3"><?php echo esc_html($desc_en); ?></p>
<?php endif; ?>
</div>
<?php if ($is_variable) : ?>
<div class="flex flex-col gap-1.5 mt-2">
<?php foreach ($product->get_available_variations() as $variation_data) :
    $variation = wc_get_product($variation_data['variation_id']);
    $size_label = '';
    foreach ($variation_data['attributes'] as $attr_value) {
        $term = get_term_by('slug', $attr_value, 'pa_tamano');
        $size_label = $term ? $term->name : $attr_value;
    }
    ?>
<div class="w-full flex items-center justify-between px-3 py-2 rounded-lg bg-brand-borderLight text-brand-charcoal text-xs font-semibold">
<span><?php echo esc_html($size_label); ?></span>
<span><?php echo wp_kses_post($variation->get_price_html()); ?></span>
</div>
<?php endforeach; ?>
</div>
<?php else :
    $price_num = (int) $product->get_price();
    if ($price_num <= 0) : ?>
<p class="text-[11px] text-brand-subtle italic text-center py-2"><?php echo esc_html($nota ?: 'Consultar valor con el mesero'); ?></p>
<?php endif; endif; ?>
</article>
<?php endforeach; ?>
</div>
</div>
<?php endforeach; ?>
</div>

<!-- Empty State -->
<div class="hidden max-w-md mx-auto py-16 text-center flex flex-col items-center gap-3" id="noResultsState">
<div class="w-16 h-16 rounded-full bg-brand-borderLight flex items-center justify-center text-brand-primary mb-2">
<span class="material-symbols-outlined text-3xl">restaurant</span>
</div>
<h4 class="font-serif text-2xl font-bold text-brand-charcoal">No encontramos platos para tu búsqueda</h4>
<p class="text-sm text-brand-muted">Prueba con otra categoría o limpia la búsqueda para ver la carta completa.</p>
<button class="mt-2 px-6 py-2.5 bg-brand-primary text-white rounded-full text-xs font-semibold tracking-wider uppercase hover:bg-brand-primaryHover transition-all" onclick="resetAllFilters()">Ver Toda la Carta</button>
</div>
</section>
</main>

<script>
/**
 * Permite arrastrar un carrusel horizontal con el mouse (clic sostenido),
 * igual que un swipe táctil.
 */
function sparlattoHabilitarArrastre(el) {
    var activo = false;
    var movido = false;
    var startX = 0;
    var startScroll = 0;

    el.addEventListener('mousedown', function (e) {
        e.preventDefault();
        activo = true;
        movido = false;
        startX = e.pageX;
        startScroll = el.scrollLeft;
        el.classList.add('cursor-grabbing');
    });

    window.addEventListener('mouseup', function () {
        if (!activo) return;
        activo = false;
        el.classList.remove('cursor-grabbing');
    });

    window.addEventListener('mousemove', function (e) {
        if (!activo) return;
        var delta = e.pageX - startX;
        if (Math.abs(delta) > 5) movido = true;
        el.scrollLeft = startScroll - delta;
    });

    el.addEventListener('click', function (e) {
        if (movido) {
            e.preventDefault();
            e.stopPropagation();
        }
    }, true);
}

(function () {
    var activeCategory = 'all';
    var searchQuery = '';

    var cards = Array.prototype.slice.call(document.querySelectorAll('.dish-card'));
    var blocks = Array.prototype.slice.call(document.querySelectorAll('.category-block'));
    var searchInput = document.getElementById('searchInput');
    var clearSearchBtn = document.getElementById('clearSearchBtn');
    var visibleCountEl = document.getElementById('visibleCount');
    var noResultsState = document.getElementById('noResultsState');
    var catPills = Array.prototype.slice.call(document.querySelectorAll('.cat-pill'));

    function applyFilters() {
        var visibleCount = 0;
        blocks.forEach(function (block) {
            var blockHasVisible = false;
            var blockCards = block.querySelectorAll('.dish-card');
            blockCards.forEach(function (card) {
                var catMatch = activeCategory === 'all' || card.dataset.cat === activeCategory;
                var searchMatch = !searchQuery || (card.dataset.search || '').indexOf(searchQuery) !== -1;
                if (catMatch && searchMatch) {
                    card.classList.remove('hidden');
                    visibleCount++;
                    blockHasVisible = true;
                } else {
                    card.classList.add('hidden');
                }
            });
            block.classList.toggle('hidden', !blockHasVisible);
        });

        visibleCountEl.textContent = visibleCount;
        noResultsState.classList.toggle('hidden', visibleCount !== 0);
    }

    catPills.forEach(function (btn) {
        btn.addEventListener('click', function () {
            catPills.forEach(function (b) {
                b.classList.remove('bg-brand-primary', 'text-white', 'active-cat');
                b.classList.add('bg-white', 'text-brand-muted', 'hover:text-brand-charcoal', 'hover:border-brand-primary/30');
                var badge = b.querySelector('.cat-badge');
                if (badge) {
                    badge.classList.remove('bg-white/20', 'text-white');
                    badge.classList.add('bg-brand-borderLight', 'text-brand-muted');
                }
                var icon = b.querySelector('.cat-icon');
                if (icon) {
                    icon.classList.remove('text-white');
                    icon.classList.add('text-brand-primary');
                }
            });
            btn.classList.add('bg-brand-primary', 'text-white', 'active-cat');
            btn.classList.remove('bg-white', 'text-brand-muted', 'hover:text-brand-charcoal', 'hover:border-brand-primary/30');
            var activeBadge = btn.querySelector('.cat-badge');
            if (activeBadge) {
                activeBadge.classList.add('bg-white/20', 'text-white');
                activeBadge.classList.remove('bg-brand-borderLight', 'text-brand-muted');
            }
            var activeIcon = btn.querySelector('.cat-icon');
            if (activeIcon) {
                activeIcon.classList.remove('text-brand-primary');
                activeIcon.classList.add('text-white');
            }
            activeCategory = btn.dataset.cat;
            applyFilters();
            btn.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        });
    });

    var catTrack = document.getElementById('catPillsTrack');
    var catScrollLeft = document.getElementById('catScrollLeft');
    var catScrollRight = document.getElementById('catScrollRight');
    var catFadeLeft = document.getElementById('catFadeLeft');
    var catFadeRight = document.getElementById('catFadeRight');

    if (catTrack) sparlattoHabilitarArrastre(catTrack);

    function updateCatScrollUI() {
        if (!catTrack) return;
        var maxScroll = catTrack.scrollWidth - catTrack.clientWidth;
        var atStart = catTrack.scrollLeft <= 4;
        var atEnd = catTrack.scrollLeft >= maxScroll - 4;
        if (catScrollLeft) catScrollLeft.disabled = atStart;
        if (catScrollRight) catScrollRight.disabled = maxScroll <= 4 || atEnd;
        if (catFadeLeft) catFadeLeft.classList.toggle('hidden', atStart);
        if (catFadeRight) catFadeRight.classList.toggle('hidden', maxScroll <= 4 || atEnd);
    }

    [catScrollLeft, catScrollRight].forEach(function (btn) {
        if (!btn) return;
        btn.addEventListener('click', function () {
            var dir = parseInt(btn.dataset.dir, 10);
            catTrack.scrollBy({ left: dir * 220, behavior: 'smooth' });
        });
    });

    if (catTrack) {
        catTrack.addEventListener('scroll', updateCatScrollUI);
        window.addEventListener('resize', updateCatScrollUI);
        updateCatScrollUI();
    }

    searchInput.addEventListener('input', function (e) {
        searchQuery = e.target.value.trim().toLowerCase();
        clearSearchBtn.classList.toggle('hidden', searchQuery.length === 0);
        applyFilters();
    });

    clearSearchBtn.addEventListener('click', function () {
        searchInput.value = '';
        searchQuery = '';
        clearSearchBtn.classList.add('hidden');
        applyFilters();
    });

    window.resetAllFilters = function () {
        searchInput.value = '';
        searchQuery = '';
        clearSearchBtn.classList.add('hidden');
        var allBtn = document.querySelector('.cat-pill[data-cat="all"]');
        if (allBtn) allBtn.click();
    };

    // Si se llega desde un enlace con ?categoria=slug (por ejemplo, desde el Inicio),
    // activa automáticamente ese filtro de categoría.
    var categoriaUrl = new URLSearchParams(window.location.search).get('categoria');
    if (categoriaUrl) {
        var targetBtn = document.querySelector('.cat-pill[data-cat="' + categoriaUrl + '"]');
        if (targetBtn) {
            targetBtn.click();
            targetBtn.scrollIntoView({ behavior: 'auto', inline: 'center', block: 'nearest' });
        }
    }
})();
</script>

<?php get_footer(); ?>
