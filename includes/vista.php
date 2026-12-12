<?php
/* ==========================================================
   MediCitas - Fase 3: ayudas para mostrar formularios
   ========================================================== */

// Atributos de un campo: descripción accesible y marca de error.
function atributosCampo(string $campo, array $errores, string $ayuda = ''): string
{
    $describe = trim($ayuda . (isset($errores[$campo]) ? ' error-' . $campo : ''));
    $atributos = $describe !== '' ? ' aria-describedby="' . e($describe) . '"' : '';

    if (isset($errores[$campo])) {
        $atributos .= ' class="campo-invalido" aria-invalid="true"';
    }
    return $atributos;
}

// Mensaje de error debajo de un campo (mismo formato que usa js/main.js).
function errorCampo(string $campo, array $errores): string
{
    if (!isset($errores[$campo])) {
        return '';
    }
    return '<p class="mensaje-error" id="error-' . e($campo) . '">' . e($errores[$campo]) . '</p>';
}

// Opciones de un <select> con la opción elegida marcada.
function opciones(array $lista, string $seleccionado): string
{
    $html = '';
    foreach ($lista as $valor => $texto) {
        $marcada = (string) $valor === $seleccionado ? ' selected' : '';
        $html .= '<option value="' . e($valor) . '"' . $marcada . '>' . e($texto) . '</option>';
    }
    return $html;
}
