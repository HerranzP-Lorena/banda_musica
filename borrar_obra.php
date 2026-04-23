<?php
// ====================================================================
// 1. INCLUSIÓN DE ARCHIVOS Y VERIFICACIÓN DE SESIÓN
// ====================================================================
// Conectamos a la base de datos y verificamos que el usuario esté dentro del sistema.
include 'includes/db.php';

// Si no hay sesión, cortamos la carga de la página y lo enviamos a la pantalla de acceso.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// ====================================================================
// 2. CONTROL DE ACCESO (CANDADO POR ROLES)
// ====================================================================
// Recuperamos el rol. Para el archivo musical, también dejamos pasar a los Profesores.
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// Si es un Músico normal sin permisos de edición, le bloqueamos el paso y lo devolvemos al inicio.
if ($rol != 'Administrador' && $rol != 'admin' && $rol != 'Directiva' && $rol != 'Profesor') {
    header("Location: index.php");
    exit();
}

// ====================================================================
// 3. LÓGICA DE BORRADO Y BLINDAJE DE SEGURIDAD
// ====================================================================
// Comprobamos si nos llega la identificación de la obra por la barra de direcciones.
if (isset($_GET['id'])) {
    
    // SEGURIDAD TFG: Obligamos a que el ID sea un número entero (int). 
    // Esto es vital para evitar ataques maliciosos si alguien altera la URL a mano.
    $id_obra = (int)$_GET['id'];
    
    // Escribimos la sentencia SQL para eliminar la obra usando su ID único.
    $sql = "DELETE FROM repertorio WHERE id_obra = $id_obra";
    
    // ====================================================================
    // 4. VERIFICACIÓN Y MENSAJES DE ESTADO
    // ====================================================================
    // Lanzamos la consulta contra la base de datos y evaluamos el resultado.
    if (mysqli_query($db, $sql)) {
        // Borrado correcto: preparamos el aviso verde.
        $_SESSION['mensaje'] = "Obra musical eliminada correctamente del archivo. 🗑️";
        $_SESSION['tipo_mensaje'] = "exito";
    } else {
        // Fallo técnico: preparamos el aviso rojo para saber qué ocurrió.
        $_SESSION['mensaje'] = "Error al eliminar la obra: " . mysqli_error($db);
        $_SESSION['tipo_mensaje'] = "error";
    }
}

// Redirigimos siempre de vuelta al archivo musical para ver la tabla actualizada.
header("Location: repertorio.php");
exit(); // Bloqueamos cualquier ejecución posterior a la redirección por seguridad.
?>