# SPEC.md — Especificación Funcional y Técnica (`eventopurisima`)

## 1. Objetivo del Sistema
Administrar la venta y entrega de productos en eventos comunitarios (bazares, tómbolas, verbenas) mediante **tarjetas físicas preimpresas con código QR**, eliminando el uso de impresoras térmicas y talonarios de papel.

El sistema es **Multiempresa** (múltiples iglesias u organizaciones) y **Multievento** (múltiples eventos por iglesia conservando historial y cierres de caja).

---

## 2. Roles y Matriz de Permisos

| Rol (`users.rol`) | Alcance | Permisos Principales |
| :--- | :--- | :--- |
| **`superadmin`** | Global | Crear/editar empresas (iglesias), gestionar administradores globales y supervisar todos los eventos. |
| **`admin`** | Su `empresa_id` | Editar datos/logo de su iglesia, crear/activar eventos, gestionar puestos, productos, usuarios de staff, generar/imprimir lotes QR y consultar/exportar el dashboard de cierre. |
| **`caja`** | Evento activo de su empresa | Usar el POS, activar tarjetas `virgen`, recargar tarjetas `activa`, registrar pagos y buscar tarjetas perdidas por `nombre_cliente`. No puede descontar entregas. |
| **`puesto`** | Su `puesto_id` en el evento activo | Escanear tarjetas y descontar entregas **únicamente** de los productos asignados a su `puesto_id`. No puede cobrar, recargar ni ver cierres de caja. `admin` y `superadmin` también pueden despachar, eligiendo el puesto. |
| **Cliente (Público)** | Sin login | Acceder vía `GET /t/{codigo}` al escanear su QR para consultar el estado de su pedido en tiempo real (solo lectura). |

---

## 3. Flujos Operativos y Reglas de Negocio

### 3.1. Pre-evento (Administración e Impresión)
1. El `admin` configura la empresa (incluyendo carga de logo en `storage/app/public/logos`) y marca un evento como `activo = true`. Opcionalmente fija su `fecha_vencimiento` (ver §3.6).
2. Configura los **Puestos** (ej. *Puesto 1 - Comida*, *Puesto 2 - Tómbola*, *Puesto 3 - Bebidas*) y los **Productos** (cada producto pertenece obligatoriamente a un `puesto_id`).
   - Cada producto puede tener una **categoría** (Comidas, Bebidas, Artículos religiosos…). El `admin` las crea y ordena en *Productos → Categorías*; no se elimina una categoría con productos. El listado de productos se pagina y se filtra por categoría y nombre.
3. Genera lotes de `N` tarjetas QR en estado `virgen`.
   - **Formato de código:** 6 caracteres alfanuméricos en mayúsculas sin caracteres ambiguos (excluir `0`, `O`, `1`, `I`, `L`).
   - **Contenido del QR:** URL pública `https://{dominio}/t/{codigo}`.
   - **Impresión:** Grilla optimizada en `@media print` para hoja tamaño Carta (10 tarjetas horizontales por hoja), en blanco y negro y sin logo, mostrando nombre de la empresa, nombre del evento, QR, código legible y `mensaje_ticket`.

### 3.2. Caja / Punto de Venta (`rol: caja`)
> **Sin integración de pagos:** la aplicación **NO** se conecta a ninguna pasarela de pagos ni a terminales de punto de venta bancario. El cobro se gestiona y verifica **manualmente, por fuera del sistema**; la aplicación solo registra lo que el cajero confirma. `metodo_pago` y `referencia` son datos informativos para el cierre de caja (`punto` indica que se cobró en un terminal externo).

1. El cajero arma el carrito tocando los productos activos (de puestos activos) del evento activo. Precios y total se muestran **siempre en dólares ($) y en bolívares (Bs.)** según `eventos.tasa_cambio`, con la tasa aplicada a la vista.
   - La caja filtra por **categoría** y luego por nombre (sin distinguir tildes). Los productos sin categoría aparecen en «Otros»; el pedido y el total incluyen también lo que el filtro oculta.
2. Ingresa el `nombre_cliente` y selecciona el `metodo_pago` (`efectivo`, `divisas`, `pago_movil`, `punto`) más `referencia` opcional.
3. Escanea el QR de la tarjeta con la cámara (`html5-qrcode`) o ingresa el código manual de 6 caracteres.
4. Cobra y verifica el pago por fuera del sistema y presiona un único botón de confirmación (ej. **"Confirmar Pago y Activar Tarjeta"**). Con esa acción el sistema registra el pago como completado y vincula el QR al pedido. **Antes de la confirmación no se guarda nada** y no existen pagos pendientes: cada registro en `pagos` es un pago ya confirmado por el cajero.
5. **Regla de Activación (tarjeta `virgen`):**
   - Cambia `estado` a `activa`, guarda `nombre_cliente`, `activado_por` y `activado_en`.
   - Inserta los ítems en `venta_items` (`cantidad_retirada = 0`) y el pago en `pagos`.
6. **Regla de Recarga (tarjeta `activa` o `completada`):**
   - Si el cliente ya tiene tarjeta y compra más productos, se permite escanear la misma tarjeta.
   - Si el producto ya existe en `venta_items`, suma la nueva cantidad a `cantidad_comprada`. Si no existe, inserta el nuevo ítem.
   - Si la tarjeta estaba `completada`, vuelve automáticamente a `activa`.
   - Registra el nuevo pago en `pagos`.
7. **Tarjetas `anulada`:** No se pueden activar ni recargar; el sistema muestra error claro.
8. **Evento vencido:** Antes de activar o recargar se comprueba el evento de la tarjeta. Si está vencido se rechaza con *"Esta tarjeta pertenece a un evento vencido y ya no es válida."* sin guardar nada (§3.6). Si el evento activo está vencido, la pantalla de caja queda bloqueada.
9. **Salvaguardas del cobro:**
   - Cada confirmación lleva un identificador (`pagos.operacion`, único): reenviarla no genera un segundo pago.
   - Si el total o la tasa que vio el cajero ya no coinciden con los vigentes, no se registra y se le muestra el nuevo total.
   - En una recarga, si se escribe un nombre distinto al de la tarjeta, se pide confirmación. La tarjeta conserva su nombre original.
   - Si un producto se recompra a otro precio, `precio_unitario` guarda el promedio ponderado.

### 3.3. Consulta Pública del Cliente (`GET /t/{codigo}`)
- Si el evento de la tarjeta está **vencido** (cualquiera sea su estado): muestra **"Código no válido / Evento finalizado"**, sin comprador, productos ni opciones de retiro (§3.6).
- Si la tarjeta está `virgen`: muestra pantalla amigable indicando *"Tarjeta lista para activarse en caja"*.
- Si está `activa` o `completada`: muestra logo de la iglesia, nombre del evento, `nombre_cliente`, barra de progreso (`Retirado X de Y`), lista de productos agrupados o etiquetados con su **Puesto de retiro** y estado (`Pendiente` / `Retirado`).
- Pie de página obligatorio: *"Si pierdes tu tarjeta, acércate a la caja y di tu nombre"*.

### 3.4. Despacho en Puestos (`rol: puesto`)
1. El voluntario escanea el QR del cliente o escribe el código de 6 caracteres.
   - Si el evento de la tarjeta está vencido, la consulta y la entrega se rechazan con *"Esta tarjeta pertenece a un evento vencido y ya no es válida."*, sin devolver ítems (§3.6).
2. El sistema separa los ítems de la tarjeta en dos bloques:
   - **Bloque superior (Accionable):** Ítems donde `producto.puesto_id == auth()->user()->puesto_id` y `cantidad_retirada < cantidad_comprada`.
   - **Bloque inferior (Solo lectura / Gris):** Ítems de otros puestos o ya completados.
3. El voluntario puede descontar con un botón de **"Entregar todo"** (1 toque) o ajustar cantidad parcial (`- 1 +`).
4. Al confirmar entrega:
   - Incrementa `venta_items.cantidad_retirada`.
   - Inserta registro de auditoría en `entregas_log`.
   - Verifica si quedan ítems pendientes en **toda** la tarjeta (incluyendo otros puestos):
     - **Si quedan pendientes:** mantiene `estado = 'activa'` y muestra alerta destacada: *"✅ Entregado. Devuelve la tarjeta al cliente (le faltan retiros en otros puestos)"*.
     - **Si no queda nada pendiente:** cambia `tarjetas.estado = 'completada'` y muestra: *"🎉 Pedido 100% completado. La tarjeta quedó vacía"*.
5. **Salvaguardas de la entrega:**
   - Las tarjetas `virgen` (aún sin activar) y `anulada` no se pueden consultar para entregar.
   - El puesto de un voluntario es siempre el de su usuario; el que envíe el navegador solo se usa para `admin`/`superadmin`.
   - Cada confirmación lleva un identificador (`entregas_log.operacion`, único): un doble toque o un reintento no descuenta dos veces.

### 3.5. Recuperación de Tarjeta Perdida
- En Caja o Admin, al buscar por `nombre_cliente` (búsqueda parcial insensible a mayúsculas/acentos), se listan las tarjetas activas del evento con su código y un botón para mostrar el QR en pantalla o consultar los ítems pendientes.

### 3.6. Vencimiento de Eventos (antifraude)
- `eventos.fecha_vencimiento` es opcional. Sin valor, el evento no caduca. No puede ser anterior a `fecha_evento`.
- Un evento está vencido cuando `now()` es posterior a `fecha_vencimiento` (`Evento::estaVencido()`), en la zona horaria de la aplicación (`America/Caracas`). La regla aplica aunque el evento siga marcado como `activo`.
- **Caja** (activar/recargar) y **Puestos** (consultar/entregar) DEBEN rechazar cualquier tarjeta de un evento vencido (`estaVencido() === true`) con el error: *"Esta tarjeta pertenece a un evento vencido y ya no es válida."* (`Evento::MENSAJE_VENCIDO`).
- La validación es obligatoria en el servidor, antes de escribir y dentro de la misma transacción.
- El listado de eventos del panel muestra el distintivo **"Vencido"**.

### 3.7. Cierre y Reportes (`/admin/dashboard`)
- Cifras del **evento activo**; siguen disponibles aunque el evento esté vencido.
- KPIs: total recaudado, tarjetas por estado y unidades vendidas / entregadas / pendientes.
- Desgloses: por método de pago, por cajero y por puesto y producto.
- Los montos se registran en dólares; el equivalente en Bs. usa la `tasa_cambio` **actual** del evento.
- Las unidades de tarjetas `anulada` no cuentan; sus pagos sí (es dinero recibido).
- Exportación CSV (UTF-8 con BOM, separador `;`, coma decimal): resumen, ventas por puesto y producto, métodos, cajeros y detalle de pagos.

---

## 4. Validaciones Críticas y Concurrencia
- **Transacciones obligatorias:** Toda operación de escritura en Caja (activar/recargar) y en Puesto (entregar) debe ejecutarse dentro de `DB::transaction()` usando `lockForUpdate()` sobre `tarjetas` y `venta_items`.
- **Evento vencido:** Ninguna operación de Caja o Puesto puede aceptar una tarjeta de un evento vencido (§3.6).
- **Validación de stock de entrega:** Nunca permitir que `cantidad_retirada` supere `cantidad_comprada`.
- **Validación de pertenencia:** Verificar siempre en backend que el `puesto_id` del producto coincida con el `puesto_id` del usuario autenticado antes de descontar.
- **Aislamiento multiempresa:** Ninguna consulta puede mezclar datos entre diferentes `empresa_id` o eventos inactivos.

---

## 5. Esquema de Base de Datos (`eventopurisima`)
- **Motor:** InnoDB | **Charset:** `utf8mb4` | **Collation:** `utf8mb4_unicode_ci`

### Tablas y Relaciones
1. **`empresas`**: `id (PK)`, `nombre`, `slug (UNIQUE)`, `logo_url`, `color_primario`, `color_secundario`, `mensaje_ticket`, `activo`, `timestamps`.
2. **`eventos`**: `id (PK)`, `empresa_id (FK -> empresas.id)`, `nombre`, `fecha_evento`, `fecha_vencimiento (datetime nullable)`, `tasa_cambio`, `activo`, `timestamps`.
3. **`puestos`**: `id (PK)`, `evento_id (FK -> eventos.id)`, `nombre`, `ubicacion`, `activo`, `timestamps`.
4. **`users`** *(nativa de Laravel extendida)*: `id (PK)`, `empresa_id (FK nullable -> empresas.id)`, `name`, `usuario (UNIQUE)`, `email (nullable)`, `password`, `rol (ENUM: superadmin, admin, caja, puesto)`, `puesto_id (FK nullable -> puestos.id)`, `activo`, `timestamps`.
5. **`productos`**: `id (PK)`, `evento_id (FK -> eventos.id)`, `puesto_id (FK -> puestos.id)`, `categoria_id (FK nullable -> categorias.id)`, `nombre`, `precio`, `activo`, `timestamps`.
   - **`categorias`**: `id (PK)`, `empresa_id (FK -> empresas.id)`, `nombre`, `orden`, `UNIQUE(empresa_id, nombre)`, `timestamps`.
6. **`tarjetas`**: `codigo (PK varchar 10)`, `evento_id (FK -> eventos.id)`, `estado (ENUM: virgen, activa, completada, anulada)`, `nombre_cliente (INDEX)`, `activado_por (FK nullable -> users.id)`, `activado_en`, `timestamps`.
7. **`venta_items`**: `id (PK)`, `tarjeta_codigo (FK -> tarjetas.codigo)`, `producto_id (FK -> productos.id)`, `cantidad_comprada`, `cantidad_retirada`, `precio_unitario`, `UNIQUE(tarjeta_codigo, producto_id)`, `timestamps`.
8. **`pagos`**: `id (PK)`, `tarjeta_codigo (FK -> tarjetas.codigo)`, `usuario_id (FK -> users.id)`, `monto`, `metodo_pago (ENUM: efectivo, divisas, pago_movil, punto)`, `referencia`, `operacion (uuid, UNIQUE, nullable)`, `timestamps`. `monto` en dólares.
9. **`entregas_log`**: `id (PK)`, `venta_item_id (FK -> venta_items.id)`, `usuario_id (FK -> users.id)`, `cantidad_entregada`, `operacion (uuid, UNIQUE, nullable)`, `timestamps`.

---

## 6. Mapa de Rutas Principales

| Ruta | Método | Acceso | Descripción |
| :--- | :--- | :--- | :--- |
| `/t/{codigo}` | `GET` | Público | Vista del cliente con estado de su pedido |
| `/login` | `GET/POST` | Público | Inicio de sesión por usuario y PIN/clave |
| `/logout` | `POST` | Auth | Cierre de sesión |
| `/caja` | `GET` | `caja`, `admin` | Interfaz POS táctil |
| `/caja/procesar` | `POST` | `caja`, `admin` | Activar o recargar tarjeta y registrar pago |
| `/caja/buscar` | `GET` | `caja`, `admin` | Buscar tarjetas perdidas por nombre (JSON) |
| `/caja/catalogo` | `GET` | `caja`, `admin` | Productos, precios y tasa vigentes (JSON) |
| `/puesto` | `GET` | `puesto`, `admin`, `superadmin` | Escáner de despacho del puesto |
| `/puesto/consultar/{codigo}` | `GET` | `puesto`, `admin`, `superadmin` | Devuelve JSON con ítems de la tarjeta |
| `/puesto/entregar` | `POST` | `puesto`, `admin`, `superadmin` | Descuenta ítems y registra `entregas_log` |
| `/admin/dashboard` | `GET` | `admin`, `superadmin` | KPIs de cierre de caja y entregas |
| `/admin/dashboard/exportar` | `GET` | `admin`, `superadmin` | Exportación CSV del cierre |
| `/admin/empresas` | `RESOURCE` | `admin`, `superadmin` | Configuración de iglesia y subida de logo |
| `/admin/eventos` | `RESOURCE` | `admin`, `superadmin` | Gestión de eventos |
| `/admin/puestos` | `RESOURCE` | `admin`, `superadmin` | Gestión de puestos |
| `/admin/productos` | `RESOURCE` | `admin`, `superadmin` | Gestión de productos |
| `/admin/categorias` | `RESOURCE` | `admin`, `superadmin` | Categorías de producto (crear, ordenar, renombrar) |
| `/admin/usuarios` | `RESOURCE` | `admin`, `superadmin` | Gestión de staff y roles |
| `/admin/tarjetas/generar` | `POST` | `admin`, `superadmin` | Genera lote de N tarjetas vírgenes |
| `/admin/tarjetas/imprimir` | `GET` | `admin`, `superadmin` | Vista imprimible `@media print` |