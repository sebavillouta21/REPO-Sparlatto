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
<p class="text-brand-muted text-xs">+56 9 5790 5804</p>
</div>
</div>
</div>
</div>
<!-- Right Reservation Form -->
<div class="lg:col-span-7">
<!-- Tabs -->
<div class="flex items-center gap-2 mb-6">
<button aria-selected="true" class="reserva-tab-btn flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold transition-all bg-brand-primary text-white shadow-sm" data-tab="reserva" id="tabBtnReserva" type="button">
<span class="material-symbols-outlined text-lg">event_seat</span>
<span>Reservar Mesa</span>
</button>
<button aria-selected="false" class="reserva-tab-btn flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold transition-all bg-white text-brand-muted border border-brand-border hover:border-brand-primary/40" data-tab="cotizacion" id="tabBtnCotizacion" type="button">
<span class="material-symbols-outlined text-lg">request_quote</span>
<span>Realizar Cotización</span>
</button>
</div>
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
<!-- FORMULARIO DE COTIZACIÓN -->
<form class="hidden space-y-5" id="cotizacionForm">
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
<div>
<label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">Nombre Completo</label>
<input class="w-full px-4 py-3 rounded-xl bg-brand-cream/50 border border-brand-border text-sm text-brand-charcoal placeholder:text-brand-subtle focus:bg-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" id="cotizNombreInput" placeholder="Ej. Camila Morales" required="" type="text">
</div>
<div>
<label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">Teléfono / WhatsApp</label>
<input class="w-full px-4 py-3 rounded-xl bg-brand-cream/50 border border-brand-border text-sm text-brand-charcoal placeholder:text-brand-subtle focus:bg-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" id="cotizTelefonoInput" placeholder="+56 9 1234 5678" required="" type="tel">
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
<div>
<label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">Tipo de Cotización</label>
<select class="w-full px-4 py-3 rounded-xl bg-brand-cream/50 border border-brand-border text-sm text-brand-charcoal focus:bg-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" id="cotizTipoInput" required="">
<option disabled="" selected="" value="">Selecciona...</option>
<option>Evento en el local (cumpleaños, aniversario, etc.)</option>
<option>Otro</option>
</select>
</div>
<div>
<label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">Fecha Tentativa</label>
<input class="w-full px-4 py-3 rounded-xl bg-brand-cream/50 border border-brand-border text-sm text-brand-charcoal focus:bg-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" id="cotizFechaInput" min="<?php echo esc_attr(date('Y-m-d')); ?>" required="" type="date">
<p class="hidden text-[11px] text-red-600 mt-1" id="cotizFechaError">Elige una fecha desde hoy en adelante.</p>
</div>
</div>
<div>
<label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">Cantidad de Personas o Pedido</label>
<input class="w-full px-4 py-3 rounded-xl bg-brand-cream/50 border border-brand-border text-sm text-brand-charcoal placeholder:text-brand-subtle focus:bg-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" id="cotizCantidadInput" placeholder="Ej. 40 personas / 30 pizzas para oficina" required="" type="text">
</div>
<div>
<label class="block text-xs font-bold uppercase tracking-wider text-brand-charcoal mb-2">Detalles y Preferencias</label>
<textarea class="w-full px-4 py-3 rounded-xl bg-brand-cream/50 border border-brand-border text-sm text-brand-charcoal placeholder:text-brand-subtle focus:bg-white focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" id="cotizDetalleInput" placeholder="Cuéntanos sobre tu evento o pedido: presupuesto estimado, tipo de menú, horario, etc." required="" rows="3"></textarea>
</div>
<div class="pt-2">
<button class="w-full py-3.5 rounded-full bg-brand-primary hover:bg-brand-primaryHover text-white text-sm font-semibold tracking-wide shadow-sm hover:shadow transition-all flex items-center justify-center gap-2 disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-brand-primary disabled:shadow-none" disabled="" id="cotizSubmitBtn" type="submit">
<span class="material-symbols-outlined text-lg">request_quote</span>
<span>Solicitar Cotización</span>
</button>
</div>
<div class="hidden p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium text-center" id="cotizacionSuccess">
                ¡Solicitud recibida con éxito! Nuestro equipo te contactará por WhatsApp para coordinar tu cotización.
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
    var tabBtnReserva = document.getElementById('tabBtnReserva');
    var tabBtnCotizacion = document.getElementById('tabBtnCotizacion');
    var cotizacionForm = document.getElementById('cotizacionForm');
    if (!form) return;

    var TAB_ACTIVA = 'reserva-tab-btn flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold transition-all bg-brand-primary text-white shadow-sm';
    var TAB_INACTIVA = 'reserva-tab-btn flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold transition-all bg-white text-brand-muted border border-brand-border hover:border-brand-primary/40';

    function activarTab(tab) {
        var esReserva = tab === 'reserva';
        form.classList.toggle('hidden', !esReserva);
        if (cotizacionForm) cotizacionForm.classList.toggle('hidden', esReserva);
        if (tabBtnReserva) {
            tabBtnReserva.className = esReserva ? TAB_ACTIVA : TAB_INACTIVA;
            tabBtnReserva.setAttribute('aria-selected', esReserva);
        }
        if (tabBtnCotizacion) {
            tabBtnCotizacion.className = !esReserva ? TAB_ACTIVA : TAB_INACTIVA;
            tabBtnCotizacion.setAttribute('aria-selected', !esReserva);
        }
    }

    if (tabBtnReserva) tabBtnReserva.addEventListener('click', function () { activarTab('reserva'); });
    if (tabBtnCotizacion) tabBtnCotizacion.addEventListener('click', function () { activarTab('cotizacion'); });

    var HORA_MIN = '10:00';
    var HORA_MAX = '23:30';
    var WHATSAPP_LOCAL = '56957905804';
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

    var cotizNombreInput = document.getElementById('cotizNombreInput');
    var cotizTelefonoInput = document.getElementById('cotizTelefonoInput');
    var cotizTipoInput = document.getElementById('cotizTipoInput');
    var cotizFechaInput = document.getElementById('cotizFechaInput');
    var cotizFechaError = document.getElementById('cotizFechaError');
    var cotizCantidadInput = document.getElementById('cotizCantidadInput');
    var cotizDetalleInput = document.getElementById('cotizDetalleInput');
    var cotizSubmitBtn = document.getElementById('cotizSubmitBtn');
    var cotizSuccess = document.getElementById('cotizacionSuccess');

    if (cotizacionForm) {
        function cotizFechaEsValida() {
            if (!cotizFechaInput.value) return false;
            return cotizFechaInput.value >= cotizFechaInput.min;
        }

        function cotizFormularioCompleto() {
            return cotizNombreInput.value.trim() !== '' &&
                cotizTelefonoInput.value.trim() !== '' &&
                cotizTipoInput.value !== '' &&
                cotizFechaEsValida() &&
                cotizCantidadInput.value.trim() !== '' &&
                cotizDetalleInput.value.trim() !== '';
        }

        function actualizarBotonCotizacion() {
            if (cotizSubmitBtn) cotizSubmitBtn.disabled = !cotizFormularioCompleto();
        }

        [cotizNombreInput, cotizTelefonoInput, cotizTipoInput, cotizFechaInput, cotizCantidadInput, cotizDetalleInput].forEach(function (campo) {
            if (!campo) return;
            campo.addEventListener('input', actualizarBotonCotizacion);
            campo.addEventListener('change', actualizarBotonCotizacion);
        });

        actualizarBotonCotizacion();

        cotizFechaInput.addEventListener('input', function () {
            var valido = !cotizFechaInput.value || cotizFechaEsValida();
            cotizFechaInput.classList.toggle('border-red-500', !valido);
            if (cotizFechaError) cotizFechaError.classList.toggle('hidden', valido);
        });

        cotizacionForm.addEventListener('submit', function (e) {
            e.preventDefault();

            if (!cotizFechaEsValida()) {
                if (cotizFechaError) cotizFechaError.classList.remove('hidden');
                cotizFechaInput.classList.add('border-red-500');
                cotizFechaInput.focus();
                return;
            }

            if (cotizFechaError) cotizFechaError.classList.add('hidden');
            cotizFechaInput.classList.remove('border-red-500');

            var nombre = cotizNombreInput.value.trim();
            var tipo = cotizTipoInput.value;
            var fecha = formatearFecha(cotizFechaInput.value);
            var cantidad = cotizCantidadInput.value.trim();
            var detalle = cotizDetalleInput.value.trim();
            var mensaje = 'Soy ' + nombre + ' y me gustaría solicitar una cotización de ' + tipo + ' para el día ' + fecha + ', para ' + cantidad + '. Detalles: ' + detalle;
            var url = 'https://wa.me/' + WHATSAPP_LOCAL + '?text=' + encodeURIComponent(mensaje);
            window.open(url, '_blank');

            if (cotizSuccess) cotizSuccess.classList.remove('hidden');
            cotizacionForm.reset();
            actualizarBotonCotizacion();
            setTimeout(function () {
                if (cotizSuccess) cotizSuccess.classList.add('hidden');
            }, 5000);
        });
    }
})();
</script>
<?php get_footer(); ?>
