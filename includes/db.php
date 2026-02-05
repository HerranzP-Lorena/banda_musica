
<?php
// INICIO DE SESIÓN: Esto activa la memoria de la web para mensajes y login
// Debe ser la PRIMERA línea, antes de cualquier HTML o espacio en blanco
session_start();

// Parámetros de conexión a la base de datos
$servidor = "localhost";
$usuario = "root";
$password = "";
$database = "banda_musica";

// Intentamos conectar a la base de datos usando la librería mysqli
// El orden de los parámetros es importante: servidor, usuario, contraseña, nombre_bd
$db = mysqli_connect($servidor, $usuario, $password, $database);

// Establecemos la codificación de caracteres a UTF-8 para que se vean bien las tildes, la ñ, etc.
mysqli_set_charset($db, "utf8");

// Verificación de la conexión
if (!$db) {
        // Si la conexión falla, detenemos la ejecución del script y mostramos el error

    die("Error crítico de conexión: " . mysqli_connect_error());
}
?>