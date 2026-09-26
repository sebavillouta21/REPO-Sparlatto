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
<div class="flex items-center gap-2 overflow-x-auto no-scrollbar pt-1 scroll-smooth" id="catPillsTrack">
<button class="cat-pill active-cat shrink-0 px-4 py-2 rounded-full text-xs font-semibold transition-all flex items-center gap-2 bg-brand-primary text-white shadow-sm" data-cat="all">
<span>Toda la Carta</span>
<span class="cat-badge px-1.5 py-0.5 rounded-full bg-white/20 text-[10px] font-bold"><?php echo (int) $carta_total_productos; ?></span>
</button>
<?php foreach ($carta_bloques as $bloque) : ?>
<button class="cat-pill shrink-0 px-4 py-2 rounded-full text-xs font-medium transition-all flex items-center gap-2 bg-white text-brand-muted hover:text-brand-charcoal border border-brand-border hover:border-brand-primary/30" data-cat="<?php echo esc_attr($bloque['slug']); ?>">
<span class="material-symbols-outlined text-[16px] text-brand-primary"><?php echo esc_html($bloque['icon']); ?></span>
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
<div class="flex items-center gap-2 shrink-0">
<span class="font-sans text-base font-bold text-brand-primary whitespace-nowrap"><?php echo wp_kses_post($product->get_price_html()); ?></span>
<button aria-label="Agregar al pedido" class="cart-add-btn shrink-0 w-7 h-7 rounded-full bg-brand-primary hover:bg-brand-primaryHover text-white flex items-center justify-center transition-all" data-id="<?php echo (int) $product->get_id(); ?>" data-name="<?php echo esc_attr($nombre_es); ?>" data-price="<?php echo esc_attr($product->get_price()); ?>" type="button">
<span class="material-symbols-outlined text-base">add</span>
</button>
</div>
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
<div class="flex items-center gap-2">
<span><?php echo wp_kses_post($variation->get_price_html()); ?></span>
<button aria-label="Agregar al pedido" class="cart-add-btn shrink-0 w-6 h-6 rounded-full bg-brand-primary hover:bg-brand-primaryHover text-white flex items-center justify-center transition-all" data-id="<?php echo (int) $variation_data['variation_id']; ?>" data-name="<?php echo esc_attr($nombre_es . ' (' . $size_label . ')'); ?>" data-price="<?php echo esc_attr($variation->get_price()); ?>" type="button">
<span class="material-symbols-outlined text-sm">add</span>
</button>
</div>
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

<!-- CARRITO DE PEDIDO -->
<div class="fixed inset-0 z-[100] hidden" id="cartOverlay">
<div class="absolute inset-0 bg-brand-charcoal/50" id="cartBackdrop"></div>
<div class="absolute top-0 right-0 h-full w-full sm:max-w-md bg-white shadow-2xl flex flex-col translate-x-full transition-transform duration-300 ease-out" id="cartPanel">
<div class="flex items-center justify-between px-6 py-5 border-b border-brand-border shrink-0">
<h3 class="font-serif text-xl font-bold text-brand-charcoal flex items-center gap-2">
<span class="material-symbols-outlined text-brand-primary">shopping_cart</span>
Tu Pedido
</h3>
<button aria-label="Cerrar carrito" class="w-9 h-9 rounded-full flex items-center justify-center text-brand-charcoal hover:bg-brand-borderLight transition-all" id="cartCloseBtn" type="button">
<span class="material-symbols-outlined">close</span>
</button>
</div>
<div class="flex-1 overflow-y-auto px-6 py-4" id="cartItemsContainer">
<div class="py-16 text-center flex flex-col items-center gap-3" id="cartEmptyState">
<span class="material-symbols-outlined text-4xl text-brand-border">shopping_cart</span>
<p class="text-sm text-brand-muted">Tu carrito está vacío.<br>Agrega platos desde la carta con el botón +.</p>
</div>
<div class="flex flex-col" id="cartItemsList"></div>
</div>
<div class="border-t border-brand-border px-6 py-5 flex flex-col gap-4 shrink-0" id="cartFooter">
<div>
<p class="text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">¿Cómo quieres tu pedido?</p>
<div class="grid grid-cols-2 gap-2">
<button class="cart-modo-btn px-3 py-2.5 rounded-xl text-xs font-semibold border transition-all bg-white text-brand-muted border-brand-border" data-modo="local" type="button">Para servir en el local</button>
<button class="cart-modo-btn px-3 py-2.5 rounded-xl text-xs font-semibold border transition-all bg-white text-brand-muted border-brand-border" data-modo="retiro" type="button">Retiro en el local</button>
</div>
</div>
<div class="hidden" id="cartMesaWrapper">
<label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2" for="cartMesaInput">Número de Mesa</label>
<input class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cream/50 border border-brand-border text-sm text-brand-charcoal placeholder:text-brand-subtle focus:bg-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" id="cartMesaInput" placeholder="Ej. 5" type="text">
</div>
<div>
<label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2" for="cartPreferenciaInput">¿Alguna preferencia en tu comida?</label>
<textarea class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cream/50 border border-brand-border text-sm text-brand-charcoal placeholder:text-brand-subtle focus:bg-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" id="cartPreferenciaInput" placeholder="Ej. pizza sin aceitunas, filete 3/4..." rows="2"></textarea>
</div>
<div class="flex items-center justify-between text-base font-bold text-brand-charcoal pt-1 border-t border-brand-borderLight">
<span>Total</span>
<span id="cartTotalLabel">$0</span>
</div>
<div class="flex items-center gap-3">
<button class="flex-1 py-2.5 rounded-full border border-brand-border text-brand-charcoal text-xs font-semibold hover:bg-brand-borderLight transition-all" id="cartClearBtn" type="button">Vaciar Carrito</button>
<button class="flex-[2] py-2.5 rounded-full bg-brand-primary hover:bg-brand-primaryHover text-white text-xs font-semibold flex items-center justify-center gap-2 transition-all disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-brand-primary" disabled="" id="cartCheckoutBtn" type="button">
<span class="material-symbols-outlined text-base">chat</span>
Finalizar Pedido
</button>
</div>
</div>
</div>
</div>
<!-- BOTÓN FLOTANTE DEL CARRITO -->
<button aria-label="Ver carrito" class="fixed bottom-6 right-6 z-[90] w-14 h-14 rounded-full bg-brand-primary hover:bg-brand-primaryHover text-white shadow-lg flex items-center justify-center transition-all" id="cartOpenBtn" type="button">
<span class="material-symbols-outlined text-2xl">shopping_cart</span>
<span class="hidden absolute -top-1 -right-1 min-w-[22px] h-[22px] px-1 rounded-full bg-white text-brand-primary text-[11px] font-bold flex items-center justify-center border-2 border-brand-primary" id="cartBadge">0</span>
</button>

<div class="hidden fixed bottom-24 right-6 z-[110] translate-y-4 opacity-0 transition-all duration-300 bg-brand-charcoal text-white text-sm font-medium pl-4 pr-5 py-3 rounded-2xl shadow-lg flex items-center gap-2" id="cartToast">
<span class="material-symbols-outlined text-lg text-emerald-400">check_circle</span>
<span id="cartToastText"></span>
</div>

<script>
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
                b.classList.add('bg-white', 'text-brand-muted');
                var badge = b.querySelector('.cat-badge');
                if (badge) {
                    badge.classList.remove('bg-white/20', 'text-white');
                    badge.classList.add('bg-brand-borderLight', 'text-brand-muted');
                }
            });
            btn.classList.add('bg-brand-primary', 'text-white', 'active-cat');
            btn.classList.remove('bg-white', 'text-brand-muted');
            var activeBadge = btn.querySelector('.cat-badge');
            if (activeBadge) {
                activeBadge.classList.add('bg-white/20', 'text-white');
                activeBadge.classList.remove('bg-brand-borderLight', 'text-brand-muted');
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

(function () {
    var CART_KEY = 'sparlatto_carta_cart_v1';
    var MODO_KEY = 'sparlatto_carta_modo_v1';
    var WHATSAPP_LOCAL = '56957905804';

    var cartOpenBtn = document.getElementById('cartOpenBtn');
    var cartCloseBtn = document.getElementById('cartCloseBtn');
    var cartOverlay = document.getElementById('cartOverlay');
    var cartBackdrop = document.getElementById('cartBackdrop');
    var cartPanel = document.getElementById('cartPanel');
    var cartBadge = document.getElementById('cartBadge');
    var cartItemsList = document.getElementById('cartItemsList');
    var cartEmptyState = document.getElementById('cartEmptyState');
    var cartTotalLabel = document.getElementById('cartTotalLabel');
    var cartClearBtn = document.getElementById('cartClearBtn');
    var cartCheckoutBtn = document.getElementById('cartCheckoutBtn');
    var cartToast = document.getElementById('cartToast');
    var cartMesaWrapper = document.getElementById('cartMesaWrapper');
    var cartMesaInput = document.getElementById('cartMesaInput');
    var cartPreferenciaInput = document.getElementById('cartPreferenciaInput');
    var modoBtns = Array.prototype.slice.call(document.querySelectorAll('.cart-modo-btn'));
    if (!cartOpenBtn || !cartOverlay) return;

    function leerCarrito() {
        try {
            var raw = localStorage.getItem(CART_KEY);
            return raw ? JSON.parse(raw) : [];
        } catch (e) {
            return [];
        }
    }

    function guardarCarrito(items) {
        try {
            localStorage.setItem(CART_KEY, JSON.stringify(items));
        } catch (e) {}
    }

    function leerModo() {
        try {
            return localStorage.getItem(MODO_KEY) || '';
        } catch (e) {
            return '';
        }
    }

    function guardarModo(modo) {
        try {
            localStorage.setItem(MODO_KEY, modo);
        } catch (e) {}
    }

    function formatearPrecio(valor) {
        return '$' + Math.round(valor).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function calcularTotal(items) {
        return items.reduce(function (acc, item) { return acc + (item.precio * item.cantidad); }, 0);
    }

    var cartToastText = document.getElementById('cartToastText');
    var toastTimeout = null;
    function mostrarToast(texto) {
        if (!cartToast) return;
        if (cartToastText) cartToastText.textContent = texto; else cartToast.textContent = texto;
        cartToast.classList.remove('hidden');
        requestAnimationFrame(function () {
            cartToast.classList.remove('translate-y-4', 'opacity-0');
        });
        clearTimeout(toastTimeout);
        toastTimeout = setTimeout(function () {
            cartToast.classList.add('translate-y-4', 'opacity-0');
            setTimeout(function () { cartToast.classList.add('hidden'); }, 300);
        }, 1600);
    }

    function renderCarrito() {
        var items = leerCarrito();
        var totalCantidad = items.reduce(function (acc, item) { return acc + item.cantidad; }, 0);

        if (cartBadge) {
            cartBadge.textContent = totalCantidad;
            cartBadge.classList.toggle('hidden', totalCantidad === 0);
        }

        if (cartEmptyState) cartEmptyState.classList.toggle('hidden', items.length > 0);

        if (cartItemsList) {
            cartItemsList.innerHTML = '';
            items.forEach(function (item) {
                var row = document.createElement('div');
                row.className = 'flex items-start justify-between gap-3 py-3.5 border-b border-brand-borderLight';
                row.dataset.id = item.id;
                row.innerHTML =
                    '<div class="flex-1 min-w-0">' +
                        '<p class="text-sm font-semibold text-brand-charcoal leading-snug">' + item.nombre + '</p>' +
                        '<p class="text-xs text-brand-muted mt-0.5">' + formatearPrecio(item.precio) + ' c/u</p>' +
                        '<div class="flex items-center gap-3 mt-2">' +
                            '<button class="cart-qty-btn w-6 h-6 rounded-full border border-brand-border flex items-center justify-center text-brand-charcoal hover:bg-brand-borderLight transition-all" data-dir="-1" type="button">−</button>' +
                            '<span class="text-sm font-bold text-brand-charcoal w-4 text-center">' + item.cantidad + '</span>' +
                            '<button class="cart-qty-btn w-6 h-6 rounded-full border border-brand-border flex items-center justify-center text-brand-charcoal hover:bg-brand-borderLight transition-all" data-dir="1" type="button">+</button>' +
                        '</div>' +
                    '</div>' +
                    '<div class="flex flex-col items-end justify-between gap-2">' +
                        '<span class="text-sm font-bold text-brand-primary whitespace-nowrap">' + formatearPrecio(item.precio * item.cantidad) + '</span>' +
                        '<button class="cart-remove-btn text-brand-subtle hover:text-red-600 transition-colors" aria-label="Eliminar" type="button"><span class="material-symbols-outlined text-lg">delete</span></button>' +
                    '</div>';
                cartItemsList.appendChild(row);
            });
        }

        if (cartTotalLabel) cartTotalLabel.textContent = formatearPrecio(calcularTotal(items));

        var modo = leerModo();
        modoBtns.forEach(function (btn) {
            var activo = btn.dataset.modo === modo;
            btn.classList.toggle('bg-brand-primary', activo);
            btn.classList.toggle('text-white', activo);
            btn.classList.toggle('border-brand-primary', activo);
            btn.classList.toggle('bg-white', !activo);
            btn.classList.toggle('text-brand-muted', !activo);
            btn.classList.toggle('border-brand-border', !activo);
        });

        if (cartMesaWrapper) cartMesaWrapper.classList.toggle('hidden', modo !== 'local');

        var mesaOk = modo !== 'local' || (cartMesaInput && cartMesaInput.value.trim() !== '');
        if (cartCheckoutBtn) cartCheckoutBtn.disabled = items.length === 0 || !modo || !mesaOk;
    }

    function agregarAlCarrito(id, nombre, precio) {
        var items = leerCarrito();
        var existente = items.filter(function (item) { return item.id === id; })[0];
        if (existente) {
            existente.cantidad += 1;
        } else {
            items.push({ id: id, nombre: nombre, precio: precio, cantidad: 1 });
        }
        guardarCarrito(items);
        renderCarrito();
        mostrarToast('Agregado a tu pedido');
    }

    function cambiarCantidad(id, delta) {
        var items = leerCarrito();
        var item = items.filter(function (i) { return i.id === id; })[0];
        if (!item) return;
        item.cantidad += delta;
        if (item.cantidad <= 0) {
            items = items.filter(function (i) { return i.id !== id; });
        }
        guardarCarrito(items);
        renderCarrito();
    }

    function eliminarDelCarrito(id) {
        var items = leerCarrito().filter(function (i) { return i.id !== id; });
        guardarCarrito(items);
        renderCarrito();
    }

    function vaciarCarrito() {
        guardarCarrito([]);
        guardarModo('');
        if (cartMesaInput) cartMesaInput.value = '';
        if (cartPreferenciaInput) cartPreferenciaInput.value = '';
        renderCarrito();
    }

    function abrirCarrito() {
        cartOverlay.classList.remove('hidden');
        requestAnimationFrame(function () {
            cartPanel.classList.remove('translate-x-full');
        });
    }

    function cerrarCarrito() {
        cartPanel.classList.add('translate-x-full');
        setTimeout(function () {
            cartOverlay.classList.add('hidden');
        }, 300);
    }

    cartOpenBtn.addEventListener('click', abrirCarrito);
    if (cartCloseBtn) cartCloseBtn.addEventListener('click', cerrarCarrito);
    if (cartBackdrop) cartBackdrop.addEventListener('click', cerrarCarrito);

    Array.prototype.slice.call(document.querySelectorAll('.cart-add-btn')).forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.dataset.id;
            var nombre = btn.dataset.name;
            var precio = parseFloat(btn.dataset.price) || 0;
            agregarAlCarrito(id, nombre, precio);
        });
    });

    if (cartItemsList) {
        cartItemsList.addEventListener('click', function (e) {
            var row = e.target.closest('[data-id]');
            if (!row) return;
            var id = row.dataset.id;
            var qtyBtn = e.target.closest('.cart-qty-btn');
            var removeBtn = e.target.closest('.cart-remove-btn');
            if (qtyBtn) {
                cambiarCantidad(id, parseInt(qtyBtn.dataset.dir, 10));
            } else if (removeBtn) {
                eliminarDelCarrito(id);
            }
        });
    }

    modoBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            guardarModo(btn.dataset.modo);
            renderCarrito();
        });
    });

    if (cartMesaInput) {
        cartMesaInput.addEventListener('input', renderCarrito);
    }

    if (cartClearBtn) {
        cartClearBtn.addEventListener('click', function () {
            vaciarCarrito();
        });
    }

    if (cartCheckoutBtn) {
        cartCheckoutBtn.addEventListener('click', function () {
            var items = leerCarrito();
            var modo = leerModo();
            var mesa = cartMesaInput ? cartMesaInput.value.trim() : '';
            var preferencia = cartPreferenciaInput ? cartPreferenciaInput.value.trim() : '';
            if (!items.length || !modo || (modo === 'local' && !mesa)) return;
            var lineas = items.map(function (item) {
                return '*' + item.nombre + ', ' + item.cantidad + ' - ' + formatearPrecio(item.precio * item.cantidad);
            }).join('\n');
            var modoTexto = modo === 'local' ? 'Para servir en el local' : 'Retiro en el local';
            var mensaje = 'Hola, me gustaría hacer el siguiente pedido:\n\n' + lineas + '\n\nTotal: ' + formatearPrecio(calcularTotal(items)) + '\n' + modoTexto;
            if (modo === 'local' && mesa) {
                mensaje += '\nMesa: ' + mesa;
            }
            if (preferencia) {
                mensaje += '\nPreferencias en plato: ' + preferencia;
            }
            var url = 'https://wa.me/' + WHATSAPP_LOCAL + '?text=' + encodeURIComponent(mensaje);
            window.open(url, '_blank');
        });
    }

    renderCarrito();
})();
</script>

<?php get_footer(); ?>
