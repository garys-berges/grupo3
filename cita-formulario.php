<?php
/* ==========================================================
   MediCitas - Fase 3: agregar o editar una cita desde el panel
   Sin ?id= se agrega una cita nueva; con ?id= se edita.
   ========================================================== */
require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/citas.php';
require_once __DIR__ . '/includes/vista.php';

requerirSesion();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
$esEdicion = $id !== null;
$tituloPagina = $esEdicion ? 'Editar cita' : 'Agregar cita';
$valores = citaVacia();
$valores['estado'] = 'pendiente';
$errores = [];
$aviso = null;
$fechaOriginal = null;
$mostrarEstado = true;

try {
    $conexion = conectar();

    if ($esEdicion) {
        $cita = obtenerCita($conexion, $id);
        if ($cita === null) {
            guardarMensaje('error', 'La cita que intentas editar no existe.');
            header('Location: panel.php');
            exit;
        }
        $valores = citaParaFormulario($cita);
        $fechaOriginal = $cita['fecha'];
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $valores = datosDelFormulario($_POST);

        if (!tokenValido()) {
            $aviso = ['tipo' => 'error', 'texto' => 'La página estuvo abierta mucho tiempo. Vuelve a guardar los cambios.'];
        } else {
            $errores = validarCita($valores, $fechaOriginal, true);

            if ($errores) {
                $aviso = ['tipo' => 'error', 'texto' => 'Revisa los campos marcados en rojo antes de guardar.'];
            } else {
                $paciente = $valores['nombre'] . ' ' . $valores['apellido'];
                if ($esEdicion) {
                    actualizarCita($conexion, $id, $valores);
                    guardarMensaje('exito', 'Se actualizó la cita de ' . $paciente . '.');
                } else {
                    crearCita($conexion, $valores);
                    guardarMensaje('exito', 'Se agregó la cita de ' . $paciente . '.');
                }
                header('Location: panel.php');
                exit;
            }
        }
    }
} catch (PDOException $error) {
    $aviso = ['tipo' => 'error', 'texto' => 'No se pudo conectar con la base de datos. Revisa que MySQL esté encendido en XAMPP.'];
}

require __DIR__ . '/includes/encabezado-panel.php';
?>
    <main class="contenedor contenido-panel">
      <a class="enlace-volver" href="panel.php">← Volver al panel</a>

      <div class="tarjeta-formulario">
        <div class="encabezado-tarjeta">
          <div>
            <span class="antetitulo">Panel del personal</span>
            <h1><?= e($tituloPagina) ?></h1>
          </div>
          <span class="nota-requeridos">* Campos requeridos</span>
        </div>

        <form id="formulario-cita" action="cita-formulario.php<?= $esEdicion ? '?id=' . $id : '' ?>" method="post" novalidate>
          <?= campoToken() ?>

<?php require __DIR__ . '/includes/campos-cita.php'; ?>

          <div id="aviso-formulario" class="aviso-formulario<?= $aviso ? ' aviso-' . e($aviso['tipo']) : '' ?>" role="status" aria-live="polite"<?= $aviso ? '' : ' hidden' ?>><?= $aviso ? e($aviso['texto']) : '' ?></div>

          <div class="acciones-formulario">
            <a class="enlace-volver" href="panel.php">Cancelar</a>
            <button class="boton" type="submit">
              <?= $esEdicion ? 'Guardar cambios' : 'Agregar cita' ?> <span aria-hidden="true">→</span>
            </button>
          </div>
        </form>
      </div>
    </main>
  </body>
</html>
