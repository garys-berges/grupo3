/* ==========================================================
   MediCitas - Fase 2: Interactividad con JavaScript
   - Validación del formulario de solicitud de cita
   - Filtro de búsqueda de especialidades
   ========================================================== */

/* ---------- Funciones de apoyo ---------- */
// Obtiene la fecha actual según la hora local del equipo.
function obtenerFechaLocal() {
  const hoy = new Date();
  const anio = hoy.getFullYear();
  const mes = String(hoy.getMonth() + 1).padStart(2, "0");
  const dia = String(hoy.getDate()).padStart(2, "0");

  return `${anio}-${mes}-${dia}`;
}

// Establece la fecha actual como límite mínimo del calendario.
function configurarFechaMinima(campoFecha) {
  if (!campoFecha) {
    return;
  }

  campoFecha.min = obtenerFechaLocal();
}

// Comprueba que la fecha seleccionada no sea anterior a hoy.
function validarFechaNoPasada(campoFecha) {
  const valor = campoFecha.value;

  if (!valor) {
    return true;
  }

  if (valor < obtenerFechaLocal()) {
    mostrarError(
      campoFecha,
      "La fecha preferida no puede ser anterior a hoy."
    );

    return false;
  }

  return true;
}

// Convierte un texto a minúsculas y le quita los acentos
// para poder comparar sin importar cómo se escriba.
function normalizarTexto(texto) {
  return texto
    .toLowerCase()
    .normalize("NFD")
    .replace(/[̀-ͯ]/g, "")
    .trim();
}

// Revisa que el correo tenga el formato usuario@dominio.ext
function esCorreoValido(correo) {
  const patronCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  return patronCorreo.test(correo);
}

/* ---------- Mensajes de error ---------- */

// Muestra un mensaje de error debajo del campo indicado.
function mostrarError(campo, mensaje) {
  const grupo = campo.closest(".grupo-campo");
  if (!grupo) return;
  let error = grupo.querySelector(".mensaje-error");

  if (!error) {
    error = document.createElement("p");
    error.className = "mensaje-error";
    error.id = "error-" + campo.id;
    grupo.appendChild(error);

    // Se agrega el mensaje a la descripción accesible del campo
    const descripcion = campo.getAttribute("aria-describedby");
    campo.setAttribute(
      "aria-describedby",
      descripcion ? descripcion + " " + error.id : error.id
    );
  }

  error.textContent = mensaje;
  campo.classList.add("campo-invalido");
  campo.setAttribute("aria-invalid", "true");
}

// Quita el mensaje de error del campo cuando ya está correcto.
function limpiarError(campo) {
  const grupo = campo.closest(".grupo-campo");
  if (!grupo) return;
  const error = grupo.querySelector(".mensaje-error");

  if (error) {
    const descripcion = campo
      .getAttribute("aria-describedby")
      .replace(error.id, "")
      .trim();

    if (descripcion) {
      campo.setAttribute("aria-describedby", descripcion);
    } else {
      campo.removeAttribute("aria-describedby");
    }
    error.remove();
  }

  campo.classList.remove("campo-invalido");
  campo.removeAttribute("aria-invalid");
}

/* ---------- Validación del formulario ---------- */

// Revisa un campo y devuelve true si está correcto.
/* ---------- Aporte: Roberto Arnaud ---------- */

// Convierte una fecha "aaaa-mm-dd" en un objeto Date con la hora local.
function aFechaLocal(valor) {
  const partes = valor.split("-").map(Number);
  return new Date(partes[0], partes[1] - 1, partes[2]);
}

// Devuelve una fecha en formato "aaaa-mm-dd".
function aValorISO(fecha) {
  const mes = String(fecha.getMonth() + 1).padStart(2, "0");
  const dia = String(fecha.getDate()).padStart(2, "0");
  return fecha.getFullYear() + "-" + mes + "-" + dia;
}

// Reglas adicionales por campo. Devuelve el mensaje de error
// o una cadena vacía si el valor es correcto.
function revisarReglasAdicionales(campo, valor) {
  const hoy = aFechaLocal(obtenerFechaLocal());

  if (campo.id === "nombre" || campo.id === "apellido") {
    const etiqueta = campo.id === "nombre" ? "El nombre" : "El apellido";
    if (valor.length < 2) return etiqueta + " debe tener al menos 2 caracteres.";
    if (valor.length > 50) return etiqueta + " no puede superar los 50 caracteres.";
  }

  if (campo.id === "documento") {
    // Si solo tiene números y guiones, se trata como cédula
    if (/^[0-9\-]+$/.test(valor)) {
      if (valor.replace(/-/g, "").length !== 11) {
        return "La cédula debe tener 11 dígitos.";
      }
    } else if (valor.length < 6 || valor.length > 15) {
      return "El pasaporte debe tener entre 6 y 15 caracteres.";
    }
  }

  if (campo.id === "nacimiento") {
    const fecha = aFechaLocal(valor);
    const limiteAntiguo = new Date(hoy);
    limiteAntiguo.setFullYear(hoy.getFullYear() - 120);
    if (fecha > hoy) return "La fecha de nacimiento no puede ser futura.";
    if (fecha < limiteAntiguo) return "Introduce una fecha de nacimiento válida.";
  }

  if (campo.id === "fecha") {
    const limite = new Date(hoy);
    limite.setMonth(hoy.getMonth() + 12);
    if (aFechaLocal(valor) > limite) {
      return "La fecha no puede superar los 12 meses de anticipación.";
    }
  }

  if (campo.id === "motivo" && valor.length < 10) {
    return "Describe el motivo con al menos 10 caracteres.";
  }

  return "";
}

// Da formato al teléfono: (809) 000-0000
function formatearTelefono(campo) {
  let digitos = campo.value.replace(/\D/g, "");
  if (digitos.length === 11 && digitos.startsWith("1")) {
    digitos = digitos.slice(1);
  }
  if (digitos.length === 10) {
    campo.value =
      "(" + digitos.slice(0, 3) + ") " + digitos.slice(3, 6) + "-" + digitos.slice(6);
  }
}

// Pone límites a los calendarios de fecha preferida y de nacimiento.
function configurarLimitesDeFecha(campoFecha, campoNacimiento) {
  const hoy = aFechaLocal(obtenerFechaLocal());

  if (campoFecha) {
    const maximo = new Date(hoy);
    maximo.setMonth(hoy.getMonth() + 12);
    campoFecha.max = aValorISO(maximo);
  }
  if (campoNacimiento) {
    const minimo = new Date(hoy);
    minimo.setFullYear(hoy.getFullYear() - 120);
    campoNacimiento.min = aValorISO(minimo);
    campoNacimiento.max = aValorISO(hoy);
  }
}

/* ---------- Validación del formulario ---------- */

function validarCampo(campo) {
  const valor = campo.value.trim();
  const nombreCampo = campo.dataset.nombre || campo.id;

  // 1. Campos obligatorios
  if (campo.required && valor === "") {
    mostrarError(campo, "El campo " + nombreCampo + " es obligatorio.");
    return false;
  }

  // Si el campo opcional está vacío, no hay nada más que revisar
  if (valor === "") {
    limpiarError(campo);
    return true;
  }

  // 2. Formato del correo
  if (campo.type === "email" && !esCorreoValido(valor)) {
    mostrarError(
      campo,
      "Escribe un correo válido, por ejemplo: nombre@correo.com"
    );
    return false;
  }

  // 3. Formatos definidos en el HTML (nombre, teléfono, documento)
  if (campo.validity.patternMismatch) {
    mostrarError(
      campo,
      campo.dataset.errorFormato ||
        "El campo " + nombreCampo + " no tiene un formato válido."
    );
    return false;
  }

  // 4. Validar que la fecha no sea anterior a hoy.
  // Al editar una cita en el panel se puede conservar su fecha original.
  const conservaFecha = campo.dataset.valorOriginal === valor;
  if (campo.id === "fecha" && !conservaFecha && !validarFechaNoPasada(campo)) {
    return false;
  }

  // 5. Reglas adicionales (aporte de Roberto Arnaud)
  const mensajeAdicional = revisarReglasAdicionales(campo, valor);
  if (mensajeAdicional) {
    mostrarError(campo, mensajeAdicional);
    return false;
  }

  limpiarError(campo);
  return true;
}

// Revisa todos los campos del formulario y devuelve true si todo está bien.
function validarFormulario(formulario) {
  const campos = formulario.querySelectorAll("input:not([type=hidden]), select, textarea");
  let primerCampoInvalido = null;

  campos.forEach(function (campo) {
    const esValido = validarCampo(campo);
    if (!esValido && !primerCampoInvalido) {
      primerCampoInvalido = campo;
    }
  });

  // Lleva al usuario al primer campo con error
  if (primerCampoInvalido) {
    primerCampoInvalido.focus();
    return false;
  }

  return true;
}

// Muestra un aviso general arriba del botón de enviar.
function mostrarAviso(contenedor, mensaje, tipo) {
  contenedor.textContent = mensaje;
  contenedor.className = "aviso-formulario aviso-" + tipo;
  contenedor.hidden = false;
}

// Aporte: David Adames Castillo
// Muestra una confirmación indicando que es una demostración académica.
// Se usó en la Fase 2. Desde la Fase 3 la confirmación la muestra el
// servidor, porque la solicitud ya se guarda en la base de datos.
function mostrarConfirmacionDemo(contenedor, nombre) {
  const mensaje =
    "¡Gracias, " +
    nombre +
    "! Tus datos superaron la validación. " +
    "Esta es una demostración académica: tu solicitud no se ha enviado " +
    "ni registrado como una cita real.";

  mostrarAviso(contenedor, mensaje, "exito");
}

/* ---------- Filtro de especialidades ---------- */

// Muestra solo las tarjetas que coinciden con la búsqueda
// y devuelve cuántas quedaron visibles.
function filtrarEspecialidades(busqueda, tarjetas) {
  const textoBuscado = normalizarTexto(busqueda);
  let visibles = 0;

  tarjetas.forEach(function (tarjeta) {
    const contenido = normalizarTexto(tarjeta.textContent);
    const coincide = contenido.includes(textoBuscado);

    tarjeta.hidden = !coincide;
    if (coincide) {
      visibles++;
    }
  });

  return visibles;
}

// Actualiza el contador de resultados del filtro.
function actualizarContadorEspecialidades(contenedor, visibles, total) {
  if (!contenedor) {
    return;
  }

  if (visibles === 0) {
    contenedor.textContent = "No se encontraron especialidades.";
  } else if (visibles === total) {
    contenedor.textContent = `Mostrando ${total} especialidades`;
  } else {
    contenedor.textContent =
      `Se encontraron ${visibles} de ${total} especialidades.`;
  }
}

/* ---------- Especialistas por especialidad y contador ---------- */

const especialistasPorArea = {
  cardiologia: [
    { valor: "dr-carlos-mendez", nombre: "Dr. Carlos Méndez" },
    { valor: "dra-patricia-gomez", nombre: "Dra. Patricia Gómez" }
  ],
  pediatria: [
    { valor: "dra-laura-rodriguez", nombre: "Dra. Laura Rodríguez" },
    { valor: "dr-miguel-castro", nombre: "Dr. Miguel Castro" }
  ],
  dermatologia: [
    { valor: "dra-sofia-perez", nombre: "Dra. Sofía Pérez" },
    { valor: "dr-andres-luna", nombre: "Dr. Andrés Luna" }
  ],
  ginecologia: [
    { valor: "dra-claudia-morales", nombre: "Dra. Claudia Morales" },
    { valor: "dra-elena-vargas", nombre: "Dra. Elena Vargas" }
  ],
  "medicina-general": [
    { valor: "dr-jorge-santos", nombre: "Dr. Jorge Santos" },
    { valor: "dra-maria-herrera", nombre: "Dra. María Herrera" }
  ]
};

// Actualiza la lista de especialistas según el área elegida.
function actualizarEspecialistas(especialidad, selectEspecialista) {
  selectEspecialista.innerHTML = "";

  const opcionInicial = document.createElement("option");
  opcionInicial.value = "";
  opcionInicial.textContent = "Selecciona un especialista";
  selectEspecialista.appendChild(opcionInicial);

  const lista = especialistasPorArea[especialidad] || [];

  lista.forEach(function (doctor) {
    const opcion = document.createElement("option");
    opcion.value = doctor.valor;
    opcion.textContent = doctor.nombre;
    selectEspecialista.appendChild(opcion);
  });

  const sinPreferencia = document.createElement("option");
  sinPreferencia.value = "sin-preferencia";
  sinPreferencia.textContent = "Sin preferencia";
  selectEspecialista.appendChild(sinPreferencia);
}

// Muestra cuántos caracteres lleva escritos el paciente en el motivo.
function actualizarContador(campo, contenedor, limite) {
  const cantidad = campo.value.length;
  contenedor.textContent = cantidad + " / " + limite + " caracteres";

  if (cantidad >= limite - 20) {
    contenedor.classList.add("contador-limite");
  } else {
    contenedor.classList.remove("contador-limite");
  }
}

/* ---------- Inicio: se conectan las funciones con la página ---------- */

document.addEventListener("DOMContentLoaded", function () {
  // Formulario de solicitud de cita (solicitar-cita.html)
  const formulario = document.querySelector("#formulario-cita");

  if (formulario) {
    const aviso = document.querySelector("#aviso-formulario");
    const campoFecha = document.querySelector("#fecha");
    const selectEspecialidad = document.querySelector("#especialidad");
    const selectEspecialista = document.querySelector("#especialista");
    const campoMotivo = document.querySelector("#motivo");
    const contadorMotivo = document.querySelector("#contador-motivo");

    // No se permiten fechas pasadas en el calendario
    configurarFechaMinima(campoFecha);
    configurarLimitesDeFecha(campoFecha, document.querySelector("#nacimiento"));

    if (selectEspecialidad && selectEspecialista) {
      selectEspecialidad.addEventListener("change", function () {
        actualizarEspecialistas(selectEspecialidad.value, selectEspecialista);
      });
    }

    if (campoMotivo && contadorMotivo) {
      campoMotivo.addEventListener("input", function () {
        actualizarContador(campoMotivo, contadorMotivo, 250);
      });
    }

    // Se valida cada campo al salir de él
    formulario
      .querySelectorAll("input:not([type=hidden]), select, textarea")
      .forEach(function (campo) {
        campo.addEventListener("blur", function () {
          if (campo.id === "telefono") {
            formatearTelefono(campo);
          }
          validarCampo(campo);
        });

        // Si el campo tenía error, se revisa de nuevo mientras se corrige
        campo.addEventListener("input", function () {
          if (campo.classList.contains("campo-invalido")) {
            validarCampo(campo);
          }
        });
      });

    // Al enviar se revisa todo el formulario
    // Fase 3: si todo está bien, el formulario se envía al servidor,
    // que guarda la cita en la base de datos y muestra la confirmación.
    formulario.addEventListener("submit", function (evento) {
      if (!validarFormulario(formulario)) {
        evento.preventDefault();
        mostrarAviso(
          aviso,
          "Revisa los campos marcados en rojo antes de enviar la solicitud.",
          "error"
        );
      }
    });
  }

  // Filtro de especialidades (index.html)
// Filtro de especialidades con contador y limpieza de búsqueda.
const buscador = document.querySelector("#buscar-especialidad");

if (buscador) {
  const tarjetas = document.querySelectorAll(".tarjeta-especialidad");
  const sinResultados = document.querySelector("#sin-resultados");
  const contador = document.querySelector("#contador-especialidades");
  const botonLimpiar = document.querySelector("#limpiar-busqueda");

  // Actualiza las tarjetas y el contador.
  function actualizarResultados() {
    const visibles = filtrarEspecialidades(buscador.value, tarjetas);

    if (sinResultados) {
      sinResultados.hidden = visibles > 0;
    }

    actualizarContadorEspecialidades(
      contador,
      visibles,
      tarjetas.length
    );
  }

  // Filtra mientras el usuario escribe.
  buscador.addEventListener("input", actualizarResultados);

  // Limpia la búsqueda y muestra todas las especialidades.
  if (botonLimpiar) {
    botonLimpiar.addEventListener("click", function () {
      buscador.value = "";
      actualizarResultados();
      buscador.focus();
    });
  }

  // Inicializa el contador al cargar la página.
  actualizarResultados();
}
});
