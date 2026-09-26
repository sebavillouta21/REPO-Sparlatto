<!DOCTYPE html>
<html class="scroll-smooth" <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<!-- Google Fonts & Material Symbols -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            brand: {
              cream: '#FBF9F5',
              chalk: '#FFFFFF',
              card: '#FFFFFF',
              border: '#E4DFD7',
              borderLight: '#EFEBE4',
              charcoal: '#18181B',
              muted: '#3F3F46',
              subtle: '#71717A',
              primary: '#9E2A2B',
              primaryHover: '#7F2223',
              accent: '#D4A373',
              tertiary: '#541B1C',
              olive: '#4A5B42',
              oliveBg: '#EFF4ED'
            }
          },
          fontFamily: {
            serif: ['Playfair Display', 'serif'],
            sans: ['Plus Jakarta Sans', 'sans-serif']
          }
        }
      }
    }
  </script>
<style>
    ::selection {
      background-color: #9E2A2B;
      color: #FFFFFF;
    }
    .no-scrollbar::-webkit-scrollbar {
      display: none;
    }
    .no-scrollbar {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }
  </style>
  <?php wp_head(); ?>
</head>
<body <?php body_class("bg-brand-cream text-brand-charcoal font-sans antialiased selection:bg-brand-primary selection:text-white overflow-x-hidden"); ?>>
<?php wp_body_open(); ?>
<!-- FLOATING ULTRA-CLEAN NAVBAR -->
<header class="sticky top-0 z-50 bg-brand-cream/85 backdrop-blur-md border-b border-brand-border/70 transition-all">
<div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 h-20 flex items-center justify-between">
<!-- Brand & Mini Logo -->
<a class="flex items-center gap-3 group" href="<?php echo home_url(); ?>">
<div class="relative w-10 h-10 rounded-full overflow-hidden border border-brand-border bg-white shadow-xs transition-transform duration-300 group-hover:scale-105">
<img alt="Logo Sparlatto Angol" class="w-full h-full object-cover" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logosparlatto.png'); ?>">
</div>
<div class="flex flex-col">
<span class="font-serif text-2xl font-bold tracking-tight text-brand-primary group-hover:text-brand-primaryHover transition-colors">Sparlatto</span>
<span class="text-[10px] uppercase font-semibold tracking-[0.2em] text-brand-subtle -mt-0.5">Angol · Chile</span>
</div>
</a>
<!-- Desktop Nav -->
<nav class="hidden lg:flex items-center gap-8 text-sm font-medium text-brand-muted">
<a class="text-brand-charcoal font-semibold hover:text-brand-primary transition-colors" href="<?php echo home_url(); ?>">Inicio</a>
<a class="text-brand-charcoal hover:text-brand-primary transition-colors" href="<?php echo home_url('/nosotros'); ?>">Sobre Nosotros</a>
<a class="text-brand-charcoal hover:text-brand-primary transition-colors" href="<?php echo home_url('/carta'); ?>">Nuestra Carta</a>
<a class="text-brand-charcoal hover:text-brand-primary transition-colors" href="<?php echo home_url('/decoracion'); ?>">Decoraciones</a>
<a class="text-brand-charcoal hover:text-brand-primary transition-colors" href="<?php echo home_url('/reservas'); ?>">Reservas</a>
</nav>
<!-- Action Pill & Contact -->
<div class="flex items-center gap-3 sm:gap-4">
<button aria-controls="mobileMenu" aria-expanded="false" aria-label="Abrir menú" class="lg:hidden flex items-center justify-center w-10 h-10 rounded-full border border-brand-border text-brand-charcoal hover:bg-brand-borderLight transition-colors" id="mobileMenuBtn">
<span class="material-symbols-outlined text-2xl" id="mobileMenuIcon">menu</span>
</button>
</div>
</div>
<!-- Mobile Nav Drawer -->
<nav class="hidden lg:hidden border-t border-brand-border/70 bg-brand-cream" id="mobileMenu">
<div class="max-w-7xl mx-auto px-6 sm:px-8 flex flex-col py-2 text-sm font-medium text-brand-muted">
<a class="py-3 border-b border-brand-border/60 text-brand-charcoal font-semibold" href="<?php echo home_url(); ?>">Inicio</a>
<a class="py-3 border-b border-brand-border/60 text-brand-charcoal hover:text-brand-primary transition-colors" href="<?php echo home_url('/nosotros'); ?>">Sobre Nosotros</a>
<a class="py-3 border-b border-brand-border/60 text-brand-charcoal hover:text-brand-primary transition-colors" href="<?php echo home_url('/carta'); ?>">Nuestra Carta</a>
<a class="py-3 border-b border-brand-border/60 text-brand-charcoal hover:text-brand-primary transition-colors" href="<?php echo home_url('/decoracion'); ?>">Decoraciones</a>
<a class="py-3 text-brand-charcoal hover:text-brand-primary transition-colors" href="<?php echo home_url('/reservas'); ?>">Reservas</a>
</div>
</nav>
</header>
<script>
(function () {
    var btn = document.getElementById('mobileMenuBtn');
    var menu = document.getElementById('mobileMenu');
    var icon = document.getElementById('mobileMenuIcon');
    if (!btn || !menu) return;
    btn.addEventListener('click', function () {
        var isOpen = !menu.classList.contains('hidden');
        menu.classList.toggle('hidden', isOpen);
        btn.setAttribute('aria-expanded', String(!isOpen));
        icon.textContent = isOpen ? 'menu' : 'close';
    });
})();
</script>
