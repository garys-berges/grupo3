<?php
/* ==========================================================
   MediCitas - Fase 3: campos del formulario de citas
   Se usa en solicitar-cita.php y en cita-formulario.php.
   Variables que necesita: $valores, $errores y $mostrarEstado.
   ========================================================== */
$v = $valores;
?>
            <fieldset>
              <legend>Información del paciente</legend>
              <div class="cuadricula-formulario">
                <div class="grupo-campo">
                  <label for="nombre">Nombre *</label>
                  <input
                    type="text"
                    id="nombre" data-nombre="Nombre" data-error-formato="Escribe solo letras, por ejemplo: María José."
                    name="nombre"
                    value="<?= e($v['nombre']) ?>"
                    placeholder="Tu nombre"
                    autocomplete="given-name"
                    pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+([ '\-][A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+)*"
                    title="Introduce solamente letras, espacios, apóstrofes o guiones."
                    required<?= atributosCampo('nombre', $errores, 'ayuda-nombre') ?>
                  />
                  <small id="ayuda-nombre" class="ayuda-campo">
                    Escribe tu nombre de pila.
                  </small>
                  <?= errorCampo('nombre', $errores) ?>
                </div>
                <div class="grupo-campo">
                  <label for="apellido">Apellido *</label>
                  <input
                    type="text"
                    id="apellido" data-nombre="Apellido" data-error-formato="Escribe solo letras, por ejemplo: Pérez Gómez."
                    name="apellido"
                    value="<?= e($v['apellido']) ?>"
                    placeholder="Tu apellido"
                    autocomplete="family-name"
                    pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+([ '\-][A-Za-zÁÉÍÓÚÜÑáéíóúüñ]+)*"
                    required<?= atributosCampo('apellido', $errores, 'ayuda-apellido') ?>
                  />
                  <small id="ayuda-apellido" class="ayuda-campo">
                    Escribe tu apellido.
                  </small>
                  <?= errorCampo('apellido', $errores) ?>
                </div>
                <div class="grupo-campo">
                  <label for="correo">Correo electrónico *</label>
                  <input
                    type="email"
                    id="correo" data-nombre="Correo electrónico"
                    name="correo"
                    value="<?= e($v['correo']) ?>"
                    placeholder="nombre@correo.com"
                    autocomplete="email"
                    required<?= atributosCampo('correo', $errores, 'ayuda-correo') ?>
                  />
                  <small id="ayuda-correo" class="ayuda-campo">
                    Ejemplo: nombre@correo.com.
                  </small>
                  <?= errorCampo('correo', $errores) ?>
                </div>
                <div class="grupo-campo">
                  <label for="telefono">Teléfono *</label>
                  <input
                    type="tel"
                    id="telefono" data-nombre="Teléfono" data-error-formato="Escribe un teléfono dominicano válido, por ejemplo: 809-555-1234."
                    name="telefono"
                    value="<?= e($v['telefono']) ?>"
                    placeholder="(809) 000-0000"
                    autocomplete="tel"
                    required
                    pattern="(\+?1[\- ]?)?\(?(809|829|849)\)?[\- ]?[0-9]{3}[\- ]?[0-9]{4}"
                    title="Introduce un teléfono dominicano con código 809, 829 o 849."<?= atributosCampo('telefono', $errores, 'ayuda-telefono') ?>
                  />
                  <small id="ayuda-telefono" class="ayuda-campo">
                    Introduce un teléfono válido de República Dominicana, con
                    código de área.
                  </small>
                  <?= errorCampo('telefono', $errores) ?>
                </div>
                <div class="grupo-campo">
                  <label for="documento">Cédula | Pasaporte</label>
                  <input
                    type="text"
                    id="documento" data-nombre="Cédula o pasaporte" data-error-formato="Usa solo letras, números y guiones, por ejemplo: 001-1234567-8."
                    name="documento"
                    value="<?= e($v['documento']) ?>"
                    placeholder="Número de identificación"
                    autocomplete="off"
                    pattern="[A-Za-z0-9\-]+"
                    title="Introduce letras, números o guiones."<?= atributosCampo('documento', $errores, 'ayuda-documento') ?>
                  />
                  <small id="ayuda-documento" class="ayuda-campo">
                    Introduce tu número de cédula o pasaporte, sin compartir
                    información adicional.
                  </small>
                  <?= errorCampo('documento', $errores) ?>
                </div>
                <div class="grupo-campo">
                  <label for="nacimiento">Fecha de nacimiento</label>
                  <input type="date" id="nacimiento" data-nombre="Fecha de nacimiento" name="nacimiento" value="<?= e($v['nacimiento']) ?>"<?= atributosCampo('nacimiento', $errores) ?> />
                  <?= errorCampo('nacimiento', $errores) ?>
                </div>
              </div>
            </fieldset>

            <fieldset>
              <legend>Preferencias de la cita</legend>
              <div class="cuadricula-formulario">
                <div class="grupo-campo">
                  <label for="especialidad">Especialidad *</label>
                  <select id="especialidad" data-nombre="Especialidad" name="especialidad" required<?= atributosCampo('especialidad', $errores) ?>>
                    <option value="">Selecciona una especialidad</option>
                    <?= opciones(ESPECIALIDADES, $v['especialidad']) ?>
                  </select>
                  <?= errorCampo('especialidad', $errores) ?>
                </div>
                <div class="grupo-campo">
                  <label for="especialista">Especialista</label>
                  <select id="especialista" name="especialista"<?= atributosCampo('especialista', $errores) ?>>
                    <option value="">Selecciona un especialista</option>
                    <?= opciones(especialistasDe($v['especialidad']), $v['especialista']) ?>
                  </select>
                  <?= errorCampo('especialista', $errores) ?>
                </div>
                <div class="grupo-campo">
                  <label for="fecha">Fecha preferida *</label>
                  <input type="date" id="fecha" data-nombre="Fecha preferida" name="fecha" value="<?= e($v['fecha']) ?>"<?= isset($fechaOriginal) && $fechaOriginal !== null ? ' data-valor-original="' . e($fechaOriginal) . '"' : '' ?> required<?= atributosCampo('fecha', $errores) ?> />
                  <?= errorCampo('fecha', $errores) ?>
                </div>
                <div class="grupo-campo">
                  <label for="hora">Horario preferido</label>
                  <select id="hora" name="hora"<?= atributosCampo('hora', $errores) ?>>
                    <option value="">Selecciona un horario</option>
                    <?= opciones(HORARIOS, $v['hora']) ?>
                  </select>
                  <?= errorCampo('hora', $errores) ?>
                </div>
<?php if (!empty($mostrarEstado)) : ?>
                <div class="grupo-campo">
                  <label for="estado">Estado *</label>
                  <select id="estado" data-nombre="Estado" name="estado" required<?= atributosCampo('estado', $errores) ?>>
                    <?= opciones(ESTADOS, $v['estado'] !== '' ? $v['estado'] : 'pendiente') ?>
                  </select>
                  <?= errorCampo('estado', $errores) ?>
                </div>
<?php endif; ?>
                <div class="grupo-campo ancho-completo">
                  <label for="motivo">¿Cuál es el motivo de su consulta?</label>
                  <textarea
                    id="motivo"
                    name="motivo"
                    rows="4"
                    maxlength="250"
                    placeholder="Describe brevemente el motivo de tu solicitud..."<?= atributosCampo('motivo', $errores, 'contador-motivo') ?>
                  ><?= e($v['motivo']) ?></textarea>
                  <small id="contador-motivo" class="ayuda-campo contador-motivo">
                    <?= mb_strlen($v['motivo']) ?> / 250 caracteres
                  </small>
                  <?= errorCampo('motivo', $errores) ?>
                </div>
              </div>
            </fieldset>
