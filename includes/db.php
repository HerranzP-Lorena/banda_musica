<?php
// Parámetros de conexión a la base de datos (Entorno local)
$servidor = "localhost";
$usuario = "root";
$password = "";
$database = "banda_musica";

// Intentamos conectar a la base de datos usando la librería mysqli
// El orden de los parámetros es importante: servidor, usuario, contraseña, nombre_bd
$db = mysqli_connect($servidor, $usuario, $password, $database);

// Establecemos la codificación de caracteres a UTF-8
// Esto es fundamental para que se vean bien las tildes y la letra ñ
mysqli_set_charset($db, "utf8");

// Verificación de la conexión
if (!$db) {
    // Si la conexión falla, detenemos la ejecución del script y mostramos el error
    die("Error crítico de conexión: " . mysqli_connect_error());
}
?>