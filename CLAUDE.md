# CLAUDE.md — Sistema de Tickets QR para Eventos Parroquiales (`eventopurisima`)

## 1. Contexto del Proyecto
Sistema web de puntos de venta y control de entregas mediante tarjetas físicas preimpresas con código QR (sin impresora térmica) para bazares, tómbolas y verbenas parroquiales.
- **Cliente inicial:** Parroquia La Purísima (Bazar Navideño / Domingo Familiar).
- **Subdominio de producción:** `purisima.venecode.com` (HTTPS obligatorio para uso de cámara).
- **Alcance:** Arquitectura **Multiempresa (Multi-iglesia)** y **Multievento** para reutilizar la plataforma en futuras actividades sin perder historial ni cierres de caja.

---

## 2. Stack Tecnológico
- **Backend:** Laravel 13 (PHP 8.3+) con arquitectura MVC estándar y Eloquent ORM.
- **Base de Datos:** MySQL — Base de datos: `eventopurisima` | Collation: `utf8mb4_unicode_ci` (compatibilidad garantizada entre MySQL 8 local y MariaDB/MySQL en hosting).
- **Frontend:** Blade + Tailwind CSS + JavaScript vanilla / Alpine.js.
- **Librerías QR (CDN o NPM):**
  - `html5-qrcode` para escaneo con cámara trasera en móviles/tablets.
  - `qrcode.js` para generación de lotes de tarjetas imprimibles.

---

## 3. Reglas de Negocio y Flujo Operativo
1. **Tarjetas vírgenes preimpresas:** Antes del evento, el administrador genera lotes de N códigos alfanuméricos únicos de 6 caracteres (evitar caracteres confusos como `0/O`, `1/I/L`) en estado `virgen`. Se imprimen en hojas tamaño Carta (10 por hoja), en blanco y negro y **sin logo**, con el nombre de la parroquia, nombre del evento, QR apuntando a `https://{dominio}/t/{codigo}` y el código legible.
2. **Activación y Recarga en Caja (`rol: caja`):**
   - El cliente pide sus productos (ej. 2 tortas + 1 refresco) y paga.
   - El cajero selecciona los productos en el POS, ingresa el **nombre del cliente**, selecciona el método de pago y escanea una tarjeta `virgen` (o escribe el código manual).
   - La tarjeta pasa a estado `activa`, se guardan los ítems en `venta_items` y el pago en `pagos`.
   - **Recarga:** Si el cliente ya tiene una tarjeta `activa` y compra más cosas, el cajero puede escanear esa misma tarjeta para sumar las nuevas cantidades y registrar el nuevo pago.
   - **Tarjetas perdidas:** La caja tiene un buscador por `nombre_cliente` para ubicar el código/QR de un comprador que haya extraviado su cartón.
3. **Consulta Pública del Cliente (`/t/{codigo}`, sin login):**
   - Cualquier cliente escanea su QR con la cámara normal de su celular.
   - Muestra el logo de la iglesia, nombre del evento, nombre del comprador, barra de progreso (`Retirado X de Y`), lista de productos indicando en qué **Puesto** se retira cada uno, y aviso de respaldo: *"Si pierdes tu tarjeta, acércate a la caja y di tu nombre"*.
4. **Despacho en Puestos (`rol: puesto`):**
   - Cada voluntario inicia sesión con un usuario vinculado a un `puesto_id` específico (ej. *Puesto 1 - Tortas*).
   - Al escanear una tarjeta (o escribir el código manual), el sistema muestra **arriba y accionables SOLO los ítems pendientes de SU puesto**, y abajo en gris (bloqueados, solo lectura) los ítems de otros puestos.
   - Permite entrega total en 1 toque o entrega parcial (`- 1 +`).
   - Tras descontar, muestra un aviso muy claro:
     - Si faltan ítems en otros puestos: **"✅ Entregado. Devuelve la tarjeta al cliente (aún le faltan retiros en otros puestos)"**.
     - Si ya no queda nada pendiente en toda la tarjeta: pasa la tarjeta a `completada` y muestra **"🎉 Pedido 100% completado"**.
5. **Vencimiento del evento (antifraude con tarjetas sobrantes):** El administrador puede fijar `fecha_vencimiento` (fecha y hora). Pasado ese momento, todas las tarjetas del evento son inválidas: no se activan, recargan ni canjean, y la vista pública muestra **"Código no válido / Evento finalizado"**. Ver la regla obligatoria en la sección 6.

---

## 4. Roles y Permisos (`users.rol`)
- `superadmin`: Gestión global de todas las empresas/iglesias y configuraciones.
- `admin`: Gestión de su empresa (logo, colores, frase), eventos, puestos, productos, staff, generación de lotes QR y dashboard de cierre de caja.
- `caja`: Acceso exclusivo al POS, activación/recarga de tarjetas, registro de pagos y buscador de clientes por nombre.
- `puesto`: Acceso exclusivo al escáner de despacho restringido a su `puesto_id`. `admin` y `superadmin` también pueden entrar a `/puesto` eligiendo qué puesto del evento activo operar.
- **Público (sin autenticación):** Solo ruta `GET /t/{codigo}`.

---

## 5. Esquema de Base de Datos (`eventopurisima`)
- `empresas`: `id`, `nombre`, `slug` (unique), `logo_url`, `color_primario`, `color_secundario`, `mensaje_ticket`, `activo`, timestamps.
- `eventos`: `id`, `empresa_id` (FK), `nombre`, `fecha_evento`, `fecha_vencimiento` (datetime nullable), `tasa_cambio` (decimal 10,2), `activo`, timestamps.
- `puestos`: `id`, `evento_id` (FK), `nombre`, `ubicacion`, `activo`, timestamps.
- `users`: tabla nativa de Laravel + `empresa_id` (FK nullable), `usuario` (unique), `email` (opcional), `rol` (`superadmin`, `admin`, `caja`, `puesto`), `puesto_id` (FK nullable), `activo`.
- `categorias`: `id`, `empresa_id` (FK), `nombre` (único por empresa), `orden`, timestamps. Tipos de producto administrables; sirven para todos los eventos de la empresa.
- `productos`: `id`, `evento_id` (FK), `puesto_id` (FK), `categoria_id` (FK nullable), `nombre`, `precio`, `activo`, timestamps. La categoría es para filtrar (panel y caja); el puesto indica dónde se retira.
- `tarjetas`: `codigo` (PK varchar 10), `evento_id` (FK), `estado` (`virgen`, `activa`, `completada`, `anulada`), `nombre_cliente`, `activado_por` (FK users), `activado_en`, timestamps.
- `venta_items`: `id`, `tarjeta_codigo` (FK), `producto_id` (FK), `cantidad_comprada`, `cantidad_retirada` (default 0), `precio_unitario`, unique(`tarjeta_codigo`, `producto_id`), timestamps.
- `pagos`: `id`, `tarjeta_codigo` (FK), `usuario_id` (FK), `monto`, `metodo_pago` (`efectivo`, `divisas`, `pago_movil`, `punto`), `referencia`, `operacion` (uuid único: evita registrar dos veces el mismo cobro), timestamps. `monto` se guarda en dólares ($).
- `entregas_log`: `id`, `venta_item_id` (FK), `usuario_id` (FK), `cantidad_entregada`, `operacion` (uuid único: evita descontar dos veces la misma entrega), timestamps.

---

## 6. Reglas Técnicas y de Seguridad Obligatorias
1. **Concurrencia:** Toda activación/recarga en caja y toda entrega en puesto DEBE ejecutarse dentro de `DB::transaction()` utilizando `lockForUpdate()` sobre `tarjetas` y `venta_items` para evitar dobles cobros o dobles entregas por clics repetidos o escaneos simultáneos.
2. **Aislamiento:** Ningún usuario (`admin`, `caja`, `puesto`) puede ver ni modificar registros fuera de su `empresa_id` o del evento activo.
3. **Subida de Logos:** Al subir el logo de la empresa, validar formato (`jpg`, `png`, `webp`) y peso máximo (2MB), guardar en `storage/app/public/logos` (con `php artisan storage:link`) y renderizarlo dinámicamente en:
   - Header del layout principal.
   - Pantalla de Login.
   - Vista pública del cliente (`/t/{codigo}`).
   - **Excepción:** las tarjetas QR imprimibles NO llevan logo ni colores (solo blanco y negro).
4. **Respaldo sin cámara:** Toda pantalla con escáner QR (`caja` y `puesto`) DEBE incluir un campo de texto para ingresar manualmente el código de 6 caracteres.
5. **Eventos vencidos (obligatorio en Fases 5 y 6):** Tanto **Caja** (activar y recargar) como **Puestos** (consultar y entregar) DEBEN rechazar cualquier tarjeta cuyo evento esté vencido (`$tarjeta->evento->estaVencido() === true`) devolviendo el error: *"Esta tarjeta pertenece a un evento vencido y ya no es válida."*
   - Usar la constante `Evento::MENSAJE_VENCIDO`; no escribir el texto de nuevo.
   - Validar siempre en el servidor, sobre el evento **de la tarjeta**, antes de cualquier escritura y dentro de la misma `DB::transaction()`. Ocultar botones en pantalla no basta.
   - La consulta del puesto responde con ese error sin devolver ítems.
6. **Zona horaria:** la aplicación trabaja en `America/Caracas` (variable `APP_TIMEZONE`). El vencimiento se escribe y se compara en esa hora local.

---

## 7. Lineamientos de Diseño UI/UX (OBLIGATORIOS)
- **100% Responsive (Mobile-First):** Diseñado prioritariamente para celulares y tablets.
- **Estética:** Fresca, alegre, cálida y comunitaria (evento parroquial). Bordes redondeados, buena jerarquía visual, alto contraste para legibilidad bajo luz solar directa.
- **Táctil:** Botones grandes (`min-h-[48px]`) en caja y puestos para operar rápido con el pulgar.
- **Sin scroll horizontal:** En móviles, las tablas administrativas deben renderizarse como tarjetas (cards) limpias.
- **Impresión:** La vista de lotes QR debe usar `@media print` limpio, sin menús ni encabezados del navegador, optimizado para hoja Carta (10-12 tarjetas por hoja con líneas guía de corte).
- **Lenguaje (es un sistema para una iglesia):** En la interfaz el estado `virgen` se muestra SIEMPRE como **"Nueva sin uso"** (plural: **"Nuevas sin uso"**). Las palabras "virgen" y "vírgenes" no pueden aparecer en ningún texto visible (vistas, mensajes, badges, botones, títulos, alertas JS, consola ni códigos de ejemplo). El valor `virgen` se conserva en la base de datos y en la lógica interna; para mostrar un estado usar `Tarjeta::etiquetaEstado()`.

---

## 8. Plan de Implementación por Fases
Trabajar estrictamente una fase a la vez y validar antes de avanzar:
- [x] **Fase 1:** Migraciones, Modelos Eloquent con relaciones y Seeder inicial (`Parroquia La Purísima`, evento activo, puestos, productos y usuarios de prueba).
- [x] **Fase 2:** Layout responsive alegre con branding/logo dinámico, Login (usuario + PIN/contraseña) y Middleware de roles.
- [x] **Fase 3:** Panel Admin (CRUD Empresas con subida de logo, Eventos, Puestos, Productos y Staff).
- [x] **Fase 4:** Generador de lotes QR imprimibles (`@media print`) y Vista pública `/t/{codigo}`.
- [x] **Fase 5:** Módulo de Caja (POS táctil, escáner `html5-qrcode`, recargas, pagos y buscador por nombre).
- [x] **Fase 6:** Módulo de Despacho en Puestos (escáner + descuento parcial/total + aviso de devolución) y Dashboard de Cierre (KPIs + exportar CSV).

---

## 9. Convenciones de Trabajo para Claude
- Todo texto visible para el usuario (labels, botones, alertas, validaciones) debe estar en **español**.
- No instalar paquetes pesados innecesarios si Laravel nativo o Tailwind lo resuelven limpiamente.
- Después de crear migraciones o cambios estructurales, verificar sintaxis y ejecutar `php artisan migrate` / `php artisan db:seed` cuando corresponda.
- Al finalizar cada fase, actualizar el checklist de la sección 8 de este archivo.
- **Manuales de usuario** en `docs/manuales/` (uno por rol: administrador, caja, puesto y cliente, con PDF y video). Si cambian pantallas, textos o flujos de un rol, actualizar su manual (y avisar que el video queda desactualizado).
