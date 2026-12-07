// Funciones auxiliares para MediCitas - Aporte Fase 2 - Fernando

// 1. Función con parámetros para limpiar espacios extras de un texto
function limpiarTexto(texto) {
  return texto.trim();
}

// 2. Función con parámetros para verificar si un campo cumple con un mínimo de letras
function tieneLongitudMinima(valor, minimo) {
  return valor.trim().length >= minimo;
}

// 3. Función con parámetros para mostrar un mensaje informativo en un contenedor de la página
function mostrarMensajeEstado(elementoId, mensaje) {
  const contenedor = document.getElementById(elementoId);
  if (contenedor) {
    contenedor.textContent = mensaje;
  }
}
// Filtro de especialidades médicas - Aporte de Josué Ramírez

function filtrarEspecialidades(termino) {
    const tarjetas = document.querySelectorAll(".tarjeta-especialidad");
    const mensaje = document.getElementById("mensajeBusqueda");
    let encontradas = 0;

    tarjetas.forEach(function(tarjeta) {
        const nombre = tarjeta.querySelector("h3").textContent;

        if (nombre.toLowerCase().includes(termino.trim().toLowerCase())) {
            tarjeta.style.display = "";
            encontradas++;
        } else {
            tarjeta.style.display = "none";
        }
    });

    if (mensaje) {
        mensaje.textContent = encontradas === 0
            ? "No se encontraron especialidades."
            : "Especialidades encontradas: " + encontradas;
    }
}

// Activar el buscador cuando el usuario escriba
const buscador = document.getElementById("buscarEspecialidad");

if (buscador) {
    buscador.addEventListener("input", function() {
        filtrarEspecialidades(this.value);
    });
}
