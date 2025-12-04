<?php
// 1. Incluimos la conexión a la base de datos
include 'includes/db.php';

// 2. Verificamos si hemos recibido el 'id' del músico a través de la barra de direcciones (URL)
if (isset($_GET['id'])) {
    
    // Guardamos el ID en una variable para usarlo en la consulta
    $id_musico = $_GET['id'];
    
    // 3. Preparamos la consulta SQL para BORRAR el registro
    // IMPORTANTE: Siempre usamos WHERE con el ID para borrar solo a esa persona
    $query = "DELETE FROM musicos WHERE id_musico = $id_musico";
    
    // 4. Ejecutamos la orden en la base de datos
    $result = mysqli_query($db, $query);
    
    // Verificación de errores: si falla, paramos el script y mostramos el mensaje
    if (!$result) {
        die("Error al borrar: " . mysqli_error($db));
    }
    
    // 5. Si todo ha ido bien, redirigimos al usuario de vuelta a la lista principal
    header("Location: musicos.php");
}
?>