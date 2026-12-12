<?php
/* ==========================================================
   MediCitas - Fase 3: validación y operaciones de las citas
   ========================================================== */

require_once __DIR__ . '/catalogos.php';

const CAMPOS_CITA = [
    'nombre', 'apellido', 'correo', 'telefono', 'documento', 'nacimiento',
    'especialidad', 'especialista', 'fecha', 'hora', 'motivo', 'estado',
];

// Valores vacíos para un formulario nuevo.
function citaVacia(): array
{
    return array_fill_keys(CAMPOS_CITA, '');
}

// Toma los datos enviados por el formulario y les quita espacios sobrantes.
function datosDelFormulario(array $entrada): array
{
    $datos = citaVacia();
    foreach (CAMPOS_CITA as $campo) {
        $valor = $entrada[$campo] ?? '';
        $datos[$campo] = is_string($valor) ? trim($valor) : '';
    }
    return $datos;
}

// Convierte una fila de la base de datos al formato del formulario.
function citaParaFormulario(array $fila): array
{
    $datos = citaVacia();
    foreach (CAMPOS_CITA as $campo) {
        $columna = $campo === 'hora' ? 'horario' : $campo;
        $datos[$campo] = (string) ($fila[$columna] ?? '');
    }
    return $datos;
}

// Revisa que una fecha "aaaa-mm-dd" exista en el calendario.
function fechaValida(string $valor): ?DateTimeImmutable
{
    $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
    return ($fecha && $fecha->format('Y-m-d') === $valor) ? $fecha : null;
}

/*
 * Valida los datos de una cita y devuelve los errores por campo.
 * - $fechaOriginal: al editar, permite conservar una fecha ya pasada.
 * - $conEstado: el panel también valida el estado de la cita.
 */
function validarCita(array $datos, ?string $fechaOriginal = null, bool $conEstado = false): array
{
    $errores = [];
    $hoy = new DateTimeImmutable('today');
    $patronNombre = "/^\p{L}+([ '\-]\p{L}+)*$/u";

    foreach (['nombre' => 'El nombre', 'apellido' => 'El apellido'] as $campo => $etiqueta) {
        $valor = $datos[$campo];
        $largo = mb_strlen($valor);
        if ($valor === '') {
            $errores[$campo] = "$etiqueta es obligatorio.";
        } elseif (!preg_match($patronNombre, $valor)) {
            $errores[$campo] = "$etiqueta solo puede contener letras, espacios, apóstrofes o guiones.";
        } elseif ($largo < 2 || $largo > 50) {
            $errores[$campo] = "$etiqueta debe tener entre 2 y 50 caracteres.";
        }
    }

    if ($datos['correo'] === '') {
        $errores['correo'] = 'El correo electrónico es obligatorio.';
    } elseif (strlen($datos['correo']) > 254 || !filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
        $errores['correo'] = 'Escribe un correo válido, por ejemplo: nombre@correo.com';
    }

    $patronTelefono = '/^(\+?1[\- ]?)?\(?(809|829|849)\)?[\- ]?[0-9]{3}[\- ]?[0-9]{4}$/';
    if ($datos['telefono'] === '') {
        $errores['telefono'] = 'El teléfono es obligatorio.';
    } elseif (!preg_match($patronTelefono, $datos['telefono'])) {
        $errores['telefono'] = 'Escribe un teléfono dominicano válido, por ejemplo: 809-555-1234.';
    }

    $documento = $datos['documento'];
    if ($documento !== '') {
        if (!preg_match('/^[A-Za-z0-9\-]+$/', $documento)) {
            $errores['documento'] = 'Usa solo letras, números y guiones.';
        } elseif (preg_match('/^[0-9\-]+$/', $documento)) {
            if (strlen(str_replace('-', '', $documento)) !== 11) {
                $errores['documento'] = 'La cédula debe tener 11 dígitos.';
            }
        } elseif (strlen($documento) < 6 || strlen($documento) > 15) {
            $errores['documento'] = 'El pasaporte debe tener entre 6 y 15 caracteres.';
        }
    }

    if ($datos['nacimiento'] !== '') {
        $nacimiento = fechaValida($datos['nacimiento']);
        if (!$nacimiento || $nacimiento < $hoy->modify('-120 years')) {
            $errores['nacimiento'] = 'Introduce una fecha de nacimiento válida.';
        } elseif ($nacimiento > $hoy) {
            $errores['nacimiento'] = 'La fecha de nacimiento no puede ser futura.';
        }
    }

    if (!isset(ESPECIALIDADES[$datos['especialidad']])) {
        $errores['especialidad'] = 'Selecciona una especialidad.';
    } elseif ($datos['especialista'] !== ''
        && !isset(especialistasDe($datos['especialidad'])[$datos['especialista']])) {
        $errores['especialista'] = 'El especialista no corresponde a la especialidad elegida.';
    }

    if ($datos['fecha'] === '') {
        $errores['fecha'] = 'La fecha preferida es obligatoria.';
    } else {
        $fecha = fechaValida($datos['fecha']);
        $conservaFecha = $fechaOriginal !== null && $datos['fecha'] === $fechaOriginal;
        if (!$fecha) {
            $errores['fecha'] = 'Introduce una fecha válida.';
        } elseif ($fecha < $hoy && !$conservaFecha) {
            $errores['fecha'] = 'La fecha preferida no puede ser anterior a hoy.';
        } elseif ($fecha > $hoy->modify('+12 months')) {
            $errores['fecha'] = 'La fecha no puede superar los 12 meses de anticipación.';
        }
    }

    if ($datos['hora'] !== '' && !isset(HORARIOS[$datos['hora']])) {
        $errores['hora'] = 'Selecciona un horario de la lista.';
    }

    $largoMotivo = mb_strlen($datos['motivo']);
    if ($datos['motivo'] !== '' && ($largoMotivo < 10 || $largoMotivo > 250)) {
        $errores['motivo'] = 'El motivo debe tener entre 10 y 250 caracteres.';
    }

    if ($conEstado && !isset(ESTADOS[$datos['estado']])) {
        $errores['estado'] = 'Selecciona un estado.';
    }

    return $errores;
}

/* ---------- Operaciones con la base de datos (CRUD) ---------- */

// Valores para guardar: los campos opcionales vacíos se guardan como NULL.
function parametrosCita(array $datos): array
{
    $opcional = fn (string $valor) => $valor === '' ? null : $valor;

    return [
        ':nombre'       => $datos['nombre'],
        ':apellido'     => $datos['apellido'],
        ':correo'       => $datos['correo'],
        ':telefono'     => $datos['telefono'],
        ':documento'    => $opcional($datos['documento']),
        ':nacimiento'   => $opcional($datos['nacimiento']),
        ':especialidad' => $datos['especialidad'],
        ':especialista' => $opcional($datos['especialista']),
        ':fecha'        => $datos['fecha'],
        ':horario'      => $opcional($datos['hora']),
        ':motivo'       => $opcional($datos['motivo']),
        ':estado'       => $datos['estado'] !== '' ? $datos['estado'] : 'pendiente',
    ];
}

function crearCita(PDO $conexion, array $datos): int
{
    $sql = 'INSERT INTO citas
              (nombre, apellido, correo, telefono, documento, nacimiento,
               especialidad, especialista, fecha, horario, motivo, estado)
            VALUES
              (:nombre, :apellido, :correo, :telefono, :documento, :nacimiento,
               :especialidad, :especialista, :fecha, :horario, :motivo, :estado)';
    $conexion->prepare($sql)->execute(parametrosCita($datos));
    return (int) $conexion->lastInsertId();
}

function listarCitas(PDO $conexion, string $estado = ''): array
{
    if (isset(ESTADOS[$estado])) {
        $consulta = $conexion->prepare('SELECT * FROM citas WHERE estado = :estado ORDER BY fecha, horario');
        $consulta->execute([':estado' => $estado]);
        return $consulta->fetchAll();
    }
    return $conexion->query('SELECT * FROM citas ORDER BY fecha, horario')->fetchAll();
}

function contarCitasPorEstado(PDO $conexion): array
{
    $conteo = array_fill_keys(array_keys(ESTADOS), 0);
    foreach ($conexion->query('SELECT estado, COUNT(*) AS total FROM citas GROUP BY estado') as $fila) {
        $conteo[$fila['estado']] = (int) $fila['total'];
    }
    return $conteo;
}

function obtenerCita(PDO $conexion, int $id): ?array
{
    $consulta = $conexion->prepare('SELECT * FROM citas WHERE id = :id');
    $consulta->execute([':id' => $id]);
    return $consulta->fetch() ?: null;
}

function actualizarCita(PDO $conexion, int $id, array $datos): void
{
    $sql = 'UPDATE citas SET
              nombre = :nombre, apellido = :apellido, correo = :correo,
              telefono = :telefono, documento = :documento, nacimiento = :nacimiento,
              especialidad = :especialidad, especialista = :especialista,
              fecha = :fecha, horario = :horario, motivo = :motivo, estado = :estado
            WHERE id = :id';
    $parametros = parametrosCita($datos);
    $parametros[':id'] = $id;
    $conexion->prepare($sql)->execute($parametros);
}

function eliminarCita(PDO $conexion, int $id): bool
{
    $consulta = $conexion->prepare('DELETE FROM citas WHERE id = :id');
    $consulta->execute([':id' => $id]);
    return $consulta->rowCount() > 0;
}
