<?php
/* ==========================================================
   MediCitas - Fase 3: inicio de sesión del personal
   ========================================================== */
require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/sesion.php';

// Si ya inició sesión, va directo al panel
if (usuarioActual() !== null) {
    header('Location: panel.php');
    exit;
}

$usuarioEscrito = '';
$error = '';
$aviso = tomarMensaje();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarioEscrito = trim((string) ($_POST['usuario'] ?? ''));
    $clave = (string) ($_POST['clave'] ?? '');

    if (!tokenValido()) {
        $error = 'La página estuvo abierta mucho tiempo. Inténtalo de nuevo.';
    } elseif ($usuarioEscrito === '' || $clave === '') {
        $error = 'Escribe tu usuario y tu contraseña.';
    } else {
        try {
            $consulta = conectar()->prepare('SELECT id, nombre, usuario, clave FROM usuarios WHERE usuario = :usuario');
            $consulta->execute([':usuario' => $usuarioEscrito]);
            $encontrado = $consulta->fetch();

            if ($encontrado && password_verify($clave, $encontrado['clave'])) {
                // Nueva sesión al entrar, para mayor seguridad
                session_regenerate_id(true);
                $_SESSION['usuario'] = [
                    'id'      => (int) $encontrado['id'],
                    'nombre'  => $encontrado['nombre'],
                    'usuario' => $encontrado['usuario'],
                ];
                header('Location: panel.php');
                exit;
            }
            $error = 'Usuario o contraseña incorrectos.';
        } catch (PDOException $excepcion) {
            $error = 'No se pudo conectar con la base de datos. Revisa que MySQL esté encendido en XAMPP.';
        }
    }
}
?>
<!doctype html>
<html lang="es-DO">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex" />
    <title>Acceso del personal | MediCitas</title>
    <link rel="stylesheet" href="css/estilos.css" />
  </head>
  <body class="pagina-login">
    <main class="contenedor-login">
      <a class="marca" href="index.html" aria-label="MediCitas, página de inicio">
        <span class="marca-icono" aria-hidden="true">+</span>
        <span>Medi<span class="marca-acento">Citas</span></span>
      </a>

      <div class="tarjeta-login">
        <span class="antetitulo">Personal administrativo</span>
        <h1>Iniciar sesión</h1>
        <p>Accede al panel para gestionar las solicitudes de cita.</p>

        <?php if ($aviso) : ?>
          <div class="aviso-formulario aviso-<?= e($aviso['tipo']) ?>" role="status"><?= e($aviso['texto']) ?></div>
        <?php endif; ?>

        <?php if ($error !== '') : ?>
          <div class="aviso-formulario aviso-error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form action="login.php" method="post" class="formulario-login">
          <?= campoToken() ?>
          <div class="grupo-campo">
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" value="<?= e($usuarioEscrito) ?>" autocomplete="username" required autofocus />
          </div>
          <div class="grupo-campo">
            <label for="clave">Contraseña</label>
            <input type="password" id="clave" name="clave" autocomplete="current-password" required />
          </div>
          <button class="boton" type="submit">Entrar <span aria-hidden="true">→</span></button>
        </form>

        <a class="enlace-volver" href="index.html">← Volver al sitio</a>
      </div>
    </main>
  </body>
</html>
