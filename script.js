// ============================================================
// script.js — Lógica de la página principal de Élan Rosé
// (antes estaba embebido dentro de index.php)
// ============================================================

var SVG_OJO_ABIERTO = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
var SVG_OJO_CERRADO = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

function togglePassword(inputId, btn) {
    var input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = SVG_OJO_CERRADO;
    } else {
        input.type = 'password';
        btn.innerHTML = SVG_OJO_ABIERTO;
    }
}

document.addEventListener("DOMContentLoaded", function () {

    // ── Abrir modal automáticamente si corresponde ──
    // window.MODAL_INICIAL viene de index.php (ver <script> justo antes de este archivo)
    if (window.MODAL_INICIAL) {
        var elModal = document.getElementById(window.MODAL_INICIAL);
        if (elModal) {
            new bootstrap.Modal(elModal).show();
        }
    }

    // ── Validación en tiempo real: Fecha de nacimiento ──
    var btn_registrarse = document.getElementById("btn_registrarse");
    var campo_fecha     = document.getElementById("fecha_nacimiento");
    var error_edad      = document.getElementById("error_edad");
    var ok_edad         = document.getElementById("ok_edad");

    campo_fecha.addEventListener("change", function () {
        var fecha_nac = new Date(this.value);
        var hoy       = new Date();
        var edad      = hoy.getFullYear() - fecha_nac.getFullYear();
        var mes       = hoy.getMonth() - fecha_nac.getMonth();

        // Ajuste exacto de edad
        if (mes < 0 || (mes === 0 && hoy.getDate() < fecha_nac.getDate())) {
            edad--;
        }

        if (edad < 18) {
            // Menor de edad: mostrar error y bloquear botón
            error_edad.style.display      = "block";
            ok_edad.style.display         = "none";
            btn_registrarse.disabled      = true;
            btn_registrarse.style.opacity = "0.5";
            btn_registrarse.style.cursor  = "not-allowed";
        } else {
            // Mayor de edad: mostrar confirmación y habilitar botón
            error_edad.style.display      = "none";
            ok_edad.style.display         = "block";
            btn_registrarse.disabled      = false;
            btn_registrarse.style.opacity = "1";
            btn_registrarse.style.cursor  = "pointer";
        }
    });

    // ── Checklist en tiempo real: Requisitos de contraseña ──
    var campo_pass    = document.getElementById("contrasena_registro");
    var campo_confirm = document.getElementById("confirmar_contrasena");
    var chk1          = document.getElementById("checklist_contrasena");

    var reqs = [
        { id1: "req_longitud",  texto_ok: "✅ Mínimo 8 caracteres",                                        texto_no: "❌ Mínimo 8 caracteres",                                        check: function (v) { return v.length >= 8; } },
        { id1: "req_mayuscula", texto_ok: "✅ Al menos una letra mayúscula",                               texto_no: "❌ Al menos una letra mayúscula",                               check: function (v) { return /[A-Z]/.test(v); } },
        { id1: "req_numero",    texto_ok: "✅ Al menos un número",                                         texto_no: "❌ Al menos un número",                                         check: function (v) { return /[0-9]/.test(v); } },
        { id1: "req_especial",  texto_ok: "✅ Al menos un carácter especial (@, _, -, #, $, %, &, *, !)", texto_no: "❌ Al menos un carácter especial (@, _, -, #, $, %, &, *, !)", check: function (v) { return /[@_\-#\$%&*!]/.test(v); } }
    ];

    function actualizarRequisito(el, cumple, texto_ok, texto_no) {
        if (cumple) {
            el.textContent = texto_ok;
            el.classList.add("cumplido");
            el.classList.remove("pendiente");
        } else {
            el.textContent = texto_no;
            el.classList.add("pendiente");
            el.classList.remove("cumplido");
        }
    }

    campo_pass.addEventListener("input", function () {
        var val = this.value;
        // Mostrar checklist al empezar a escribir
        chk1.style.display = val.length > 0 ? "block" : "none";

        reqs.forEach(function (r) {
            var cumple = r.check(val);
            actualizarRequisito(document.getElementById(r.id1), cumple, r.texto_ok, r.texto_no);
        });
    });

    campo_confirm.addEventListener("input", function () {
        var valConf     = this.value;
        var valPass     = campo_pass.value;
        var elCoincide  = document.getElementById("req_coincide");

        if (valConf.length === 0) {
            elCoincide.style.display = "none";
        } else if (valPass === valConf) {
            elCoincide.style.display = "block";
            elCoincide.textContent   = "✅ Las contraseñas coinciden";
            elCoincide.classList.add("cumplido");
            elCoincide.classList.remove("pendiente");
        } else {
            elCoincide.style.display = "block";
            elCoincide.textContent   = "❌ Las contraseñas no coinciden";
            elCoincide.classList.add("pendiente");
            elCoincide.classList.remove("cumplido");
        }
    });

    // ── Verificación en tiempo real: Nombre de usuario disponible ──
    var campo_usuario   = document.getElementById("nombre_usuario");
    var mensaje_usuario = document.getElementById("mensaje_usuario");
    var temporizador    = null; // Para no hacer consulta en cada tecla, espera que el usuario pare de escribir

    campo_usuario.addEventListener("input", function () {
        var valor = this.value.trim();
        mensaje_usuario.textContent = "";

        if (valor.length < 3) {
            mensaje_usuario.textContent = "";
            return;
        }

        // Esperar 500ms después de que el usuario deje de escribir
        clearTimeout(temporizador);
        temporizador = setTimeout(function () {
            fetch("verificar_usuario.php?nombre_usuario=" + encodeURIComponent(valor))
                .then(function (respuesta) { return respuesta.json(); })
                .then(function (datos) {
                    mensaje_usuario.textContent = datos.mensaje;
                    if (datos.disponible === false) {
                        mensaje_usuario.style.color = "red";
                    } else if (datos.disponible === true) {
                        mensaje_usuario.style.color = "green";
                    }
                });
        }, 500);
    });

});

// ── Modo oscuro / modo claro ──
function alternarModo() {
    // Revisar si el modo oscuro está activo actualmente
    var modoActual = localStorage.getItem("modo_elanrose") || "claro";

    if (modoActual === "claro") {
        // Activar modo oscuro
        localStorage.setItem("modo_elanrose", "oscuro");
        activarModoOscuro();
    } else {
        // Volver al modo claro (rosado original)
        localStorage.setItem("modo_elanrose", "claro");
        activarModoClaro();
    }
}

function activarModoOscuro() {
    document.body.classList.add("modo-oscuro");
    // Cambiar ícono a sol para indicar que puede volver al modo claro
    document.getElementById("icono-luna").innerHTML =
        '<circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>';
    // Cambiar atributo del SVG para que el sol use stroke en vez de fill
    var svg = document.getElementById("icono-luna");
    svg.setAttribute("fill", "none");
    svg.setAttribute("stroke", "currentColor");
    svg.setAttribute("stroke-width", "2");
    svg.setAttribute("stroke-linecap", "round");
}

function activarModoClaro() {
    document.body.classList.remove("modo-oscuro");
    // Volver al ícono de luna
    document.getElementById("icono-luna").innerHTML =
        '<path d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79z"/>';
    var svg = document.getElementById("icono-luna");
    svg.setAttribute("fill", "currentColor");
    svg.removeAttribute("stroke");
    svg.removeAttribute("stroke-width");
    svg.removeAttribute("stroke-linecap");
}

// Al cargar la página, aplicar el modo guardado
var modoGuardado = localStorage.getItem("modo_elanrose") || "claro";
if (modoGuardado === "oscuro") {
    activarModoOscuro();
}
