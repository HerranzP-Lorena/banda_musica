<?php
// ====================================================================
// 1. INICIALIZACIÓN DE LA SESIÓN
// ====================================================================
// Necesitamos reanudar la sesión activa en este script para poder destruirla.
// Como en este archivo no cargamos 'db.php', iniciamos la sesión manualmente.
session_start();

// ====================================================================
// 2. DESTRUCCIÓN DE DATOS (SEGURIDAD TFG)
// ====================================================================
// Paso 1: Vaciamos todas las variables asociadas a la sesión actual 
// (eliminamos $_SESSION['usuario_logueado'], $_SESSION['rol'], etc.).
session_unset();

// Paso 2: Destruimos la sesión por completo en el servidor.
// Esto garantiza que la "caja fuerte" temporal del usuario se elimine,
// evitando que alguien acceda al historial del navegador para entrar sin clave.
session_destroy();

// ====================================================================
// 3. REDIRECCIÓN DE SALIDA
// ====================================================================
// Devolvemos al usuario a la pantalla fotográfica de acceso principal.
header("Location: login.php");
exit(); // Cortamos cualquier ejecución posterior por precaución.
?>