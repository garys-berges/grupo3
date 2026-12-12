/* ==========================================================
   MediCitas - Fase 3: interacciones del panel del personal
   ========================================================== */

// Pide confirmación antes de eliminar la cita de un paciente.
function confirmarEliminacion(formulario, paciente) {
  return window.confirm(
    "¿Seguro que deseas eliminar la cita de " +
      paciente +
      "? Esta acción no se puede deshacer."
  );
}

document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".formulario-eliminar").forEach(function (formulario) {
    formulario.addEventListener("submit", function (evento) {
      if (!confirmarEliminacion(formulario, formulario.dataset.paciente)) {
        evento.preventDefault();
      }
    });
  });
});
