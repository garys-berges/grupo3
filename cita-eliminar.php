<?php
/* ==========================================================
   MediCitas - Fase 3: eliminar una cita desde el panel
   Solo acepta formularios enviados por POST desde el panel.
   ========================================================== */
require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/citas.php';

requerirSesion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !tokenValido()) {
    header('Location: panel.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

try {
    if ($id && eliminarCita(conectar(), $id)) {
        guardarMensaje('exito', 'La cita se eliminó correctamente.');
    } else {
        guardarMensaje('error', 'La cita que intentas eliminar no existe.');
    }
} catch (PDOException $error) {
    guardarMensaje('error', 'No se pudo eliminar la cita. Inténtalo de nuevo.');
}

header('Location: panel.php');
exit;
