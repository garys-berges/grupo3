<?php
/* ==========================================================
   MediCitas - Fase 3: conexión a la base de datos
   Los valores por defecto son los de XAMPP (usuario root sin
   contraseña). Si tu servidor usa otros datos, crea el archivo
   config/conexion.local.php (no se sube al repositorio) con:

   <?php
   return ['usuario' => 'tu_usuario', 'clave' => 'tu_clave'];
   ========================================================== */

function conectar(): PDO
{
    static $conexion = null;

    if ($conexion === null) {
        $configuracion = [
            'host'    => 'localhost',
            'base'    => 'medicitas',
            'usuario' => 'root',
            'clave'   => '',
        ];

        $archivoLocal = __DIR__ . '/conexion.local.php';
        if (is_file($archivoLocal)) {
            $configuracion = array_merge($configuracion, require $archivoLocal);
        }

        $dsn = 'mysql:host=' . $configuracion['host']
            . ';dbname=' . $configuracion['base']
            . ';charset=utf8mb4';

        $conexion = new PDO($dsn, $configuracion['usuario'], $configuracion['clave'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    return $conexion;
}
