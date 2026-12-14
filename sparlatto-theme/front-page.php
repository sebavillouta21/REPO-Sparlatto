<?php
/* Template Name: Inicio */
get_header();
?>
<main id="inicio">
<!-- HERO SECTION: IMAGEN COMPLETA DE FONDO -->
<section class="relative overflow-hidden min-h-[560px] lg:min-h-[680px] flex items-center">
<div class="absolute inset-0">
<img alt="Pizza artesanal Sparlatto recién horneada" class="w-full h-full object-cover" style="object-position: 68% center;" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/pizzainicial.jpg'); ?>">
<div class="absolute inset-0 bg-gradient-to-r from-brand-charcoal via-brand-charcoal/80 to-brand-charcoal/10"></div>
<div class="absolute inset-0 bg-gradient-to-t from-brand-charcoal via-brand-charcoal/60 via-35% to-transparent"></div>
</div>
<div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 py-16 lg:py-24 w-full">
<div class="max-w-2xl flex flex-col items-start gap-6">
<h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-medium tracking-tight text-white leading-[1.12]">
              El punto de encuentro entre la <span class="italic font-normal text-brand-accent">alta cocina</span> y la calidez artesanal.
            </h1>
<p class="text-base sm:text-lg text-white/85 font-normal leading-relaxed max-w-xl">
              Ofrecemos una gran variedad de combinaciones de pizzas, nuestros mejores platos de la casa y la tradición italiana que nos identifica, siempre con ingredientes frescos y de primera calidad.
            </p>
<!-- Stats Bar -->
<div class="w-full pt-8 mt-2 border-t border-white/25 grid grid-cols-3 gap-6">
<div>
<p class="font-serif text-2xl sm:text-3xl font-semibold text-white">+30</p>
<p class="text-xs font-medium text-white/70 uppercase tracking-wider mt-0.5">Variedades</p>
</div>
<div class="border-l border-white/25 pl-6">
<p class="font-serif text-2xl sm:text-3xl font-semibold text-brand-accent">100%</p>
<p class="text-xs font-medium text-white/70 uppercase tracking-wider mt-0.5">Original</p>
</div>
<div class="border-l border-white/25 pl-6">
<p class="font-serif text-2xl sm:text-3xl font-semibold text-brand-accent">41</p>
<p class="text-xs font-medium text-white/70 uppercase tracking-wider mt-0.5">Años</p>
</div>
</div>
</div>
</div>
</section>
<!-- GALERÍA DE PLATOS REALES -->
<section class="py-20 bg-brand-cream" id="galeria-platos">
<div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
<div class="pb-8">
<span class="text-[11px] font-bold uppercase tracking-[0.25em] text-brand-primary block mb-1">Desde Nuestra Cocina</span>
<h2 class="font-serif text-3xl sm:text-4xl font-medium tracking-tight text-brand-charcoal">
              Algunos de Nuestros Platos
            </h2>
<p class="text-brand-muted text-sm sm:text-base mt-1">Un vistazo real a lo que preparamos cada día en Sparlatto.</p>
</div>
<?php
$galeria_platos = array(
    array('archivo' => '1.jpeg', 'nombre' => 'Filete Sparlatto', 'desc' => '250 gr. del mejor filete envuelto en tocino, montado sobre una cama de champiñones, espárragos y arvejas salteadas, más crujientes papas fritas.'),
    array('archivo' => '2.jpeg', 'nombre' => 'Aperol', 'desc' => ''),
    array('archivo' => '3.jpeg', 'nombre' => 'Empanadas de Queso', 'desc' => ''),
    array('archivo' => '4.jpeg', 'nombre' => 'Tabla de Crudo', 'desc' => 'Mini tostadas rellenas con crudo aliñado con limón, pimienta blanca, cebolla, cilantro.'),
    array('archivo' => '6.jpeg', 'nombre' => 'Pizza Camarón', 'desc' => 'Queso, camarón, tomates, aceitunas, orégano.'),
    array('archivo' => '7.jpeg', 'nombre' => 'Hamburguesa Sparlatto', 'desc' => 'Hamburguesa, cebolla pluma, queso, tocino a la plancha, palta, pepinillo, en pan tostado con mantequilla, más papas fritas.'),
    array('archivo' => '8.jpeg', 'nombre' => 'Variedad de Cervezas', 'desc' => ''),
    array('archivo' => '9.jpeg', 'nombre' => 'Pizza Surtida', 'desc' => 'Queso, cebolla, champiñones, morrón, tocino, aceitunas.'),
    array('archivo' => '10.jpeg', 'nombre' => 'Lasaña', 'desc' => ''),
);
?>
<div class="relative flex items-center gap-1">
<button aria-label="Ver platos anteriores" class="food-scroll-btn flex shrink-0 w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-white border border-brand-border shadow-sm items-center justify-center text-brand-charcoal hover:bg-brand-borderLight transition-all disabled:opacity-0 disabled:pointer-events-none" data-dir="-1" id="foodScrollLeft">
<span class="material-symbols-outlined text-lg">chevron_left</span>
</button>
<div class="relative flex-1 min-w-0 overflow-hidden">
<div class="pointer-events-none absolute left-0 top-0 bottom-0 w-10 bg-gradient-to-r from-brand-cream to-transparent z-10" id="foodFadeLeft"></div>
<div class="flex items-stretch gap-5 overflow-x-auto no-scrollbar scroll-smooth pb-2 cursor-grab select-none" id="foodGalleryTrack">
<?php foreach ($galeria_platos as $plato) : ?>
<div class="group relative shrink-0 w-56 sm:w-64 aspect-[4/5] rounded-2xl overflow-hidden">
<img alt="<?php echo esc_attr($plato['nombre']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/algunascomidas/' . $plato['archivo']); ?>">
<div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 via-45% to-transparent"></div>
<div class="absolute bottom-4 left-4 right-4">
<p class="font-serif text-lg font-semibold text-white leading-tight"><?php echo esc_html($plato['nombre']); ?></p>
<?php if (!empty($plato['desc'])) : ?>
<p class="text-[11px] text-white/80 leading-snug mt-1.5"><?php echo esc_html($plato['desc']); ?></p>
<?php endif; ?>
</div>
</div>
<?php endforeach; ?>
</div>
<div class="pointer-events-none absolute right-0 top-0 bottom-0 w-10 bg-gradient-to-l from-brand-cream to-transparent z-10" id="foodFadeRight"></div>
</div>
<button aria-label="Ver más platos" class="food-scroll-btn flex shrink-0 w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-white border border-brand-border shadow-sm items-center justify-center text-brand-charcoal hover:bg-brand-borderLight transition-all disabled:opacity-0 disabled:pointer-events-none" data-dir="1" id="foodScrollRight">
<span class="material-symbols-outlined text-lg">chevron_right</span>
</button>
</div>
</div>
<script>
/**
 * Permite arrastrar un carrusel horizontal con el mouse (clic sostenido),
 * igual que un swipe táctil. Se reutiliza en todos los carruseles del sitio.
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
    var track = document.getElementById('foodGalleryTrack');
    var scrollLeft = document.getElementById('foodScrollLeft');
    var scrollRight = document.getElementById('foodScrollRight');
    var fadeLeft = document.getElementById('foodFadeLeft');
    var fadeRight = document.getElementById('foodFadeRight');
    if (!track) return;

    sparlattoHabilitarArrastre(track);

    function updateUI() {
        var maxScroll = track.scrollWidth - track.clientWidth;
        var atStart = track.scrollLeft <= 4;
        var atEnd = track.scrollLeft >= maxScroll - 4;
        if (scrollLeft) scrollLeft.disabled = atStart;
        if (scrollRight) scrollRight.disabled = maxScroll <= 4 || atEnd;
        if (fadeLeft) fadeLeft.classList.toggle('hidden', atStart);
        if (fadeRight) fadeRight.classList.toggle('hidden', maxScroll <= 4 || atEnd);
    }

    [scrollLeft, scrollRight].forEach(function (btn) {
        if (!btn) return;
        btn.addEventListener('click', function () {
            var dir = parseInt(btn.dataset.dir, 10);
            track.scrollBy({ left: dir * 280, behavior: 'smooth' });
        });
    });

    track.addEventListener('scroll', updateUI);
    window.addEventListener('resize', updateUI);
    updateUI();
})();
</script>
</section>
<!-- MENÚ INTERACTIVO & CARTA DIGITAL -->
<section class="py-24 bg-white border-y border-brand-border/60" id="carta-digital">
<div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
<!-- Section Header -->
<div class="pb-10 border-b border-brand-border/80">
<span class="text-[11px] font-bold uppercase tracking-[0.25em] text-brand-primary block mb-1">Experiencia Gastronómica</span>
<h2 class="font-serif text-3xl sm:text-4xl font-medium tracking-tight text-brand-charcoal">
              Nuestra Carta
            </h2>
<p class="text-brand-muted text-sm sm:text-base mt-1">Explora nuestras categorías y descubre todo lo que tenemos para ti.</p>
</div>
<?php
$categorias_home = array(
    array('slug' => 'pizzas', 'nombre' => 'Pizzas', 'icon' => 'local_pizza', 'desc' => 'Te ofrecemos una variada combinación de pizzas para escoger la que más te guste.'),
    array('slug' => 'sandwiches', 'nombre' => 'Sandwiches', 'icon' => 'lunch_dining', 'desc' => 'Churrascos, Chacareros... ¿o prefieres un Barros Luco? ¡Los tenemos todos!'),
    array('slug' => 'hamburguesas', 'nombre' => 'Hamburguesas', 'icon' => 'fastfood', 'desc' => 'No puedes dejar de probar nuestras hamburguesas, con la mejor carne de Angol.'),
    array('slug' => 'mejores-platos', 'nombre' => 'Mejores Platos', 'icon' => 'outdoor_grill', 'desc' => 'Carnes, pescados y mariscos preparados a la altura de los mejores paladares.'),
    array('slug' => 'entrada-de-ensaladas', 'nombre' => 'Entrada de Ensaladas', 'icon' => 'eco', 'desc' => 'El acompañamiento perfecto para tu comida: una ensalada fresca y liviana.'),
    array('slug' => 'entradas-y-tablas', 'nombre' => 'Entradas y Tablas', 'icon' => 'tapas', 'desc' => 'Podrás seleccionar entre tablas para compartir, empanadas y mucho más.'),
    array('slug' => 'postres', 'nombre' => 'Postres', 'icon' => 'icecream', 'desc' => 'Cierra ese momento especial con un rico postre. Tienes mucho para elegir.'),
    array('slug' => 'pasteleria', 'nombre' => 'Pastelería', 'icon' => 'cake', 'desc' => 'Tortas, kuchenes y panqueques recién hechos para acompañar tu once.'),
    array('slug' => 'tragos-y-licores', 'nombre' => 'Tragos y Licores', 'icon' => 'local_bar', 'desc' => 'Piscos, tragos clásicos y cócteles para acompañar tu comida.'),
    array('slug' => 'bebidas', 'nombre' => 'Bebidas', 'icon' => 'local_cafe', 'desc' => 'Bebidas, jugos naturales y limonada bien fría.'),
    array('slug' => 'agregados', 'nombre' => 'Agregados', 'icon' => 'add_circle', 'desc' => 'Complementa tu sándwich o hamburguesa con nuestros agregados fríos o calientes.'),
);
/**
 * Busca la foto de una categoría probando varias extensiones,
 * para no depender de que el archivo se llame exactamente ".jpg".
 */
function sparlatto_home_categoria_img($slug) {
    foreach (array('jpg', 'jpeg', 'png', 'webp') as $ext) {
        $rel = '/assets/images/categorias/' . $slug . '.' . $ext;
        if (file_exists(get_template_directory() . $rel)) {
            return $rel;
        }
    }
    return '';
}
?>
<!-- Carrusel de Categorías -->
<div class="relative flex items-center gap-1 pt-10">
<button aria-label="Ver categorías anteriores" class="cat-scroll-btn flex shrink-0 w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-white border border-brand-border shadow-sm items-center justify-center text-brand-charcoal hover:bg-brand-cream transition-all disabled:opacity-0 disabled:pointer-events-none" data-dir="-1" id="homeCatScrollLeft">
<span class="material-symbols-outlined text-lg">chevron_left</span>
</button>
<div class="relative flex-1 min-w-0 overflow-hidden">
<div class="pointer-events-none absolute left-0 top-0 bottom-0 w-10 bg-gradient-to-r from-white to-transparent z-10" id="homeCatFadeLeft"></div>
<div class="flex items-stretch gap-6 overflow-x-auto no-scrollbar scroll-smooth pb-2 cursor-grab select-none" id="homeCatTrack">
<?php foreach ($categorias_home as $cat) :
    $img_rel = sparlatto_home_categoria_img($cat['slug']);
    ?>
<a class="group shrink-0 w-64 bg-white border border-brand-border rounded-2xl overflow-hidden flex flex-col hover:shadow-lg hover:-translate-y-1 transition-all duration-300" href="<?php echo esc_url(home_url('/carta/?categoria=' . $cat['slug'])); ?>">
<div class="relative w-full aspect-[4/3] bg-brand-cream flex items-center justify-center overflow-hidden">
<?php if ($img_rel) : ?>
<img alt="<?php echo esc_attr($cat['nombre']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url(get_template_directory_uri() . $img_rel); ?>">
<?php else : ?>
<span class="material-symbols-outlined text-brand-border" style="font-size:3.5rem;"><?php echo esc_html($cat['icon']); ?></span>
<?php endif; ?>
</div>
<div class="p-5 flex flex-col gap-2">
<h3 class="font-serif text-lg font-bold text-brand-primary uppercase tracking-wide group-hover:text-brand-primaryHover transition-colors"><?php echo esc_html($cat['nombre']); ?></h3>
<p class="text-sm text-brand-muted leading-relaxed"><?php echo esc_html($cat['desc']); ?></p>
</div>
</a>
<?php endforeach; ?>
</div>
<div class="pointer-events-none absolute right-0 top-0 bottom-0 w-10 bg-gradient-to-l from-white to-transparent z-10" id="homeCatFadeRight"></div>
</div>
<button aria-label="Ver más categorías" class="cat-scroll-btn flex shrink-0 w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-white border border-brand-border shadow-sm items-center justify-center text-brand-charcoal hover:bg-brand-cream transition-all disabled:opacity-0 disabled:pointer-events-none" data-dir="1" id="homeCatScrollRight">
<span class="material-symbols-outlined text-lg">chevron_right</span>
</button>
</div>
<script>
(function () {
    var track = document.getElementById('homeCatTrack');
    var scrollLeft = document.getElementById('homeCatScrollLeft');
    var scrollRight = document.getElementById('homeCatScrollRight');
    var fadeLeft = document.getElementById('homeCatFadeLeft');
    var fadeRight = document.getElementById('homeCatFadeRight');
    if (!track) return;

    sparlattoHabilitarArrastre(track);

    function updateUI() {
        var maxScroll = track.scrollWidth - track.clientWidth;
        var atStart = track.scrollLeft <= 4;
        var atEnd = track.scrollLeft >= maxScroll - 4;
        if (scrollLeft) scrollLeft.disabled = atStart;
        if (scrollRight) scrollRight.disabled = maxScroll <= 4 || atEnd;
        if (fadeLeft) fadeLeft.classList.toggle('hidden', atStart);
        if (fadeRight) fadeRight.classList.toggle('hidden', maxScroll <= 4 || atEnd);
    }

    [scrollLeft, scrollRight].forEach(function (btn) {
        if (!btn) return;
        btn.addEventListener('click', function () {
            var dir = parseInt(btn.dataset.dir, 10);
            track.scrollBy({ left: dir * 280, behavior: 'smooth' });
        });
    });

    track.addEventListener('scroll', updateUI);
    window.addEventListener('resize', updateUI);
    updateUI();
})();
</script>
<div class="pt-10 text-center">
<a class="inline-flex items-center gap-2 text-sm font-semibold text-brand-primary hover:text-brand-primaryHover" href="<?php echo esc_url(home_url('/carta')); ?>">
<span>Ver la Carta completa</span>
<span class="material-symbols-outlined text-base">arrow_forward</span>
</a>
</div>
</div>
</section>
<!-- BAZAR & RINCÓN DEL HOGAR SPARLATTO -->
<section class="py-24 bg-brand-cream" id="bazar">
<div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
<!-- Left Presentation -->
<div class="lg:col-span-5 flex flex-col gap-6">
<div class="inline-flex items-center gap-2 text-brand-accent text-xs uppercase font-bold tracking-widest">
<span class="material-symbols-outlined text-base">home_pin</span>
<span>Boutique de Autor en Angol</span>
</div>
<h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-medium tracking-tight text-brand-charcoal">
              Descubre hermosos artículos de decoración
            </h2>
<p class="text-brand-muted text-base leading-relaxed">
              En Sparlatto la pasión por los detalles trasciende el paladar. En nuestro rincón bazar podrás encontrar piezas exclusivas de diseño contemporáneo pensadas para transformar tu espacio.
            </p>
</div>
<!-- Right Gallery Cards -->
<?php
$fotos_bazar_home = sparlatto_decoracion_fotos();
?>
<div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-8">
<?php if (empty($fotos_bazar_home)) : ?>
<div class="sm:col-span-2 rounded-3xl border border-dashed border-brand-border bg-white p-12 text-center flex flex-col items-center gap-3">
<span class="material-symbols-outlined text-4xl text-brand-border">image</span>
<p class="text-brand-muted text-sm">Muy pronto subiremos fotos de nuestra vitrina de decoración.</p>
</div>
<?php else :
    foreach (array_slice($fotos_bazar_home, 0, 2) as $foto_url) : ?>
<div class="group rounded-3xl overflow-hidden border border-brand-border/80 hover:shadow-lg transition-all duration-300">
<div class="w-full aspect-[4/3] bg-white">
<img alt="Decoración disponible en Sparlatto" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url($foto_url); ?>">
</div>
</div>
<?php endforeach;
endif; ?>
</div>
</div>
</div>
</section>
</main>
<?php get_footer(); ?>
