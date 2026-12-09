<?php
/* Template Name: Decoraciones */
get_header();

$fotos_decoracion = sparlatto_decoracion_fotos();
?>
<main class="flex-grow bg-brand-cream">

<!-- HERO -->
<section class="relative overflow-hidden pt-12 pb-10 border-b border-brand-border/70 bg-gradient-to-b from-brand-cream via-white to-brand-cream">
<div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
<div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.2em] text-brand-olive mb-4">
<span>Sparlatto Boutique</span>
<span class="text-brand-border">•</span>
<span class="text-brand-primary tracking-widest">Curaduría de Ambientes</span>
</div>
<h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-normal text-brand-charcoal tracking-tight leading-[1.1]">
Decoraciones
</h1>
<p class="font-sans text-base sm:text-lg text-brand-muted max-w-2xl leading-relaxed pt-3">
Un recorrido por los detalles de decoración que puedes encontrar en nuestro salón de Angol.
</p>
</div>
</section>

<!-- GALERÍA DE DECORACIÓN -->
<section class="max-w-5xl mx-auto px-6 sm:px-8 lg:px-12 py-12">
<?php if (empty($fotos_decoracion)) : ?>
<div class="max-w-3xl mx-auto rounded-3xl border border-dashed border-brand-border bg-white p-16 text-center flex flex-col items-center gap-3">
<span class="material-symbols-outlined text-5xl text-brand-border">image</span>
<p class="text-brand-muted text-sm">Muy pronto subiremos fotos de nuestra vitrina de decoración.</p>
</div>
<?php else : ?>
<div class="relative" id="decorViewer">
<div class="relative w-full h-[320px] sm:h-[440px] lg:h-[520px] rounded-3xl overflow-hidden bg-brand-charcoal border border-brand-border shadow-sm">
<img alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover scale-110 blur-2xl opacity-70 transition-opacity duration-200" id="decorMainImgBg" src="<?php echo esc_url($fotos_decoracion[0]); ?>">
<div class="absolute inset-0 bg-brand-charcoal/40"></div>
<img alt="Vitrina de decoración Sparlatto" class="relative z-10 w-full h-full object-contain transition-opacity duration-200" id="decorMainImg" src="<?php echo esc_url($fotos_decoracion[0]); ?>">
<?php if (count($fotos_decoracion) > 1) : ?>
<span class="absolute z-20 top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-semibold text-brand-charcoal shadow-sm" id="decorCounter">1 / <?php echo count($fotos_decoracion); ?></span>
<button aria-label="Foto anterior" class="absolute z-20 left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 border border-brand-border shadow-sm flex items-center justify-center text-brand-charcoal hover:bg-white transition-all" id="decorPrevBtn" type="button">
<span class="material-symbols-outlined">chevron_left</span>
</button>
<button aria-label="Foto siguiente" class="absolute z-20 right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 border border-brand-border shadow-sm flex items-center justify-center text-brand-charcoal hover:bg-white transition-all" id="decorNextBtn" type="button">
<span class="material-symbols-outlined">chevron_right</span>
</button>
<?php endif; ?>
</div>
<?php if (count($fotos_decoracion) > 1) : ?>
<div class="relative flex items-center gap-1 pt-4">
<button aria-label="Fotos anteriores" class="thumb-scroll-btn flex shrink-0 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white border border-brand-border shadow-sm items-center justify-center text-brand-charcoal hover:bg-brand-cream transition-all disabled:opacity-0 disabled:pointer-events-none" data-dir="-1" id="decorThumbPrev" type="button">
<span class="material-symbols-outlined text-base">chevron_left</span>
</button>
<div class="relative flex-1 min-w-0 overflow-hidden">
<div class="pointer-events-none absolute left-0 top-0 bottom-0 w-8 bg-gradient-to-r from-brand-cream to-transparent z-10" id="decorThumbFadeLeft"></div>
<div class="flex items-center gap-3 overflow-x-auto no-scrollbar scroll-smooth px-1 cursor-grab select-none" id="decorThumbs">
<?php foreach ($fotos_decoracion as $i => $url) : ?>
<button class="decor-thumb shrink-0 w-20 h-20 sm:w-24 sm:h-24 rounded-xl overflow-hidden border-2 <?php echo $i === 0 ? 'border-brand-primary' : 'border-transparent'; ?> transition-all" data-index="<?php echo (int) $i; ?>" type="button">
<img alt="" class="w-full h-full object-cover">
</button>
<?php endforeach; ?>
</div>
<div class="pointer-events-none absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-brand-cream to-transparent z-10" id="decorThumbFadeRight"></div>
</div>
<button aria-label="Fotos siguientes" class="thumb-scroll-btn flex shrink-0 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white border border-brand-border shadow-sm items-center justify-center text-brand-charcoal hover:bg-brand-cream transition-all disabled:opacity-0 disabled:pointer-events-none" data-dir="1" id="decorThumbNext" type="button">
<span class="material-symbols-outlined text-base">chevron_right</span>
</button>
</div>
<?php endif; ?>
</div>
<?php endif; ?>
</section>
</main>

<?php if (!empty($fotos_decoracion) && count($fotos_decoracion) > 1) : ?>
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
    var fotos = <?php echo wp_json_encode(array_values($fotos_decoracion)); ?>;
    var current = 0;
    var mainImg = document.getElementById('decorMainImg');
    var mainImgBg = document.getElementById('decorMainImgBg');
    var counter = document.getElementById('decorCounter');
    var prevBtn = document.getElementById('decorPrevBtn');
    var nextBtn = document.getElementById('decorNextBtn');
    var viewer = document.getElementById('decorViewer');
    var thumbs = Array.prototype.slice.call(document.querySelectorAll('.decor-thumb'));
    var thumbTrack = document.getElementById('decorThumbs');
    var thumbPrev = document.getElementById('decorThumbPrev');
    var thumbNext = document.getElementById('decorThumbNext');
    var thumbFadeLeft = document.getElementById('decorThumbFadeLeft');
    var thumbFadeRight = document.getElementById('decorThumbFadeRight');

    if (thumbTrack) sparlattoHabilitarArrastre(thumbTrack);

    thumbs.forEach(function (thumb, i) {
        var img = thumb.querySelector('img');
        if (img) img.src = fotos[i];
    });

    function mostrar(index) {
        current = (index + fotos.length) % fotos.length;
        if (mainImg) {
            mainImg.classList.add('opacity-0');
            if (mainImgBg) mainImgBg.classList.add('opacity-0');
            setTimeout(function () {
                mainImg.src = fotos[current];
                mainImg.classList.remove('opacity-0');
                if (mainImgBg) {
                    mainImgBg.src = fotos[current];
                    mainImgBg.classList.remove('opacity-0');
                }
            }, 120);
        }
        if (counter) counter.textContent = (current + 1) + ' / ' + fotos.length;
        thumbs.forEach(function (thumb, i) {
            thumb.classList.toggle('border-brand-primary', i === current);
            thumb.classList.toggle('border-transparent', i !== current);
        });
        var activeThumb = thumbs[current];
        if (activeThumb) activeThumb.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
    }

    function updateThumbUI() {
        if (!thumbTrack) return;
        var maxScroll = thumbTrack.scrollWidth - thumbTrack.clientWidth;
        var atStart = thumbTrack.scrollLeft <= 4;
        var atEnd = thumbTrack.scrollLeft >= maxScroll - 4;
        if (thumbPrev) thumbPrev.disabled = atStart;
        if (thumbNext) thumbNext.disabled = maxScroll <= 4 || atEnd;
        if (thumbFadeLeft) thumbFadeLeft.classList.toggle('hidden', atStart);
        if (thumbFadeRight) thumbFadeRight.classList.toggle('hidden', maxScroll <= 4 || atEnd);
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { mostrar(current - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { mostrar(current + 1); });
    thumbs.forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            mostrar(parseInt(thumb.dataset.index, 10));
        });
    });

    [thumbPrev, thumbNext].forEach(function (btn) {
        if (!btn) return;
        btn.addEventListener('click', function () {
            var dir = parseInt(btn.dataset.dir, 10);
            thumbTrack.scrollBy({ left: dir * 200, behavior: 'smooth' });
        });
    });

    if (thumbTrack) {
        thumbTrack.addEventListener('scroll', updateThumbUI);
        window.addEventListener('resize', updateThumbUI);
        updateThumbUI();
    }

    if (viewer) {
        var touchStartX = 0;
        viewer.addEventListener('touchstart', function (e) {
            touchStartX = e.changedTouches[0].clientX;
        }, { passive: true });
        viewer.addEventListener('touchend', function (e) {
            var dx = e.changedTouches[0].clientX - touchStartX;
            if (Math.abs(dx) > 40) {
                mostrar(dx > 0 ? current - 1 : current + 1);
            }
        }, { passive: true });
    }
})();
</script>
<?php endif; ?>

<?php get_footer(); ?>
