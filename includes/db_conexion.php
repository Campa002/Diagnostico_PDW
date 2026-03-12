<?php
/*
 * includes/db_conexion.php
 * Conexión a MySQL con mysqli
 * Se incluye en todos los scripts PHP con require_once
 */

define('DB_HOST',   'localhost');
define('DB_USUARIO','root');
define('DB_CLAVE',  '');            // vacío por defecto en XAMPP
define('DB_NOMBRE', 'voces_memoria');

$conexion = mysqli_connect(DB_HOST, DB_USUARIO, DB_CLAVE, DB_NOMBRE);

if (!$conexion) {
    die('
      <div style="font-family:sans-serif;background:#8b1a1a;color:#fff;padding:2rem;margin:2rem;border-radius:6px;">
        <strong>Error de conexión a la base de datos:</strong><br>
        ' . mysqli_connect_error() . '<br><br>
        <small>Verificá que XAMPP esté corriendo y que la BD "voces_memoria" exista.</small>
      </div>
    ');
}

// UTF-8 para soportar tildes y ñ
mysqli_set_charset($conexion, 'utf8');
?>