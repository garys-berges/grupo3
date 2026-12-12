<?php
/* ==========================================================
   MediCitas - Fase 3: listas de opciones del formulario
   Son las mismas que usa js/main.js en el navegador.
   ========================================================== */

const ESPECIALIDADES = [
    'cardiologia'      => 'Cardiología',
    'pediatria'        => 'Pediatría',
    'dermatologia'     => 'Dermatología',
    'ginecologia'      => 'Ginecología',
    'medicina-general' => 'Medicina general',
];

const ESPECIALISTAS = [
    'cardiologia' => [
        'dr-carlos-mendez'   => 'Dr. Carlos Méndez',
        'dra-patricia-gomez' => 'Dra. Patricia Gómez',
    ],
    'pediatria' => [
        'dra-laura-rodriguez' => 'Dra. Laura Rodríguez',
        'dr-miguel-castro'    => 'Dr. Miguel Castro',
    ],
    'dermatologia' => [
        'dra-sofia-perez' => 'Dra. Sofía Pérez',
        'dr-andres-luna'  => 'Dr. Andrés Luna',
    ],
    'ginecologia' => [
        'dra-claudia-morales' => 'Dra. Claudia Morales',
        'dra-elena-vargas'    => 'Dra. Elena Vargas',
    ],
    'medicina-general' => [
        'dr-jorge-santos'   => 'Dr. Jorge Santos',
        'dra-maria-herrera' => 'Dra. María Herrera',
    ],
];

const SIN_PREFERENCIA = 'sin-preferencia';

const HORARIOS = [
    '08:00-10:00' => '8:00 a. m. - 10:00 a. m.',
    '10:00-12:00' => '10:00 a. m. - 12:00 p. m.',
    '13:00-15:00' => '1:00 p. m. - 3:00 p. m.',
    '15:00-17:00' => '3:00 p. m. - 5:00 p. m.',
];

const ESTADOS = [
    'pendiente'  => 'Pendiente',
    'confirmada' => 'Confirmada',
    'cancelada'  => 'Cancelada',
];

// Especialistas disponibles para un área, más la opción "Sin preferencia".
function especialistasDe(string $especialidad): array
{
    return (ESPECIALISTAS[$especialidad] ?? []) + [SIN_PREFERENCIA => 'Sin preferencia'];
}

// Nombre legible de un especialista a partir de su clave.
function nombreEspecialista(?string $clave): string
{
    if ($clave === null || $clave === '') {
        return '';
    }
    foreach (ESPECIALISTAS as $lista) {
        if (isset($lista[$clave])) {
            return $lista[$clave];
        }
    }
    return $clave === SIN_PREFERENCIA ? 'Sin preferencia' : $clave;
}
