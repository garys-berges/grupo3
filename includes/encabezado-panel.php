<?php
/* ==========================================================
   MediCitas - Fase 3: encabezado de las páginas internas
   Variable que necesita: $tituloPagina
   ========================================================== */
$usuario = usuarioActual();
?>
<!doctype html>
<html lang="es-DO">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex" />
    <title><?= e($tituloPagina) ?> | MediCitas</title>
    <link rel="stylesheet" href="css/estilos.css" />
    <script src="js/main.js" defer></script>
    <script src="js/panel.js" defer></script>
  </head>
  <body class="pagina-panel">
    <header class="encabezado-sitio">
      <div class="contenedor contenido-encabezado">
        <a class="marca" href="panel.php" aria-label="MediCitas, panel del personal">
          <span class="marca-icono" aria-hidden="true">+</span>
          <span>Medi<span class="marca-acento">Citas</span></span>
        </a>

        <div class="usuario-panel">
          <span>Hola, <strong><?= e($usuario['nombre']) ?></strong></span>
          <form action="logout.php" method="post">
            <?= campoToken() ?>
            <button class="boton boton-pequeno boton-secundario" type="submit">Cerrar sesión</button>
          </form>
        </div>
      </div>
    </header>
