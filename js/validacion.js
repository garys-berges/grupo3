/* ==========================================================
   MediCitas · Validación del formulario de solicitud de cita
   Archivo: js/validacion.js
   ========================================================== */
(() => {
  'use strict';

  const formulario = document.querySelector('form');
  if (!formulario) return;

  // Desactivamos la validación nativa del navegador para usar la nuestra
  formulario.setAttribute('novalidate', '');

  /* ---------- Constantes y expresiones regulares ---------- */
  const REGEX_NOMBRE = /^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+(?:[ '’-][A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+)*$/;
  const REGEX_CORREO = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(?:\.[A-Za-z0-9-]+)*\.[A-Za-z]{2,}$/;
  const REGEX_TELEFONO_CARACTERES = /^[\d\s()+-]+$/;
  const CODIGOS_AREA_RD = ['809', '829', '849'];
  const MAX_MOTIVO = 500;
  const EDAD_MAXIMA = 120;
  const MESES_MAX_ANTICIPACION = 12;

  /* ---------- Utilidades de fecha (hora local, no UTC) ---------- */
  const aFechaLocal = (valor) => {
    const [anio, mes, dia] = valor.split('-').map(Number);
    return new Date(anio, mes - 1, dia);
  };

  const aValorISO = (fecha) => {
    const y = fecha.getFullYear();
    const m = String(fecha.getMonth() + 1).padStart(2, '0');
    const d = String(fecha.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
  };

  const hoy = () => {
    const ahora = new Date();
    return new Date(ahora.getFullYear(), ahora.getMonth(), ahora.getDate());
  };

  /* ---------- Validadores: devuelven '' si es válido o el mensaje ---------- */
  const validarNombrePersona = (etiqueta) => (valor) => {
    if (!valor) return `El ${etiqueta} es obligatorio.`;
    if (valor.length < 2) return `El ${etiqueta} debe tener al menos 2 caracteres.`;
    if (valor.length > 50) return `El ${etiqueta} no puede superar los 50 caracteres.`;
    if (!REGEX_NOMBRE.test(valor))
      return `El ${etiqueta} solo puede contener letras, espacios, apóstrofes o guiones.`;
    return '';
  };

  const validadores = {
    nombre: validarNombrePersona('nombre'),
    apellido: validarNombrePersona('apellido'),

    correo: (valor) => {
      if (!valor) return 'El correo electrónico es obligatorio.';
      if (valor.length > 254) return 'El correo electrónico es demasiado largo.';
      if (!REGEX_CORREO.test(valor))
        return 'Introduce un correo válido, por ejemplo: nombre@correo.com.';
      return '';
    },

    telefono: (valor) => {
      if (!valor) return 'El teléfono es obligatorio.';
      if (!REGEX_TELEFONO_CARACTERES.test(valor))
        return 'El teléfono solo puede contener números, espacios, paréntesis o guiones.';
      let digitos = valor.replace(/\D/g, '');
      if (digitos.length === 11 && digitos.startsWith('1')) digitos = digitos.slice(1);
      if (digitos.length !== 10) return 'El teléfono debe tener 10 dígitos, incluyendo el código de área.';
      if (!CODIGOS_AREA_RD.includes(digitos.slice(0, 3)))
        return 'El código de área debe ser 809, 829 o 849.';
      return '';
    },

    documento: (valor) => {
      if (!valor) return ''; // Campo opcional
      if (!/^[A-Za-z0-9-]+$/.test(valor))
        return 'Solo se permiten letras, números o guiones.';
      // Si solo trae números y guiones, se trata como cédula (11 dígitos)
      if (/^[0-9-]+$/.test(valor)) {
        const digitos = valor.replace(/-/g, '');
        if (digitos.length !== 11) return 'La cédula debe tener 11 dígitos.';
        return '';
      }
      // Si no, se trata como pasaporte
      if (valor.length < 6 || valor.length > 15)
        return 'El pasaporte debe tener entre 6 y 15 caracteres.';
      return '';
    },

    nacimiento: (valor) => {
      if (!valor) return ''; // Campo opcional
      const fecha = aFechaLocal(valor);
      const limiteAntiguo = hoy();
      limiteAntiguo.setFullYear(limiteAntiguo.getFullYear() - EDAD_MAXIMA);
      if (fecha > hoy()) return 'La fecha de nacimiento no puede ser futura.';
      if (fecha < limiteAntiguo) return 'Introduce una fecha de nacimiento válida.';
      return '';
    },

    especialidad: (valor) => (valor ? '' : 'Selecciona una especialidad.'),

    especialista: () => '', // Opcional

    fecha: (valor) => {
      if (!valor) return 'La fecha preferida es obligatoria.';
      const fecha = aFechaLocal(valor);
      const limite = hoy();
      limite.setMonth(limite.getMonth() + MESES_MAX_ANTICIPACION);
      if (fecha < hoy()) return 'La fecha preferida no puede estar en el pasado.';
      if (fecha > limite)
        return `La fecha no puede superar los ${MESES_MAX_ANTICIPACION} meses de anticipación.`;
      return '';
    },

    hora: () => '', // Opcional

    motivo: (valor) => {
      if (!valor) return ''; // Opcional
      if (valor.length < 10) return 'Describe el motivo con al menos 10 caracteres.';
      if (valor.length > MAX_MOTIVO)
        return `El motivo no puede superar los ${MAX_MOTIVO} caracteres.`;
      return '';
    },
  };

  /* ---------- Manejo de mensajes de error ---------- */
  const mostrarError = (campo, mensaje) => {
    const grupo = campo.closest('.grupo-campo');
    if (!grupo) return;

    let elementoError = grupo.querySelector('.mensaje-error');
    if (!elementoError) {
      elementoError = document.createElement('small');
      elementoError.className = 'mensaje-error';
      elementoError.id = `error-${campo.id}`;
      grupo.appendChild(elementoError);
    }
    elementoError.textContent = mensaje;

    campo.classList.add('campo-invalido');
    campo.classList.remove('campo-valido');
    campo.setAttribute('aria-invalid', 'true');

    const descritoPor = (campo.getAttribute('aria-describedby') || '').split(' ').filter(Boolean);
    if (!descritoPor.includes(elementoError.id)) {
      descritoPor.push(elementoError.id);
      campo.setAttribute('aria-describedby', descritoPor.join(' '));
    }
  };

  const limpiarError = (campo, marcarValido = false) => {
    const grupo = campo.closest('.grupo-campo');
    const elementoError = grupo && grupo.querySelector('.mensaje-error');

    if (elementoError) {
      const restante = (campo.getAttribute('aria-describedby') || '')
        .split(' ')
        .filter((id) => id && id !== elementoError.id);
      if (restante.length) campo.setAttribute('aria-describedby', restante.join(' '));
      else campo.removeAttribute('aria-describedby');
      elementoError.remove();
    }

    campo.classList.remove('campo-invalido');
    campo.removeAttribute('aria-invalid');
    campo.classList.toggle('campo-valido', marcarValido && campo.value.trim() !== '');
  };

  /* ---------- Validación de un campo ---------- */
  const validarCampo = (campo) => {
    const validador = validadores[campo.name];
    if (!validador) return true;

    const mensaje = validador(campo.value.trim());
    if (mensaje) {
      mostrarError(campo, mensaje);
      return false;
    }
    limpiarError(campo, true);
    return true;
  };

  /* ---------- Formato amigable del teléfono: (809) 000-0000 ---------- */
  const formatearTelefono = (campo) => {
    let digitos = campo.value.replace(/\D/g, '');
    if (digitos.length === 11 && digitos.startsWith('1')) digitos = digitos.slice(1);
    if (digitos.length === 10) {
      campo.value = `(${digitos.slice(0, 3)}) ${digitos.slice(3, 6)}-${digitos.slice(6)}`;
    }
  };

  /* ---------- Fechas mínimas y máximas en los inputs ---------- */
  const configurarLimitesDeFecha = () => {
    const campoFecha = formulario.elements.fecha;
    const campoNacimiento = formulario.elements.nacimiento;

    if (campoFecha) {
      const maximo = hoy();
      maximo.setMonth(maximo.getMonth() + MESES_MAX_ANTICIPACION);
      campoFecha.min = aValorISO(hoy());
      campoFecha.max = aValorISO(maximo);
    }
    if (campoNacimiento) {
      const minimo = hoy();
      minimo.setFullYear(minimo.getFullYear() - EDAD_MAXIMA);
      campoNacimiento.max = aValorISO(hoy());
      campoNacimiento.min = aValorISO(minimo);
    }
    const motivo = formulario.elements.motivo;
    if (motivo) motivo.maxLength = MAX_MOTIVO;
  };

  /* ---------- Mensajes generales (resumen y éxito) ---------- */
  const zonaAcciones = formulario.querySelector('.acciones-formulario');

  const mostrarMensajeGeneral = (tipo, texto) => {
    quitarMensajeGeneral();
    const caja = document.createElement('div');
    caja.className = `mensaje-general mensaje-${tipo}`;
    caja.setAttribute('role', tipo === 'error' ? 'alert' : 'status');
    caja.textContent = texto;
    zonaAcciones.parentNode.insertBefore(caja, zonaAcciones);
    return caja;
  };

  const quitarMensajeGeneral = () => {
    formulario.querySelectorAll('.mensaje-general').forEach((el) => el.remove());
  };

  /* ---------- Eventos ---------- */
  const campos = Array.from(formulario.querySelectorAll('input, select, textarea'));

  campos.forEach((campo) => {
    // Al salir del campo: se recorta, se formatea y se valida
    campo.addEventListener('blur', () => {
      if (campo.tagName !== 'SELECT' && campo.type !== 'date') {
        campo.value = campo.value.trim();
      }
      if (campo.name === 'telefono' && campo.value) formatearTelefono(campo);
      validarCampo(campo);
    });

    // Mientras escribe: si ya había error, se revalida en vivo
    const revalidarSiTieneError = () => {
      quitarMensajeGeneral();
      if (campo.classList.contains('campo-invalido')) validarCampo(campo);
    };
    campo.addEventListener('input', revalidarSiTieneError);
    campo.addEventListener('change', () => {
      quitarMensajeGeneral();
      validarCampo(campo);
    });
  });

  formulario.addEventListener('submit', (evento) => {
    evento.preventDefault();
    quitarMensajeGeneral();

    let primerInvalido = null;
    let cantidadErrores = 0;

    campos.forEach((campo) => {
      if (!validarCampo(campo)) {
        cantidadErrores++;
        if (!primerInvalido) primerInvalido = campo;
      }
    });

    if (primerInvalido) {
      mostrarMensajeGeneral(
        'error',
        cantidadErrores === 1
          ? 'Hay 1 campo con errores. Revísalo antes de enviar la solicitud.'
          : `Hay ${cantidadErrores} campos con errores. Revísalos antes de enviar la solicitud.`
      );
      primerInvalido.focus();
      return;
    }

    // Formulario válido (fase académica: no se envía a ningún servidor)
    const datos = Object.fromEntries(new FormData(formulario).entries());
    console.log('Solicitud válida:', datos);

    formulario.reset();
    campos.forEach((campo) => limpiarError(campo));
    mostrarMensajeGeneral(
      'exito',
      '¡Solicitud enviada correctamente! Nuestro personal la revisará y te contactará para confirmar tu cita.'
    );
  });

  formulario.addEventListener('reset', () => {
    quitarMensajeGeneral();
    campos.forEach((campo) => limpiarError(campo));
  });

  configurarLimitesDeFecha();
})();