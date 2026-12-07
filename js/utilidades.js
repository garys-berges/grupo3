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

// Nota: el buscador de especialidades que propuso Josué Ramírez en esta
// rama se integró con el filtro de especialidades de js/main.js, para que
// la página de inicio tenga un solo buscador.
