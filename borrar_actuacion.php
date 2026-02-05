<?php

include 'includes/db.php';


//  SEGURIDAD 
// Existe la variable de sesión 'usuario_logueado'?
if (!isset($_SESSION['usuario_logueado'])) {
    // Si NO existe, significa que intentan entrar escribiendo la URL directamente sin permiso.
    // Los mando de vuelta a la pantalla de login.
    header("Location: login.php");
    // IMPORTANTE: Uso 'exit()' para detener el código aquí mismo. 
    // Si no lo pongo, el resto del código de borrado se ejecutaría igual aunque los haya redirigido.
    exit();
}

//PROCESO DE BORRADO
// Verifico si en la URL ha llegado un parámetro 'id' (ej: borrar_actuacion.php?id=5)
if (isset($_GET['id'])) {
    
    // Capturo ese número y lo guardo en una variable $id para usarlo fácil
    $id = $_GET['id'];
    
    // Preparo la sentencia SQL.
    // Le digo: "Borra de la tabla 'actuaciones' la fila donde el id_actuacion sea igual al que he recibido".
    $query = "DELETE FROM actuaciones WHERE id_actuacion = $id";
    
    // Ejecuto la orden en la base de datos ($db) y guardo el resultado (true o false)
    $result = mysqli_query($db, $query);
    
    // FEEDBACK (Mensajes para el usuario)
    
    if ($result) {
        // Si la base de datos dice que OK (true):
        // Guardo un mensaje de éxito en la sesión para mostrarlo en la siguiente pantalla.
        $_SESSION['mensaje'] = "Actuación eliminada de la agenda. 🗑️";
        $_SESSION['tipo_mensaje'] = "exito"; // Esto servirá para ponerlo en verde (CSS)
    } else {
        // Si falló (false):
        // Guardo el mensaje de error técnico para saber qué pasó.
        $_SESSION['mensaje'] = "Error al borrar: " . mysqli_error($db);
        $_SESSION['tipo_mensaje'] = "error"; // Esto servirá para ponerlo en rojo
    }
    
    // REDIRECCIÓN FINAL
    // Pase lo que pase (haya borrado bien o mal), te devuelvo a la lista principal
    // para que veas que la fila ha desaparecido (o leas el error).
    header("Location: actuaciones.php");
}
?>