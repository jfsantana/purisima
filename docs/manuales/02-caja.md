# Manual de la Caja

> **¿Para quién es?** Para quien cobra los pedidos y entrega al cliente su tarjeta con código QR.
>
> 🎬 **Video paso a paso:** [02-caja.mp4](videos/02-caja.mp4) (unos 4 minutos, con voz en español de Venezuela).

---

## La idea en tres líneas

1. El cliente te dice qué quiere y **te paga**.
2. Tú armas el pedido en la pantalla, **cobras** y escaneas una **tarjeta nueva sin uso**.
3. Le entregas la tarjeta: ahí queda cargado todo su pedido para retirarlo en los puestos.

> **Regla de oro:** el sistema **no cobra por ti**. Cobra y verifica el dinero *antes* de confirmar el pago.

---

## Lo que necesitas

- Un celular o tablet con internet.
- Tu **usuario** y tu **PIN** (te los da el administrador).
- Tarjetas **nuevas sin uso** (las impresas).
- La primera vez, el celular te pide **permiso para usar la cámara**: toca **Permitir**.

---

## 1. Entrar al sistema

1. Abre el sistema en el navegador del celular.
2. Escribe tu **usuario**.
3. Toca la opción **PIN** y marca tu clave en el teclado de la pantalla.
4. Toca **Entrar**.

<p align="center"><img src="img/02-caja-entrar.png" width="260" alt="Entrada con el teclado de PIN"><br><em>Entrada con PIN.</em></p>

---

## 2. Conoce la pantalla

Arriba ves el nombre del evento, tu nombre y la **tasa del día** (cuántos bolívares vale un dólar). Si la tasa no es la correcta, **avisa al administrador**.

Hay dos pestañas: **Vender** y **Buscar tarjeta**.

<p align="center"><img src="img/02-caja-inicio.png" width="260" alt="Pantalla principal de la caja"><br><em>Pantalla de la caja.</em></p>

---

## 3. Arma el pedido

1. **Elige el tipo de producto** tocando una categoría (Comidas, Bebidas…). *Todas* muestra todo.
2. También puedes **escribir el nombre** en *Buscar producto*.
3. Toca **+** para agregar un producto y **−** para quitarlo. Cada producto muestra su precio en **dólares** y en **bolívares**.
4. Puedes cambiar de categoría cuantas veces quieras: lo que elegiste se queda guardado. El número que aparece en cada categoría es cuántos productos llevas ahí.

<p align="center">
<img src="img/02-caja-categorias.png" width="200" alt="Filtrar por categoría">
<img src="img/02-caja-productos.png" width="200" alt="Productos agregados al pedido">
<img src="img/02-caja-bebidas.png" width="200" alt="Productos de otra categoría">
</p>

Abajo siempre está el **TOTAL A PAGAR** en dólares y bolívares. Díselo al cliente. Si quieres empezar de nuevo, toca **Vaciar**.

<p align="center"><img src="img/02-caja-total.png" width="260" alt="Total a pagar"><br><em>El total siempre está a la vista.</em></p>

---

## 4. Cobra el pedido

1. Cuando el cliente te pague, toca **Cobrar y Asignar Tarjeta**.
2. Escribe el **nombre del cliente**. Es **obligatorio** si la tarjeta es nueva sin uso.
3. Elige **cómo pagó**: Efectivo, Divisas, Pago móvil o Punto de venta.
4. Si quieres, anota la **referencia** (por ejemplo, los últimos 4 dígitos del pago móvil).

<p align="center">
<img src="img/02-caja-cobro.png" width="260" alt="Ventana de cobro con el total">
<img src="img/02-caja-pago.png" width="260" alt="Nombre, forma de pago y referencia">
</p>

---

## 5. Escanea la tarjeta

1. Toca **Confirmar Pago y Escanear QR**.
2. Se abre la cámara. Toma una tarjeta **nueva sin uso** y apunta al código QR. El sistema lo lee solo.
3. Aparece un **mensaje verde** con el código de la tarjeta. **Entrégale esa tarjeta al cliente.**

<p align="center"><img src="img/02-caja-exito.png" width="260" alt="Mensaje verde de pago confirmado"><br><em>Pedido cargado en la tarjeta.</em></p>

**Si la cámara no funciona:** escribe a mano el código de 6 letras y números que está en la tarjeta (o pega la dirección del QR) y toca el botón. El sistema nunca cobra dos veces aunque toques dos veces.

---

## 6. Si el cliente compra más (recarga)

El cliente **no necesita otra tarjeta**.

1. Toca **Siguiente cliente**.
2. Arma el nuevo pedido y cóbralo.
3. Escanea **la misma tarjeta** del cliente.
4. El sistema **suma** lo nuevo a lo que ya tenía y muestra *Recarga de…* con su nombre. No hace falta escribir el nombre otra vez.

<p align="center"><img src="img/02-caja-recarga.png" width="260" alt="Mensaje de recarga"><br><em>Recarga de una tarjeta que ya tenía pedido.</em></p>

> **Cuidado:** si escribes un nombre distinto al de la tarjeta, el sistema te pregunta si estás seguro. Confirma solo si de verdad es la tarjeta de ese cliente, para no cargarle el pedido a otra persona.

---

## 7. Si el cliente perdió su tarjeta

1. Toca la pestaña **Buscar tarjeta**.
2. Escribe el nombre del cliente y toca **Buscar**.
3. Aparecen sus tarjetas con lo que le **falta retirar**.
4. Toca **Mostrar QR** para que el cliente lo fotografíe, o dile su **código de 6 letras y números**: sirve para escribirlo en los puestos.

<p align="center">
<img src="img/02-caja-buscar.png" width="260" alt="Resultados de la búsqueda">
<img src="img/02-caja-qr.png" width="260" alt="QR de la tarjeta encontrada">
</p>

---

## Mensajes que puedes ver

| Mensaje | Qué significa | Qué hacer |
|---|---|---|
| *Escribe el nombre del cliente: esta tarjeta es nueva sin uso.* | Falta el nombre. | Escríbelo y confirma de nuevo. |
| *Esta tarjeta ya está a nombre de…* | Escribiste otro nombre. | Confirma solo si es la tarjeta de ese cliente. |
| *Esta tarjeta fue anulada…* | No se puede usar. | Toma otra tarjeta. |
| *No existe una tarjeta con ese código.* | El código está mal escrito. | Revísalo o usa otra tarjeta. |
| *Cambiaron los precios o la tasa…* | El administrador los modificó mientras cobrabas. | Revisa el nuevo total antes de cobrar. |
| *No pudimos confirmar si quedó registrado…* | Se cayó la conexión. | Toca **Reintentar**: **no se cobra dos veces**. |
| *El evento ya finalizó* | El evento venció. | No se puede vender. Avisa al administrador. |

---

## Recuerda

- **Nunca** cargues un pedido que no hayas cobrado.
- Una tarjeta es de **una persona**: no cargues pedidos de distintos clientes en la misma.
- Al terminar tu turno, toca el botón de **salir** (arriba a la derecha).
- Ante cualquier duda, llama al administrador.
