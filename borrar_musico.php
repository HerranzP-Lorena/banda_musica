<?php
//conexión a la base de datos
include 'includes/db.php';
// SI NO ESTÁ LOGUEADO, AL LOGIN 
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

//Verificamos si hemos recibido el 'id' del músico a través de la barra de direcciones (URL)
if (isset($_GET['id'])) {
    
    // Guardamos el ID en una variable para usarlo en la consulta
    $id_musico = $_GET['id'];
    
    // Preparamos la consulta SQL para BORRAR el registro
    // IMPORTANTE: Siempre usamos WHERE con el ID para borrar solo a esa persona
    $query = "DELETE FROM musicos WHERE id_musico = $id_musico";
    
    //Ejecutamos la orden en la base de datos
    $result = mysqli_query($db, $query);
    
    // Verificación de errores y mensajes FLASH (Sprint 2)
    if ($result) {
        // Si todo ha ido bien, guardamos mensaje verde
        $_SESSION['mensaje'] = "Músico eliminado de la base de datos. 🗑️";
        $_SESSION['tipo_mensaje'] = "exito";
    } else {
        // Si falla, guardamos mensaje rojo
        $_SESSION['mensaje'] = "Error al intentar borrar: " . mysqli_error($db);
        $_SESSION['tipo_mensaje'] = "error";
    }
    
    // Redirigimos al usuario de vuelta a la lista principal (con el mensaje cargado)
    header("Location: musicos.php");
}
?>