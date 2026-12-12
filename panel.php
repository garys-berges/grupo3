<?php
/* ==========================================================
   MediCitas - Fase 3: panel del personal (listado de citas)
   ========================================================== */
require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/citas.php';

requerirSesion();

$tituloPagina = 'Panel de citas';
$aviso = tomarMensaje();
$filtro = is_string($_GET['estado'] ?? null) ? $_GET['estado'] : '';
$filtro = isset(ESTADOS[$filtro]) ? $filtro : '';

try {
    $conexion = conectar();
    $citas = listarCitas($conexion, $filtro);
    $conteo = contarCitasPorEstado($conexion);
} catch (PDOException $error) {
    $citas = [];
    $conteo = array_fill_keys(array_keys(ESTADOS), 0);
    $aviso = ['tipo' => 'error', 'texto' => 'No se pudo conectar con la base de datos. Revisa que MySQL esté encendido en XAMPP.'];
}

// Muestra una fecha "aaaa-mm-dd" como "dd/mm/aaaa".
function fechaCorta(?string $fecha): string
{
    return $fecha ? date('d/m/Y', strtotime($fecha)) : '';
}

require __DIR__ . '/includes/encabezado-panel.php';
?>
    <main class="contenedor contenido-panel">
      <div class="encabezado-panel">
        <div>
          <span class="antetitulo">Panel del personal</span>
          <h1>Bienvenido, <?= e($usuario['nombre']) ?></h1>
          <p>Desde aquí puedes revisar, agregar, editar y eliminar las solicitudes de cita.</p>
        </div>
        <a class="boton" href="cita-formulario.php">Agregar cita <span aria-hidden="true">+</span></a>
      </div>

      <?php if ($aviso) : ?>
        <div class="aviso-formulario aviso-<?= e($aviso['tipo']) ?>" role="status"><?= e($aviso['texto']) ?></div>
      <?php endif; ?>

      <nav class="filtros-estado" aria-label="Filtrar citas por estado">
        <a href="panel.php"<?= $filtro === '' ? ' aria-current="page"' : '' ?>>
          Todas <span><?= array_sum($conteo) ?></span>
        </a>
        <?php foreach (ESTADOS as $clave => $nombre) : ?>
          <a href="panel.php?estado=<?= e($clave) ?>"<?= $filtro === $clave ? ' aria-current="page"' : '' ?>>
            <?= e($nombre) ?> <span><?= $conteo[$clave] ?></span>
          </a>
        <?php endforeach; ?>
      </nav>

      <?php if (!$citas) : ?>
        <p class="sin-resultados">No hay citas<?= $filtro !== '' ? ' con estado ' . e(mb_strtolower(ESTADOS[$filtro])) : ' registradas' ?>.</p>
      <?php else : ?>
        <div class="tabla-contenedor">
          <table class="tabla-citas">
            <caption class="solo-lectores">Listado de citas</caption>
            <thead>
              <tr>
                <th scope="col">Paciente</th>
                <th scope="col">Contacto</th>
                <th scope="col">Especialidad</th>
                <th scope="col">Fecha y horario</th>
                <th scope="col">Estado</th>
                <th scope="col"><span class="solo-lectores">Acciones</span></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($citas as $cita) : ?>
                <?php $paciente = $cita['nombre'] . ' ' . $cita['apellido']; ?>
                <tr>
                  <td data-titulo="Paciente">
                    <strong><?= e($paciente) ?></strong>
                    <?php if ($cita['motivo']) : ?>
                      <small><?= e($cita['motivo']) ?></small>
                    <?php endif; ?>
                  </td>
                  <td data-titulo="Contacto">
                    <?= e($cita['correo']) ?>
                    <small><?= e($cita['telefono']) ?></small>
                  </td>
                  <td data-titulo="Especialidad">
                    <?= e(ESPECIALIDADES[$cita['especialidad']] ?? $cita['especialidad']) ?>
                    <small><?= e(nombreEspecialista($cita['especialista'])) ?></small>
                  </td>
                  <td data-titulo="Fecha y horario">
                    <?= e(fechaCorta($cita['fecha'])) ?>
                    <small><?= e(HORARIOS[$cita['horario']] ?? 'Sin horario') ?></small>
                  </td>
                  <td data-titulo="Estado">
                    <span class="etiqueta-estado estado-<?= e($cita['estado']) ?>"><?= e(ESTADOS[$cita['estado']]) ?></span>
                  </td>
                  <td class="acciones-tabla">
                    <a class="boton-tabla" href="cita-formulario.php?id=<?= (int) $cita['id'] ?>">
                      Editar<span class="solo-lectores"> la cita de <?= e($paciente) ?></span>
                    </a>
                    <form action="cita-eliminar.php" method="post" class="formulario-eliminar" data-paciente="<?= e($paciente) ?>">
                      <?= campoToken() ?>
                      <input type="hidden" name="id" value="<?= (int) $cita['id'] ?>" />
                      <button class="boton-tabla boton-eliminar" type="submit">
                        Eliminar<span class="solo-lectores"> la cita de <?= e($paciente) ?></span>
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </main>

    <!-- Ventana de confirmación para eliminar una cita -->
    <dialog id="modal-eliminar" class="modal" aria-labelledby="modal-eliminar-titulo" aria-describedby="modal-eliminar-texto">
      <div class="modal-contenido">
        <span class="modal-icono" aria-hidden="true">!</span>
        <h2 id="modal-eliminar-titulo">Eliminar cita</h2>
        <p id="modal-eliminar-texto">
          ¿Seguro que deseas eliminar la cita de <strong id="modal-eliminar-paciente"></strong>?
          Esta acción no se puede deshacer.
        </p>
        <div class="modal-acciones">
          <button type="button" class="boton boton-secundario" data-cerrar-modal>Cancelar</button>
          <button type="button" class="boton boton-peligro" id="modal-eliminar-confirmar">Sí, eliminar</button>
        </div>
      </div>
    </dialog>
  </body>
</html>
