/* ==========================================================
   MediCitas - Fase 3: interacciones del panel del personal
   ========================================================== */

// Formulario de eliminación que espera la confirmación del usuario
let formularioPendiente = null;

// Abre la ventana de confirmación para eliminar la cita de un paciente.
function confirmarEliminacion(formulario, paciente) {
  const modal = document.querySelector("#modal-eliminar");

  // Si el navegador no admite ventanas <dialog>, se usa el aviso clásico
  if (!modal || typeof modal.showModal !== "function") {
    if (window.confirm("¿Seguro que deseas eliminar la cita de " + paciente + "?")) {
      formulario.submit();
    }
    return;
  }

  formularioPendiente = formulario;
  document.querySelector("#modal-eliminar-paciente").textContent = paciente;
  modal.showModal();

  // El foco empieza en "Cancelar", la opción más segura
  modal.querySelector("[data-cerrar-modal]").focus();
}

// Cierra la ventana sin eliminar nada.
function cerrarModal(modal) {
  formularioPendiente = null;
  modal.close();
}

document.addEventListener("DOMContentLoaded", function () {
  const modal = document.querySelector("#modal-eliminar");

  document.querySelectorAll(".formulario-eliminar").forEach(function (formulario) {
    formulario.addEventListener("submit", function (evento) {
      evento.preventDefault();
      confirmarEliminacion(formulario, formulario.dataset.paciente);
    });
  });

  if (!modal) return;

  // Botón "Sí, eliminar": envía el formulario que estaba pendiente
  document.querySelector("#modal-eliminar-confirmar").addEventListener("click", function () {
    const formulario = formularioPendiente;
    formularioPendiente = null;
    modal.close();
    if (formulario) {
      formulario.submit();
    }
  });

  // Botón "Cancelar"
  modal.querySelector("[data-cerrar-modal]").addEventListener("click", function () {
    cerrarModal(modal);
  });

  // Clic fuera de la ventana: también cancela
  modal.addEventListener("click", function (evento) {
    if (evento.target === modal) {
      cerrarModal(modal);
    }
  });

  // Tecla Escape: el navegador cierra la ventana; se limpia lo pendiente
  modal.addEventListener("close", function () {
    formularioPendiente = null;
  });
});
