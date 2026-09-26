# Contexto Técnico — Sitio Web Sparlatto

## 1. Qué es el proyecto
Sitio web para **Sparlatto**, pizzería/restaurante en Angol, Chile. Toda la funcionalidad está pensada **100% para el cliente final** que visita el sitio (ver la carta, conocer el local, reservar mesa) — no hay panel administrativo propio ni backend de negocio más allá de lo que WordPress/WooCommerce ya traen.

## 2. Stack y entorno actual
- **WordPress** (tema clásico PHP, sin bloques/FSE) + **WooCommerce**, usado únicamente como motor de catálogo (categorías + productos simples/variables), **no como tienda con carrito/pago** — eso se retiró explícitamente.
- **Docker local**: `docker-compose.yml` en la raíz levanta `wordpress:latest` + `mysql:8.0`. El tema y el plugin propio se montan como *bind volumes* directamente desde este repo a `wp-content/themes/` y `wp-content/plugins/`. Sitio en `localhost:8080`.
- **Sin build pipeline**: Tailwind CSS se carga vía CDN (`cdn.tailwindcss.com`) directo en `header.php`, con la paleta de marca y tipografías (Playfair Display + Plus Jakarta Sans) definidas ahí mismo en un `tailwind.config` inline. No hay npm/webpack.
- Íconos: Material Symbols (Google Fonts CDN).

## 3. Estructura del tema (`sparlatto-theme/`)
| Archivo | Rol |
|---|---|
| `header.php` / `footer.php` | Head, nav (con menú hamburguesa móvil), logo real, footer de marca. Se limpió código muerto (modal de producto, carrito flotante). |
| `functions.php` | `add_theme_support('woocommerce')`, título, thumbnails, menú de nav. |
| `front-page.php` | **Inicio** (`Template Name: Inicio`, autoaplicado a la portada). Hero con foto real + degradado, carrusel de categorías en una fila (con flechas) que enlaza a `/carta/?categoria=slug`. La sección "Bazar & Rincón del Hogar" muestra 2 fotos reales tomadas de `assets/images/decoraciones/` (misma fuente que la página de Decoración) en vez de las imágenes de mockup originales. |
| `template-nosotros.php` | **Sobre Nosotros** — copy oficial de sparlatto.cl, logo real, sin imágenes rotas ni "CMS falso". |
| `template-reservas.php` | **Reservas** — formulario propio (nombre/teléfono/fecha/hora/personas/notas). Validación en cliente: fecha mínima = hoy, hora limitada 10:00–23:30. **No hay backend real de reservas** (no guarda en BD ni en ningún servidor): al enviar el formulario con éxito, el JS abre automáticamente un enlace `wa.me` hacia el WhatsApp del local (+56 9 9885 9205, hardcodeado en el script como `WHATSAPP_LOCAL`) con el mensaje de la reserva pre-redactado (nombre, fecha, hora, comensales); el cliente solo debe presionar "Enviar" dentro de WhatsApp — no es posible un envío 100% silencioso sin WhatsApp Business API. |
| `template-decoracion.php` | **Decoraciones** (`Template Name: Decoraciones`) — galería tipo visor (foto grande + miniaturas para recorrer, con flechas y swipe táctil), sin precios ni descripciones por pieza: son fotos del salón que pueden mostrar varias decoraciones a la vez. El mantenedor real es la carpeta `assets/images/decoraciones/` — cualquier foto `.jpg/.jpeg/.png/.webp` que se agregue ahí aparece automáticamente en la galería (orden alfabético/natural), sin tocar código. |
| `woocommerce/archive-product.php` | **La Carta** — plantilla de archivo de productos de WooCommerce, asignada como página "Tienda" (renombrada a "Carta", slug `/carta`). Lista los productos reales agrupados por categoría, con buscador + slicer de categorías (con conteo en vivo) y soporte para `?categoria=slug` (deep-link desde Inicio). **Carrito de pedido tipo WhatsApp** (no es el carrito de WooCommerce, ese sigue sin usarse para pago): cada plato con precio fijo tiene un botón "+" (uno por tamaño en el caso de las pizzas, con el nombre guardado como "Nombre (Tamaño)"); un botón flotante de carrito (abajo a la derecha, fijo en pantalla) con contador abre un panel lateral (drawer) con el detalle del pedido (nombre, precio, cantidad editable, eliminar, vaciar carrito), selección obligatoria de "Para servir en el local" o "Retiro en el local" (si es "en el local" pide además el número de mesa, obligatorio), una casilla opcional "¿Alguna preferencia en tu comida?" y el total. Al agregar un plato aparece un popup de confirmación que se desliza desde abajo por el lado derecho de la pantalla. El estado del carrito vive en `localStorage` del navegador (nada se guarda en el servidor). El botón "Finalizar Pedido" abre WhatsApp (mismo número del local, +56 9 5790 5804) con el pedido completo pre-redactado, incluyendo el número de mesa (si aplica) y la línea "Preferencias en plato: ..." al final (si el cliente escribió algo). Todo es JS plano + PHP de plantilla, sin dependencias de servidor, por lo que migra igual que Reservas/Cotizaciones sin cambios. |

Todas las plantillas de página (`Inicio`, `Sobre Nosotros`, `Reservas`, `Decoraciones`) tienen `Template Name` para poder asignarse desde el editor de WordPress a cualquier página.

## 4. Datos de la Carta (fuente de verdad)
- Plugin propio **`sparlatto-carta-importer`** (`wp-content/plugins/`), con un CSV (`data/carta-productos.csv`, separado por `;`) que es la **fuente de verdad editable** de toda la carta.
- Página **Herramientas → Importar Carta Sparlatto** (o `wp sparlatto import-carta` por WP-CLI) sincroniza el CSV con WooCommerce: crea/actualiza productos por SKU (nunca duplica), crea categorías y el atributo global `pa_tamano` (para pizzas con 3 tamaños), y guarda nombre/descripción ES-EN en post-meta propio (`_carta_nombre_es`, `_carta_desc_en`, etc.), que es lo que la plantilla de Carta realmente lee.
- **87 productos reales**, verificados uno por uno contra el PDF oficial del restorant, en 9 categorías (Pizzas, Sandwiches, Hamburguesas, Mejores Platos, Agregados, Entradas y Tablas, Entrada de Ensaladas, Postres, Pastelería, Tragos y Licores, Bebidas).

## 5. Estado de las imágenes
- Fotos reales ya cargadas: logo (`assets/images/logosparlatto.png`) y hero de Inicio (`pizzainicial.jpg`).
- Fotos de categorías van en `assets/images/categorias/<slug>.(jpg|jpeg|png|webp)` — el código detecta cualquiera de esas extensiones automáticamente y usa un ícono de relleno mientras no exista el archivo.
- Fotos del Bazar & Decoración van en `assets/images/decoraciones/` (cualquier nombre de archivo, cualquier cantidad) — la galería de esa página las lee dinámicamente escaneando la carpeta; mientras esté vacía, muestra un estado vacío con ícono en vez de fotos falsas.
- **Regla seguida todo el proyecto**: nunca se usan las fotos genéricas de IA del mockup original como si fueran fotos reales del local — donde no había foto real, se usó un ícono, nunca una imagen falsa.

## 6. Puntos críticos para no perder compatibilidad / facilitar la migración
- **Todo es WordPress estándar**: sin esquema de base de datos propio, sin endpoints REST custom, sin rutas dependientes de Docker. El tema y el plugin funcionan igual en cualquier hosting WordPress.
- **Camino de migración más simple**: en el servidor nuevo, instalar WordPress + WooCommerce, copiar `sparlatto-theme/` y `sparlatto-carta-importer/` a sus carpetas, activar ambos, y **volver a correr el importador con el mismo CSV** — reconstruye los 87 productos y categorías desde cero, sin necesitar exportar/importar la base de datos completa.
- Si en cambio se migra por export/import de base de datos completa, hay que recordar dos ajustes que hoy viven como *opciones* en la BD y no en código: (a) la página "Tienda" de WooCommerce debe seguir apuntando a la página "Carta", y (b) el modo **"Coming Soon"** de WooCommerce debe quedar desactivado (causó una falla real donde todo el sitio se veía roto — ya está resuelto en este ambiente, pero es una opción de BD, no de código, así que hay que verificarla en el server nuevo).
- Las 4 asignaciones de plantilla (Inicio es automática; Nosotros/Reservas/Decoración requieren crear la página y elegir la plantilla) deben rehacerse manualmente si se parte de una instalación de WordPress limpia.
- Dependencia de CDNs externos (Tailwind, Google Fonts) — el visitante necesita internet para que cargue el estilo; no afecta el hosting, solo hay que saber que no es un pipeline de assets autocontenido.
