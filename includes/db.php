<?php
// ====================================================================
// 1. INICIALIZACIÓN DE LA SESIÓN (MEMORIA DEL SISTEMA)
// ====================================================================
// IMPORTANTE: session_start() debe ser siempre la primera instrucción de PHP.
// No puede haber ni un solo espacio en blanco o etiqueta HTML antes de esta línea, 
// o las variables de sesión (como el login del usuario) fallarán estrepitosamente.
session_start();

// ====================================================================
// 2. CREDENCIALES DE CONEXIÓN A LA BASE DE DATOS
// ====================================================================
// Parámetros de acceso al servidor local (XAMPP/MAMP/WAMP)
$servidor = getenv('DB_HOST');
$usuario  = getenv('DB_USER');
$password = getenv('DB_PASS');
$database = getenv('DB_NAME');

// ====================================================================
// 3. ESTABLECIMIENTO DE LA CONEXIÓN
// ====================================================================
// Usamos la librería mysqli (MySQL Improved) para abrir la pasarela con la base de datos.
// El orden estricto de los parámetros es: servidor, usuario, contraseña, nombre_bd.
$db = mysqli_connect($servidor, $usuario, $password, $database, (int)getenv('DB_PORT'));
// ====================================================================
// 4. VERIFICACIÓN Y MANEJO DE ERRORES (SEGURIDAD)
// ====================================================================
// Si la conexión falla (por ejemplo, si el servidor XAMPP está apagado),
// detenemos todo el sistema inmediatamente con die() para evitar que se carguen 
// páginas rotas o se exponga código interno al usuario.
if (!$db) {
    die("Error crítico de conexión a la base de datos: " . mysqli_connect_error());
}

// ====================================================================
// 5. CODIFICACIÓN DE CARACTERES (COMPATIBILIDAD MODERNA)
// ====================================================================
// SEGURIDAD TFG: Usamos 'utf8mb4' en lugar de 'utf8' normal. 
// Esto garantiza que la base de datos lea y escriba correctamente tildes, la 'ñ', 
// e incluso emojis (🎵, 🗑️, ✅) sin romperse o corromper los datos guardados.
mysqli_set_charset($db, "utf8mb4");

?>