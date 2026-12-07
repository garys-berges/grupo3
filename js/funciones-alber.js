// Aporte: Alber Daniel Montero Ramírez - Fase 2 JavaScript
// Tarjetas de especialidad clicables: al elegir una especialidad en la
// página de inicio, se abre el formulario con esa especialidad ya
// seleccionada.

// Relación entre el nombre de cada tarjeta y el valor del formulario
const mapaEspecialidades = {
  "Cardiología": "cardiologia",
  "Pediatría": "pediatria",
  "Dermatología": "dermatologia",
  "Ginecología": "ginecologia",
  "Medicina general": "medicina-general"
};

// Abre el formulario con la especialidad de la tarjeta elegida.
function irAEspecialidad(tarjeta, mapa) {
  const titulo = tarjeta.querySelector("h3")?.textContent.trim();
  const clave = mapa[titulo];

  if (clave) {
    window.location.href = `solicitar-cita.html?especialidad=${clave}`;
  }
}

// Selecciona en el formulario la especialidad recibida en la dirección.
function aplicarEspecialidadDinamica(selectEspecialidad, claveEspecialidad) {
  if (!selectEspecialidad || !claveEspecialidad) return;

  const opcionExiste = Array.from(selectEspecialidad.options).some(
    (opcion) => opcion.value === claveEspecialidad
  );

  if (opcionExiste) {
    selectEspecialidad.value = claveEspecialidad;
    selectEspecialidad.classList.add("campo-preseleccionado");

    // Avisa al resto del formulario para que se actualice la lista
    // de especialistas de esa área
    selectEspecialidad.dispatchEvent(new Event("change"));
  }
}

document.addEventListener("DOMContentLoaded", () => {
  // Página de inicio: cada tarjeta lleva al formulario
  const tarjetas = document.querySelectorAll(".tarjeta-especialidad");

  tarjetas.forEach((tarjeta) => {
    tarjeta.classList.add("tarjeta-clicable");
    tarjeta.tabIndex = 0;
    tarjeta.setAttribute("role", "link");
    tarjeta.title = "Haz clic para solicitar cita en esta especialidad";

    tarjeta.addEventListener("click", () => {
      irAEspecialidad(tarjeta, mapaEspecialidades);
    });

    // También funciona con el teclado (Enter o barra espaciadora)
    tarjeta.addEventListener("keydown", (evento) => {
      if (evento.key === "Enter" || evento.key === " ") {
        evento.preventDefault();
        irAEspecialidad(tarjeta, mapaEspecialidades);
      }
    });
  });

  // Página de solicitud: se lee la especialidad de la dirección
  const selectEspecialidad = document.getElementById("especialidad");

  if (selectEspecialidad) {
    const parametros = new URLSearchParams(window.location.search);
    aplicarEspecialidadDinamica(selectEspecialidad, parametros.get("especialidad"));

    // Al cambiar de especialidad a mano se quita el resaltado
    selectEspecialidad.addEventListener("change", (evento) => {
      if (evento.isTrusted) {
        selectEspecialidad.classList.remove("campo-preseleccionado");
      }
    });
  }
});

// Nota: las funciones de validación que Alber propuso en esta rama
// (campos obligatorios y formato del correo) se integraron con la
// validación existente de js/main.js, para que el formulario no muestre
// los errores dos veces.
