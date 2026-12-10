/* =========================================================================
   Matricula EJ Asistida - JavaScript de apoyo
   Mejora la experiencia, pero NUNCA reemplaza la validacion del servidor.
   ========================================================================= */
(function () {
    'use strict';

    /* ---------- Menu responsive ---------- */
    document.querySelectorAll('[data-menu]').forEach(function (boton) {
        boton.addEventListener('click', function () {
            var menu = document.getElementById(boton.getAttribute('aria-controls'));
            if (!menu) { return; }
            var abierto = menu.classList.toggle('menu-abierto');
            boton.setAttribute('aria-expanded', abierto ? 'true' : 'false');
        });
    });

    /* ---------- Slider automatico de portada ---------- */
    var slides = document.querySelectorAll('.portada-slide');
    var indicadores = document.querySelectorAll('.portada-indicadores .indicador');
    if (slides.length > 1) {
        var indiceActual = 0;
        var temporizador = null;

        var mostrarSlide = function (nuevoIndice) {
            slides[indiceActual].classList.remove('activa');
            if (indicadores[indiceActual]) {
                indicadores[indiceActual].classList.remove('activo');
            }
            indiceActual = (nuevoIndice + slides.length) % slides.length;
            slides[indiceActual].classList.add('activa');
            if (indicadores[indiceActual]) {
                indicadores[indiceActual].classList.add('activo');
            }
        };

        var iniciarAuto = function () {
            clearInterval(temporizador);
            temporizador = setInterval(function () {
                mostrarSlide(indiceActual + 1);
            }, 5000);
        };

        indicadores.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var idx = parseInt(btn.getAttribute('data-slide'), 10);
                if (!isNaN(idx)) {
                    mostrarSlide(idx);
                    iniciarAuto();
                }
            });
        });

        iniciarAuto();
    }

    /* ---------- Campos que solo aceptan numeros ---------- */
    document.querySelectorAll('[data-solo-numeros]').forEach(function (campo) {
        campo.addEventListener('input', function () {
            campo.value = campo.value.replace(/\D/g, '');
        });
    });

    /* ---------- Resumen dinamico del curso elegido ---------- */
    var selector = document.querySelector('[data-precio-selector]');
    if (selector) {
        var pintarResumen = function () {
            var opcion = selector.options[selector.selectedIndex];
            var vacio  = !opcion || !opcion.value;
            var datos  = {
                nombre:    vacio ? 'Sin seleccionar' : opcion.textContent.split(' - ')[0].trim(),
                docente:   vacio ? '-' : (opcion.dataset.docente || '-'),
                modalidad: vacio ? '-' : (opcion.dataset.modalidad || '-'),
                duracion:  vacio ? '-' : (opcion.dataset.duracion || '-'),
                precio:    vacio ? 'S/ 0.00' : 'S/ ' + parseFloat(opcion.dataset.precio || '0').toFixed(2)
            };
            Object.keys(datos).forEach(function (clave) {
                var destino = document.querySelector('[data-resumen="' + clave + '"]');
                if (destino) { destino.textContent = datos[clave]; }
            });
        };
        selector.addEventListener('change', pintarResumen);
        pintarResumen();
    }

    /* ---------- Informacion del archivo adjunto ---------- */
    var adjunto = document.querySelector('[data-archivo]');
    if (adjunto) {
        var info = document.querySelector('[data-archivo-info]');
        adjunto.addEventListener('change', function () {
            if (!info) { return; }
            if (!adjunto.files || adjunto.files.length === 0) {
                info.textContent = '';
                return;
            }
            var archivo = adjunto.files[0];
            var mb      = archivo.size / (1024 * 1024);
            info.textContent = 'Seleccionado: ' + archivo.name + ' (' + mb.toFixed(2) + ' MB)';
            info.style.color = mb > 3 ? '#B3261E' : '';
            if (mb > 3) {
                info.textContent += ' - supera el maximo de 3 MB.';
            }
        });
    }

    /* ---------- Validacion visual en el navegador ---------- */
    document.querySelectorAll('[data-validar]').forEach(function (formulario) {

        var mostrarError = function (campo, mensaje) {
            campo.setAttribute('aria-invalid', 'true');
            var contenedor = campo.closest('.campo');
            if (!contenedor) { return; }
            var aviso = contenedor.querySelector('.error-campo[data-js]');
            if (!aviso) {
                aviso = document.createElement('p');
                aviso.className = 'error-campo';
                aviso.setAttribute('data-js', '1');
                contenedor.appendChild(aviso);
            }
            aviso.textContent = mensaje;
        };

        var limpiarError = function (campo) {
            campo.removeAttribute('aria-invalid');
            var contenedor = campo.closest('.campo');
            if (!contenedor) { return; }
            var aviso = contenedor.querySelector('.error-campo[data-js]');
            if (aviso) { aviso.remove(); }
        };

        var revisar = function (campo) {
            if (campo.type === 'checkbox') {
                return campo.required ? campo.checked : true;
            }

            var valor = (campo.value || '').trim();

            if (campo.required && valor === '') {
                mostrarError(campo, 'Este campo es obligatorio.');
                return false;
            }
            if (valor === '') { limpiarError(campo); return true; }

            if (campo.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(valor)) {
                mostrarError(campo, 'Escribe un correo electronico valido.');
                return false;
            }
            if (campo.id === 'dni' && !/^\d{8}$/.test(valor)) {
                mostrarError(campo, 'El DNI debe tener 8 digitos.');
                return false;
            }
            if (campo.id === 'celular' && !/^9\d{8}$/.test(valor)) {
                mostrarError(campo, 'El celular debe tener 9 digitos y empezar con 9.');
                return false;
            }
            if (campo.dataset.confirmar) {
                var otro = document.getElementById(campo.dataset.confirmar);
                if (otro && otro.value.trim().toLowerCase() !== valor.toLowerCase()) {
                    mostrarError(campo, 'Los correos electronicos no coinciden.');
                    return false;
                }
            }
            if (campo.type === 'number' && campo.min !== '' && parseFloat(valor) < parseFloat(campo.min)) {
                mostrarError(campo, 'El valor debe ser mayor o igual a ' + campo.min + '.');
                return false;
            }

            limpiarError(campo);
            return true;
        };

        formulario.querySelectorAll('input, select, textarea').forEach(function (campo) {
            campo.addEventListener('blur', function () { revisar(campo); });
        });

        formulario.addEventListener('submit', function (evento) {
            var valido = true;
            var primero = null;

            formulario.querySelectorAll('input, select, textarea').forEach(function (campo) {
                if (campo.type === 'hidden') { return; }
                if (!revisar(campo)) {
                    valido = false;
                    if (!primero) { primero = campo; }
                }
            });

            var acuerdo = formulario.querySelector('.campo-acuerdo input[type="checkbox"]');
            if (acuerdo && acuerdo.required && !acuerdo.checked) {
                valido = false;
                if (!primero) { primero = acuerdo; }
                alert('Debes autorizar el tratamiento de tus datos para continuar.');
            }

            if (!valido) {
                evento.preventDefault();
                if (primero) { primero.focus(); }
                return;
            }

            var boton = formulario.querySelector('button[type="submit"]');
            if (boton) {
                boton.disabled = true;
                boton.textContent = 'Enviando...';
                // Si el servidor responde con error, el formulario se recarga igualmente.
                setTimeout(function () { boton.disabled = false; }, 6000);
            }
        });
    });

})();
