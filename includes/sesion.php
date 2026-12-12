<?php
/* ==========================================================
   MediCitas - Fase 3: sesión y funciones de apoyo
   ========================================================== */

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

// Escapa un texto antes de mostrarlo en la página.
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// Devuelve el usuario que inició sesión, o null si no hay sesión.
function usuarioActual(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

// Si no hay sesión, envía al usuario a la página de inicio de sesión.
function requerirSesion(): void
{
    if (usuarioActual() === null) {
        header('Location: login.php');
        exit;
    }
}

// Token que protege los formularios contra envíos falsos.
function tokenFormulario(): string
{
    if (empty($_SESSION['token'])) {
        $_SESSION['token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['token'];
}

function campoToken(): string
{
    return '<input type="hidden" name="token" value="' . e(tokenFormulario()) . '" />';
}

function tokenValido(): bool
{
    $enviado = $_POST['token'] ?? '';
    return is_string($enviado) && hash_equals(tokenFormulario(), $enviado);
}

// Guarda un mensaje para mostrarlo en la siguiente página.
function guardarMensaje(string $tipo, string $texto): void
{
    $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
}

// Devuelve el mensaje guardado y lo borra para que se muestre una sola vez.
function tomarMensaje(): ?array
{
    $mensaje = $_SESSION['mensaje'] ?? null;
    unset($_SESSION['mensaje']);
    return $mensaje;
}
