// Aporte: Alber Daniel Montero Ramírez - Fase 2 JavaScript

function validarCampoObligatorio(valor, nombreCampo) {
    if (!valor || valor.trim() === "") {
        return `El campo "${nombreCampo}" es obligatorio.`;
    }
    return "";
}

function validarFormatoCorreo(correo) {
    const patronCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return patronCorreo.test(correo.trim());
}

function mostrarMensajeFormulario(contenedor, mensajes, tipo) {
    if (!contenedor) return;

    contenedor.innerHTML = "";
    contenedor.style.padding = "1rem";
    contenedor.style.marginBottom = "1rem";
    contenedor.style.borderRadius = "8px";

    if (tipo === "error") {
        contenedor.style.backgroundColor = "#fdecea";
        contenedor.style.color = "#b71c1c";
        contenedor.style.border = "1px solid #f5c6cb";

        const lista = document.createElement("ul");
        lista.style.margin = "0";
        lista.style.paddingLeft = "1.2rem";

        mensajes.forEach((texto) => {
            const item = document.createElement("li");
            item.textContent = texto;
            lista.appendChild(item);
        });

        contenedor.appendChild(lista);
    } else {
        contenedor.style.backgroundColor = "#e8f5e9";
        contenedor.style.color = "#1b5e20";
        contenedor.style.border = "1px solid #c3e6cb";
        contenedor.textContent = mensajes[0];
    }
}

function aplicarEspecialidadDinamica(selectEspecialidad, claveEspecialidad) {
    if (!selectEspecialidad || !claveEspecialidad) return;

    const opcionExiste = Array.from(selectEspecialidad.options).some(
        (opcion) => opcion.value === claveEspecialidad
    );

    if (opcionExiste) {
        selectEspecialidad.value = claveEspecialidad;
        selectEspecialidad.style.borderColor = "#0d6efd";
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const tarjetas = document.querySelectorAll(".tarjeta-especialidad");
    const mapaEspecialidades = {
        "Cardiología": "cardiologia",
        "Pediatría": "pediatria",
        "Dermatología": "dermatologia",
        "Ginecología": "ginecologia",
        "Medicina general": "medicina-general"
    };

    tarjetas.forEach((tarjeta) => {
        tarjeta.style.cursor = "pointer";
        tarjeta.title = "Haz clic para solicitar cita en esta especialidad";

        tarjeta.addEventListener("click", () => {
            const titulo = tarjeta.querySelector("h3")?.textContent.trim();
            const slug = mapaEspecialidades[titulo];
            if (slug) {
                window.location.href = `solicitar-cita.html?especialidad=${slug}`;
            }
        });
    });

    const formulario = document.querySelector(".tarjeta-formulario form");
    const selectEspecialidad = document.getElementById("especialidad");

    if (selectEspecialidad) {
        const parametros = new URLSearchParams(window.location.search);
        const especialidadUrl = parametros.get("especialidad");
        aplicarEspecialidadDinamica(selectEspecialidad, especialidadUrl);
    }

    if (formulario) {
        const botonEnviar = formulario.querySelector("button[type='button']");
        const cajaMensajes = document.createElement("div");
        cajaMensajes.id = "mensajes-validacion";
        cajaMensajes.setAttribute("aria-live", "polite");
        formulario.prepend(cajaMensajes);

        botonEnviar.addEventListener("click", () => {
            const nombre = document.getElementById("nombre").value;
            const apellido = document.getElementById("apellido").value;
            const correo = document.getElementById("correo").value;
            const telefono = document.getElementById("telefono").value;
            const especialidad = document.getElementById("especialidad").value;
            const fecha = document.getElementById("fecha").value;

            const errores = [
                validarCampoObligatorio(nombre, "Nombre"),
                validarCampoObligatorio(apellido, "Apellido"),
                validarCampoObligatorio(correo, "Correo electrónico"),
                validarCampoObligatorio(telefono, "Teléfono"),
                validarCampoObligatorio(especialidad, "Especialidad"),
                validarCampoObligatorio(fecha, "Fecha preferida")
            ].filter((msg) => msg !== "");

            if (correo.trim() !== "" && !validarFormatoCorreo(correo)) {
                errores.push("El correo electrónico no tiene un formato válido (ejemplo: nombre@correo.com).");
            }

            if (errores.length > 0) {
                mostrarMensajeFormulario(cajaMensajes, errores, "error");
                cajaMensajes.scrollIntoView({ behavior: "smooth", block: "center" });
            } else {
                mostrarMensajeFormulario(
                    cajaMensajes,
                    [`¡Gracias, ${nombre.trim()}! Tu solicitud de cita ha sido validada correctamente.`],
                    "exito"
                );
                formulario.reset();
            }
        });
    }
});