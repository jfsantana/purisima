// Confirmación para formularios sensibles (p. ej. cerrar sesión con un toque accidental).
document.addEventListener('submit', (evento) => {
    const mensaje = evento.target.dataset.confirmar;

    if (mensaje && !window.confirm(mensaje)) {
        evento.preventDefault();
    }
});

// Si un logo no carga, se muestran las iniciales de la empresa.
document.querySelectorAll('img[data-logo]').forEach((imagen) => {
    const mostrarIniciales = () => {
        imagen.hidden = true;
        imagen.nextElementSibling.hidden = false;
    };

    imagen.addEventListener('error', mostrarIniciales);

    if (imagen.complete && imagen.naturalWidth === 0) {
        mostrarIniciales();
    }
});

// Pantalla de acceso: modo contraseña o PIN con teclado numérico grande.
const acceso = document.querySelector('[data-acceso]');

if (acceso) {
    const campo = acceso.querySelector('[data-clave]');
    const modos = acceso.querySelector('[data-modos]');
    const teclado = acceso.querySelector('[data-teclado]');
    const ver = acceso.querySelector('[data-ver-clave]');
    const botonesModo = modos.querySelectorAll('[data-modo]');
    const PREFERENCIA = 'modo-acceso';

    const leerPreferencia = () => {
        try {
            return window.localStorage.getItem(PREFERENCIA);
        } catch {
            return null;
        }
    };

    const aplicarModo = (modo) => {
        const esPin = modo === 'pin';

        teclado.hidden = !esPin;
        // En modo PIN se usa el teclado en pantalla y se evita abrir también el del teléfono.
        campo.setAttribute('inputmode', esPin ? 'none' : 'text');
        botonesModo.forEach((boton) => boton.setAttribute('aria-pressed', String(boton.dataset.modo === modo)));

        try {
            window.localStorage.setItem(PREFERENCIA, modo);
        } catch {
            // Navegación privada: simplemente no se recuerda la preferencia.
        }
    };

    botonesModo.forEach((boton) => boton.addEventListener('click', () => {
        campo.value = '';
        aplicarModo(boton.dataset.modo);
    }));

    teclado.addEventListener('click', (evento) => {
        const tecla = evento.target.closest('[data-tecla]')?.dataset.tecla;

        if (tecla === undefined) {
            return;
        }

        if (tecla === 'limpiar') {
            campo.value = '';
        } else if (tecla === 'borrar') {
            campo.value = campo.value.slice(0, -1);
        } else {
            campo.value += tecla;
        }
    });

    ver.addEventListener('click', () => {
        const mostrar = campo.type === 'password';

        campo.type = mostrar ? 'text' : 'password';
        ver.setAttribute('aria-pressed', String(mostrar));
        ver.textContent = mostrar ? 'Ocultar' : 'Ver';
    });

    modos.hidden = false;
    ver.hidden = false;
    aplicarModo(leerPreferencia() === 'pin' ? 'pin' : 'clave');
}
