<?php
/* ==========================================================
   MediCitas - Fase 3: cerrar sesión
   ========================================================== */
require_once __DIR__ . '/includes/sesion.php';

// Solo se cierra la sesión desde el botón del panel
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !tokenValido()) {
    header('Location: panel.php');
    exit;
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
}
session_destroy();

// Se abre una sesión nueva solo para mostrar el aviso en el login
session_start();
guardarMensaje('exito', 'Cerraste sesión correctamente.');
header('Location: login.php');
exit;
