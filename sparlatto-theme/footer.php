<!-- UNDERSTATED LUXURY FOOTER -->
<footer class="bg-brand-charcoal text-brand-chalk/80 pt-16 pb-12 border-t border-brand-charcoal/30">
<div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">
<!-- Brand Info -->
<div class="lg:col-span-5 flex flex-col gap-4">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full overflow-hidden bg-white shrink-0">
<img alt="Sparlatto" class="w-full h-full object-cover" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logosparlatto.png'); ?>">
</div>
<span class="font-serif text-2xl font-bold tracking-tight text-white">Sparlatto</span>
</div>
<p class="text-xs text-white/60 leading-relaxed max-w-sm">
            Pizzería de masa madre, las mejores carnes seleccionadas de Angol, cafetería y bazar de decoración en una atmósfera cálida y de autor.
          </p>
<div class="flex items-center gap-3 pt-2">
<a class="w-8 h-8 rounded-full bg-white/10 hover:bg-brand-primary flex items-center justify-center text-white transition-colors" href="#">
<span class="material-symbols-outlined text-sm">photo_camera</span>
</a>
<a class="w-8 h-8 rounded-full bg-white/10 hover:bg-brand-primary flex items-center justify-center text-white transition-colors" href="#">
<span class="material-symbols-outlined text-sm">public</span>
</a>
<a class="w-8 h-8 rounded-full bg-white/10 hover:bg-emerald-600 flex items-center justify-center text-white transition-colors" href="https://wa.me/56987654321" target="_blank">
<span class="material-symbols-outlined text-sm">chat</span>
</a>
</div>
</div>
<!-- Navigation Links -->
<div class="lg:col-span-3 flex flex-col gap-3">
<p class="text-xs font-bold uppercase tracking-wider text-white">Navegación</p>
<div class="flex flex-col gap-2 text-xs text-white/70">
<a class="hover:text-white transition-colors" href="<?php echo home_url(); ?>">Inicio</a>
<a class="hover:text-white transition-colors" href="<?php echo home_url('/nosotros'); ?>">Sobre Nosotros</a>
<a class="hover:text-white transition-colors" href="<?php echo home_url('/carta'); ?>">Carta Digital</a>
<a class="hover:text-white transition-colors" href="<?php echo home_url('/decoracion'); ?>">Decoraciones</a>
<a class="hover:text-white transition-colors" href="<?php echo home_url('/reservas'); ?>">Reservar Mesa</a>
</div>
</div>
<!-- Hours & Location -->
<div class="lg:col-span-4 flex flex-col gap-3 text-xs text-white/70">
<p class="text-xs font-bold uppercase tracking-wider text-white">Contacto &amp; Horarios</p>
<p>Manuel Bunster 389, Angol</p>
<p>Lun - Sáb: 10:00 a 23:30 hrs<br>Dom: 12:00 a 18:00 hrs</p>
<p class="pt-1 text-white/90">contacto@sparlatto.cl</p>
</div>
</div>
<div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/50">
<p>© <?php echo date('Y'); ?> Sparlatto Pizzería &amp; Restaurant. Todos los derechos reservados.</p>
<p class="text-[11px]">Diseño Editorial &amp; Gastronómico · Angol</p>
</div>
</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
