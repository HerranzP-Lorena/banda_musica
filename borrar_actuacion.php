<?php
// ====================================================================
// 1. INCLUSIÓN DE ARCHIVOS Y VERIFICACIÓN DE SESIÓN
// ====================================================================
// Se incluye el archivo de conexión a la base de datos y se carga la sesión (si db.php tiene session_start())
include 'includes/db.php';

// Verificamos si el usuario ha iniciado sesión. Si no hay sesión activa, lo expulsamos inmediatamente al login.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit(); // Cortamos la ejecución del script aquí mismo por seguridad
}

// ====================================================================
// 2. CONTROL DE ACCESO (CANDADO DE SEGURIDAD BASADO EN ROLES)
// ====================================================================
// Obtenemos el rol del usuario logueado. Si por algún motivo falla, le asignamos 'Músico' por defecto.
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// Verificamos si tiene permisos para borrar. Solo Administradores y Directiva pueden hacerlo.
// Si es un Músico sin privilegios, lo bloqueamos y lo redirigimos a la página principal.
if ($rol != 'Administrador' && $rol != 'admin' && $rol != 'Directiva') {
    header("Location: index.php");
    exit();
}

// ====================================================================
// 3. LÓGICA DE BORRADO DE LA ACTUACIÓN
// ====================================================================
// Comprobamos si nos está llegando un parámetro 'id' a través de la URL (ej: borrar_actuacion.php?id=5)
if (isset($_GET['id'])) {
    
    // SEGURIDAD TFG: Forzamos que el ID sea un número entero usando (int).
    // Esto evita vulnerabilidades y ataques de Inyección SQL si alguien manipula la URL manualmente.
    $id = (int)$_GET['id'];
    
    // Preparamos la orden SQL para borrar el registro exacto en la tabla 'actuaciones'
    $query = "DELETE FROM actuaciones WHERE id_actuacion = $id";
    
    // Ejecutamos la consulta en la base de datos
    $result = mysqli_query($db, $query);
    
    // ====================================================================
    // 4. GESTIÓN DE NOTIFICACIONES (MENSAJES FLASH) Y REDIRECCIÓN
    // ====================================================================
    // Comprobamos si la base de datos ejecutó el borrado con éxito
    if ($result) {
        // Guardamos un mensaje de éxito en la sesión para que se muestre como alerta en la pantalla de destino
        $_SESSION['mensaje'] = "Actuación eliminada de la agenda. 🗑️";
        $_SESSION['tipo_mensaje'] = "exito";
    } else {
        // Si la base de datos falla, guardamos el error para saber qué ha pasado
        $_SESSION['mensaje'] = "Error al borrar: " . mysqli_error($db);
        $_SESSION['tipo_mensaje'] = "error";
    }
    
    // Sea cual sea el resultado, devolvemos al usuario a la página de la agenda de actuaciones
    header("Location: actuaciones.php");
    exit(); // Es una buena práctica poner siempre exit() después de una redirección header()
}
?>