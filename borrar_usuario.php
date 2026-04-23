<?php
// ====================================================================
// 1. INCLUSIÓN DE ARCHIVOS Y VERIFICACIÓN DE SESIÓN
// ====================================================================
// Conectamos a la base de datos y verificamos que hay un usuario activo en el sistema.
include 'includes/db.php';

// Si no detectamos sesión, expulsamos al visitante inmediatamente a la pantalla de login.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// ====================================================================
// 2. CONTROL DE ACCESO ESTRICTO (CANDADO DE SEGURIDAD)
// ====================================================================
// Obtenemos el rol del usuario logueado.
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// CANDADO ESTRICTO: La gestión de usuarios es la zona más sensible del sistema.
// Solo permitimos el paso a usuarios con rol de Administrador. Si es de la Directiva o Profesor, se le deniega el acceso.
if ($rol != 'Administrador' && $rol != 'admin') {
    header("Location: index.php");
    exit();
}

// ====================================================================
// 3. RECUPERACIÓN DEL ID Y BLINDAJE DE SEGURIDAD
// ====================================================================
// Verificamos que hemos recibido el ID del usuario que se quiere eliminar por la URL.
if (isset($_GET['id'])) {
    
    // SEGURIDAD TFG: Convertimos el dato recibido estrictamente a un número entero (int).
    // Esto previene cualquier intento de hackeo (Inyección SQL) modificando los parámetros de la URL.
    $id_borrar = (int)$_GET['id'];
    
    // ====================================================================
    // 4. SALVAGUARDA DE AUTOBORRADO Y EJECUCIÓN
    // ====================================================================
    // LÓGICA CLAVE: Comparamos el ID que se quiere borrar con el ID del usuario que tiene la sesión abierta.
    // Esto evita que un administrador elimine su propia cuenta accidentalmente y se quede bloqueado fuera del sistema.
    if ($id_borrar != $_SESSION['id_usuario']) {
        
        // Preparamos la sentencia SQL para eliminar al usuario específico.
        $sql = "DELETE FROM usuarios WHERE id_usuario = $id_borrar";
        
        // Ejecutamos la consulta y evaluamos el resultado.
        if (mysqli_query($db, $sql)) {
            // Borrado exitoso: preparamos el mensaje verde.
            $_SESSION['mensaje'] = "Usuario eliminado correctamente.";
            $_SESSION['tipo_mensaje'] = "exito";
        } else {
            // Fallo en la base de datos: capturamos el error para depuración.
            $_SESSION['mensaje'] = "Error al eliminar: " . mysqli_error($db);
            $_SESSION['tipo_mensaje'] = "error";
        }
        
    } else {
        // Si el administrador intentó borrarse a sí mismo, bloqueamos la acción y mostramos un error de seguridad.
        $_SESSION['mensaje'] = "Acción denegada: No puedes eliminar tu propia cuenta activa.";
        $_SESSION['tipo_mensaje'] = "error";
    }
}

// ====================================================================
// 5. REDIRECCIÓN FINAL
// ====================================================================
// Devolvemos al administrador al panel de control de usuarios para ver la tabla actualizada con el mensaje correspondiente.
header("Location: usuarios.php");
exit(); // Interrumpimos la ejecución para asegurar una redirección limpia.
?>