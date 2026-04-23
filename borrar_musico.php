<?php
// ====================================================================
// 1. INCLUSIÓN DE ARCHIVOS Y VERIFICACIÓN DE SESIÓN
// ====================================================================
// Conectamos con la base de datos y cargamos la sesión del usuario.
include 'includes/db.php';

// Si alguien intenta acceder a este archivo escribiendo la ruta en el navegador sin estar logueado, lo expulsamos al login.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit(); // Cortamos la ejecución por seguridad.
}

// ====================================================================
// 2. CONTROL DE ACCESO (CANDADO DE SEGURIDAD BASADO EN ROLES)
// ====================================================================
// Recuperamos el rol del usuario actual.
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// Verificamos que solo los roles con permisos de gestión puedan borrar músicos.
// Si es un 'Músico' raso u otro rol sin privilegios, lo devolvemos al panel principal.
if ($rol != 'Administrador' && $rol != 'admin' && $rol != 'Directiva') {
    header("Location: index.php");
    exit();
}

// ====================================================================
// 3. LÓGICA DE BORRADO DEL MÚSICO Y SEGURIDAD
// ====================================================================
// Comprobamos si hemos recibido el parámetro 'id' a través de la barra de direcciones (URL).
if (isset($_GET['id'])) {
    
    // SEGURIDAD AVANZADA TFG: Forzamos que el ID recibido sea estrictamente un número entero usando (int).
    // Esto neutraliza cualquier intento de Inyección SQL si un usuario malintencionado modifica la URL.
    $id_musico = (int)$_GET['id'];
    
    // Preparamos la consulta SQL para eliminar el registro.
    // IMPORTANTE: El filtro WHERE es vital para borrar únicamente al músico con ese ID exacto.
    $query = "DELETE FROM musicos WHERE id_musico = $id_musico";
    
    // Ejecutamos la orden de borrado en la base de datos.
    $result = mysqli_query($db, $query);
    
    // ====================================================================
    // 4. GESTIÓN DE NOTIFICACIONES (MENSAJES FLASH) Y REDIRECCIÓN
    // ====================================================================
    // Verificamos si la base de datos ha ejecutado la consulta correctamente.
    if ($result) {
        // Operación exitosa: preparamos el mensaje verde para el usuario.
        $_SESSION['mensaje'] = "Músico eliminado de la base de datos. 🗑️";
        $_SESSION['tipo_mensaje'] = "exito";
    } else {
        // Error en la base de datos: capturamos el fallo técnico y preparamos el mensaje rojo.
        $_SESSION['mensaje'] = "Error al intentar borrar: " . mysqli_error($db);
        $_SESSION['tipo_mensaje'] = "error";
    }
    
    // Finalmente, redirigimos al usuario de vuelta al listado principal de la plantilla.
    header("Location: musicos.php");
    exit(); // Aseguramos que el script se detiene aquí tras la redirección.
}
?>