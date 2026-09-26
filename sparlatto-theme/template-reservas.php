<?php
/* Template Name: Reservas */
get_header();
?>
<main class="w-full">
<!-- EXPERIENCIA DE RESERVA & UBICACIÓN -->
<section class="py-24 bg-white" id="reservas">
<div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
<div class="bg-white rounded-3xl p-8 sm:p-12 lg:p-16 border border-brand-border/80 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
<!-- Left Info & Atmosphere -->
<div class="lg:col-span-5 flex flex-col justify-between gap-8">
<div>
<span class="text-[11px] font-bold uppercase tracking-[0.25em] text-brand-primary block mb-2">Mesa Segura</span>
<h2 class="font-serif text-3xl sm:text-4xl font-medium tracking-tight text-brand-charcoal">
                Asegura tu experiencia en Sparlatto
              </h2>
<p class="text-brand-muted text-sm sm:text-base mt-4 leading-relaxed">
                Ya sea para una cena íntima, un almuerzo de negocios o celebraciones especiales con amigos y familia, reserva con anticipación y te confirmaremos vía WhatsApp.
              </p>
</div>
<!-- Details Box -->
<div class="p-6 rounded-2xl bg-brand-cream/60 border border-brand-border space-y-4 text-sm">
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-brand-primary text-xl mt-0.5">location_on</span>
<div>
<p class="font-semibold text-brand-charcoal">Ubicación</p>
<p class="text-brand-muted text-xs">Manuel Bunster 389, Angol</p>
</div>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-brand-accent text-xl mt-0.5">schedule</span>
<div>
<p class="font-semibold text-brand-charcoal">Horarios del Restaurante</p>
<p class="text-brand-muted text-xs">Lunes a Sábado: 10:00 a 23:30 hrs<br>Domingo: 12:00 a 18:00 hrs</p>
</div>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-emerald-700 text-xl mt-0.5">phone_iphone</span>
<div>
<p class="font-semibold text-brand-charcoal">Atención Telefónica &amp; WhatsApp</p>
<p class="text-brand-muted text-xs">+56 9 9885 9205 / +56 9 5790 5804</p>
</div>
</div>
</div>
</div>
<!-- Right Reservation Form -->
<div class="lg:col-span-7">
<form class="space-y-5" id="reservationForm">
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
<div>
<label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">Nombre Completo</label>
<input class="w-full px-4 py-3 rounded-xl bg-brand-cream/50 border border-brand-border text-sm text-brand-charcoal placeholder:text-brand-subtle focus:bg-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" id="nombreInput" placeholder="Ej. Camila Morales" required="" type="text">
</div>
<div>
<label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">Teléfono / WhatsApp</label>
<input class="w-full px-4 py-3 rounded-xl bg-brand-cream/50 border border-brand-border text-sm text-brand-charcoal placeholder:text-brand-subtle focus:bg-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" id="telefonoInput" placeholder="+56 9 1234 5678" required="" type="tel">
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
<div>
<label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">Fecha</label>
<input class="w-full px-4 py-3 rounded-xl bg-brand-cream/50 border border-brand-border text-sm text-brand-charcoal focus:bg-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" id="fechaInput" min="<?php echo esc_attr(date('Y-m-d')); ?>" required="" type="date">
<p class="hidden text-[11px] text-red-600 mt-1" id="fechaError">Elige una fecha desde hoy en adelante.</p>
</div>
<div>
<label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">Horario</label>
<input class="w-full px-4 py-3 rounded-xl bg-brand-cream/50 border border-brand-border text-sm text-brand-charcoal focus:bg-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" id="horaInput" max="23:30" min="10:00" required="" step="900" type="time" value="13:00">
<p class="text-[11px] text-brand-subtle mt-1">Atendemos entre las 10:00 y las 23:30 hrs</p>
<p class="hidden text-[11px] text-red-600 mt-1" id="horaError">Elige un horario entre las 10:00 y las 23:30 hrs.</p>
</div>
<div>
<label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">Comensales</label>
<select class="w-full px-4 py-3 rounded-xl bg-brand-cream/50 border border-brand-border text-sm text-brand-charcoal focus:bg-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" id="comensalesInput" required="">
<option disabled="" selected="" value="">Selecciona...</option>
<option>2 personas</option>
<option>3 - 4 personas</option>
<option>5 - 8 personas</option>
<option>Más de 8 (Grupo)</option>
</select>
</div>
</div>
<div>
<label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">Ocasión o Preferencia Especial (Opcional)</label>
<textarea class="w-full px-4 py-3 rounded-xl bg-brand-cream/50 border border-brand-border text-sm text-brand-charcoal placeholder:text-brand-subtle focus:bg-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" placeholder="Celebración de cumpleaños, mesa interior o terraza..." rows="3"></textarea>
</div>
<div class="pt-2">
<button class="w-full py-3.5 rounded-full bg-brand-primary hover:bg-brand-primaryHover text-white text-sm font-semibold tracking-wide shadow-sm hover:shadow transition-all flex items-center justify-center gap-2 disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-brand-primary disabled:shadow-none" disabled="" id="submitBtn" type="submit">
<span class="material-symbols-outlined text-lg">event_seat</span>
<span>Confirmar Solicitud de Reserva</span>
</button>
</div>
<div class="hidden p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium text-center" id="reservationSuccess">
                ¡Solicitud recibida con éxito! Nuestro anfitrión te escribirá a WhatsApp para validar tu reserva.
              </div>
</form>
</div>
</div>
</div>
</section>
</main>
<script>
(function () {
    var form = document.getElementById('reservationForm');
    var successNotice = document.getElementById('reservationSuccess');
    var horaInput = document.getElementById('horaInput');
    var horaError = document.getElementById('horaError');
    var fechaInput = document.getElementById('fechaInput');
    var fechaError = document.getElementById('fechaError');
    var nombreInput = document.getElementById('nombreInput');
    var telefonoInput = document.getElementById('telefonoInput');
    var comensalesInput = document.getElementById('comensalesInput');
    var submitBtn = document.getElementById('submitBtn');
    if (!form) return;

    var HORA_MIN = '10:00';
    var HORA_MAX = '23:30';
    var WHATSAPP_LOCAL = '56998859205';
    var MESES = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

    function formatearFecha(valor) {
        var partes = valor.split('-');
        var anio = parseInt(partes[0], 10);
        var mes = parseInt(partes[1], 10) - 1;
        var dia = parseInt(partes[2], 10);
        return dia + ' de ' + MESES[mes] + ' de ' + anio;
    }

    function enviarWhatsApp() {
        var nombre = nombreInput ? nombreInput.value.trim() : '';
        var fecha = fechaInput ? formatearFecha(fechaInput.value) : '';
        var hora = horaInput ? horaInput.value : '';
        var comensales = comensalesInput ? comensalesInput.options[comensalesInput.selectedIndex].text : '';
        var mensaje = 'Soy ' + nombre + ' me gustaría hacer una reserva para el día ' + fecha + ' para las ' + hora + ' hrs, para ' + comensales;
        var url = 'https://wa.me/' + WHATSAPP_LOCAL + '?text=' + encodeURIComponent(mensaje);
        window.open(url, '_blank');
    }

    function horaEnRango() {
        return horaInput.value >= HORA_MIN && horaInput.value <= HORA_MAX;
    }

    function fechaEsValida() {
        if (!fechaInput.value) return false;
        return fechaInput.value >= fechaInput.min;
    }

    function formularioCompleto() {
        var nombreOk = !nombreInput || nombreInput.value.trim() !== '';
        var telefonoOk = !telefonoInput || telefonoInput.value.trim() !== '';
        var fechaOk = !fechaInput || fechaEsValida();
        var horaOk = !horaInput || horaEnRango();
        var comensalesOk = !comensalesInput || comensalesInput.value !== '';
        return nombreOk && telefonoOk && fechaOk && horaOk && comensalesOk;
    }

    function actualizarBoton() {
        if (submitBtn) submitBtn.disabled = !formularioCompleto();
    }

    [nombreInput, telefonoInput, fechaInput, horaInput, comensalesInput].forEach(function (campo) {
        if (!campo) return;
        campo.addEventListener('input', actualizarBoton);
        campo.addEventListener('change', actualizarBoton);
    });

    actualizarBoton();

    if (horaInput) {
        horaInput.addEventListener('input', function () {
            var valido = !horaInput.value || horaEnRango();
            horaInput.classList.toggle('border-red-500', !valido);
            if (horaError) horaError.classList.toggle('hidden', valido);
        });
    }

    if (fechaInput) {
        fechaInput.addEventListener('input', function () {
            var valido = !fechaInput.value || fechaEsValida();
            fechaInput.classList.toggle('border-red-500', !valido);
            if (fechaError) fechaError.classList.toggle('hidden', valido);
        });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        if (fechaInput && !fechaEsValida()) {
            if (fechaError) fechaError.classList.remove('hidden');
            fechaInput.classList.add('border-red-500');
            fechaInput.focus();
            return;
        }

        if (horaInput && !horaEnRango()) {
            if (horaError) horaError.classList.remove('hidden');
            horaInput.classList.add('border-red-500');
            horaInput.focus();
            return;
        }

        if (fechaError) fechaError.classList.add('hidden');
        if (fechaInput) fechaInput.classList.remove('border-red-500');
        if (horaError) horaError.classList.add('hidden');
        if (horaInput) horaInput.classList.remove('border-red-500');

        enviarWhatsApp();

        if (successNotice) successNotice.classList.remove('hidden');
        form.reset();
        if (horaInput) horaInput.value = '13:00';
        actualizarBoton();
        setTimeout(function () {
            if (successNotice) successNotice.classList.add('hidden');
        }, 5000);
    });
})();
</script>
<?php get_footer(); ?>
