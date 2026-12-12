<?php
/* ==========================================================
   MediCitas - Fase 3: formulario público de solicitud de cita
   Al enviarlo, la solicitud se guarda en la tabla citas con
   estado "pendiente" y aparece en el panel del personal.
   ========================================================== */
require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/citas.php';
require_once __DIR__ . '/includes/vista.php';

$valores = citaVacia();
$errores = [];
$aviso = tomarMensaje();
$mostrarEstado = false;

// Especialidad elegida desde una tarjeta de la página de inicio
$especialidadElegida = $_GET['especialidad'] ?? '';
if (is_string($especialidadElegida) && isset(ESPECIALIDADES[$especialidadElegida])) {
    $valores['especialidad'] = $especialidadElegida;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores = datosDelFormulario($_POST);
    $valores['estado'] = 'pendiente';

    if (!tokenValido()) {
        $aviso = ['tipo' => 'error', 'texto' => 'La página estuvo abierta mucho tiempo. Vuelve a enviar la solicitud.'];
    } else {
        $errores = validarCita($valores);

        if ($errores) {
            $aviso = ['tipo' => 'error', 'texto' => 'Revisa los campos marcados en rojo antes de enviar la solicitud.'];
        } else {
            try {
                crearCita(conectar(), $valores);
                guardarMensaje(
                    'exito',
                    '¡Gracias, ' . $valores['nombre'] . '! Tu solicitud fue registrada. '
                    . 'El personal administrativo la revisará y te contactará para confirmar la cita.'
                );
                header('Location: solicitar-cita.php#aviso-formulario');
                exit;
            } catch (PDOException $error) {
                $aviso = ['tipo' => 'error', 'texto' => 'No pudimos registrar la solicitud en este momento. Inténtalo de nuevo más tarde.'];
            }
        }
    }
}
?>
<!doctype html>
<html lang="es-DO">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="Formulario de solicitud de cita médica de MediCitas."
    />
    <title>Solicitar cita | MediCitas</title>
    <link rel="stylesheet" href="css/estilos.css" />
    <script src="js/utilidades.js" defer></script>
    <script src="js/main.js" defer></script>
    <script src="js/funciones-alber.js" defer></script>
  </head>
  <body>
    <header class="encabezado-sitio">
      <div class="contenedor contenido-encabezado">
        <a
          class="marca"
          href="index.html"
          aria-label="MediCitas, página de inicio"
        >
          <span class="marca-icono" aria-hidden="true">+</span>
          <span>Medi<span class="marca-acento">Citas</span></span>
        </a>

        <nav class="menu-principal" aria-label="Navegación principal">
          <ul>
            <li><a class="enlace-menu" href="index.html">Inicio</a></li>
            <li>
              <a class="enlace-menu" href="index.html#especialidades"
                >Especialidades</a
              >
            </li>
            <li>
              <a class="enlace-menu" href="index.html#nosotros">Nosotros</a>
            </li>
          </ul>
        </nav>

        <a
          class="boton boton-pequeno"
          href="solicitar-cita.php"
          aria-current="page"
          >Solicitar cita</a
        >
      </div>
    </header>

    <main class="pagina-formulario">
      <section class="intro-formulario">
        <div class="contenedor">
          <span class="antetitulo">Estamos para ayudarte</span>
          <h1>Solicita tu cita médica</h1>
          <p>
            Completa el siguiente formulario con tus datos y preferencias de
            atención.
          </p>
          <a class="enlace-volver" href="index.html">← Volver al inicio</a>
        </div>
      </section>

      <section class="contenedor seccion-formulario">
        <aside class="lateral-formulario">
          <div class="icono-lateral" aria-hidden="true">+</div>
          <h2>Un paso más cerca de tu bienestar.</h2>
          <p>
            Indícanos qué tipo de atención necesitas. Nuestro personal
            administrativo podrá revisar tu solicitud.
          </p>
          <div class="recordatorio-lateral">
            <strong>Recuerda</strong>
            <p>
              La fecha y hora indicadas son preferencias. La cita estará sujeta
              a revisión y confirmación.
            </p>
          </div>
          <div class="recordatorio-lateral">
            <strong>Antes de tu consulta</strong>
            <ul>
              <li>Presenta tu cédula o pasaporte al llegar.</li>
              <li>Acude 15 minutos antes de la hora confirmada.</li>
              <li>Trae tu carné de seguro médico si aplica.</li>
            </ul>
          </div>
        </aside>

        <div class="tarjeta-formulario">
          <div class="encabezado-tarjeta">
            <div>
              <span class="antetitulo">Formulario</span>
              <h2>Datos de la solicitud</h2>
            </div>
            <span class="nota-requeridos">* Campos requeridos</span>
          </div>

          <form id="formulario-cita" action="solicitar-cita.php" method="post" novalidate>
            <?= campoToken() ?>

<?php require __DIR__ . '/includes/campos-cita.php'; ?>

            <div id="aviso-formulario" class="aviso-formulario<?= $aviso ? ' aviso-' . e($aviso['tipo']) : '' ?>" role="status" aria-live="polite"<?= $aviso ? '' : ' hidden' ?>><?= $aviso ? e($aviso['texto']) : '' ?></div>

            <div class="acciones-formulario">
              <div class="textos-acciones">
                <p>
                  Al continuar, tus datos quedarían sujetos a las políticas de
                  privacidad de la clínica.
                </p>
                <!-- Aporte: Josué Ramírez -->
                <p class="nota-academica">
                  Proyecto académico. Las solicitudes se guardan en una base
                  de datos de prueba y no corresponden a citas reales.
                </p>
              </div>
              <button class="boton" type="submit">
                Enviar solicitud <span aria-hidden="true">→</span>
              </button>
            </div>
          </form>
        </div>
      </section>
    </main>

    <footer class="pie-pagina">
      <div class="contenedor contenido-pie">
        <a class="marca marca-pie" href="index.html"
          ><span class="marca-icono" aria-hidden="true">+</span
          ><span>Medi<span class="marca-acento">Citas</span></span></a
        >
        <p>Tu salud merece una atención organizada.</p>
        <small>© 2026 MediCitas. Proyecto DAW Grupo # 3 · UAPA</small>
        <a class="enlace-acceso" href="login.php">Acceso del personal</a>
      </div>
    </footer>
  </body>
</html>
