<?php

include 'includes/db.php';

// FASE 1: LEER DATOS (Cuando llego a la página)
// Compruebo: ¿He llegado aquí con un ID en la URL? (ej: guardar_video.php?id=20)
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Consulto la base de datos para saber qué actuación es.
    // Necesito saberlo para mostrar el título del evento y rellenar el enlace si ya existía uno.
    $query = "SELECT * FROM actuaciones WHERE id_actuacion = $id";
    $result = mysqli_query($db, $query);
    
    if ($result) {
        $fila = mysqli_fetch_array($result);
        
        // Recupero el link actual (si es que tiene) para mostrarlo en la caja de texto
        $video_url = $fila['video_url']; 
        
        // Creo un título  juntando la descripción y el lugar
        // Así el usuario sabe perfectamente a qué concierto le está poniendo el vídeo.
        $titulo_evento = $fila['descripcion'] . " en " . $fila['lugar'];
    }
}

// FASE 2: GUARDAR EL VÍDEO (Cuando pulso el botón rojo)
if (isset($_POST['guardar_video'])) {
    
    // Recupero el ID que estaba oculto en el formulario (imprescindible para el UPDATE)
    $id = $_POST['id_actuacion'];
    
    // Limpio la URL que ha escrito el usuario por seguridad (escapar caracteres raros)
    $video_url = mysqli_real_escape_string($db, $_POST['video_url']); 

    // Preparo la orden SQL. 
    //solo toco la columna 'video_url', no toco ni la fecha ni el lugar.
    $query = "UPDATE actuaciones set video_url = '$video_url' WHERE id_actuacion = $id";
    
    // Ejecuto la orden
    $resultado = mysqli_query($db, $query);

    // GESTIÓN DE RESULTADO
    if ($resultado) {
        // SI TODO FUE BIEN:
        // Guardo mensaje de éxito (con icono de cámara 🎥)
        $_SESSION['mensaje'] = "Enlace de vídeo guardado. 🎥";
        $_SESSION['tipo_mensaje'] = "exito";
        
        // Me vuelvo a la lista principal
        header("Location: actuaciones.php");
        exit();
    } else {
        // SI HUBO ERROR:
        $_SESSION['mensaje'] = "Error al guardar vídeo.";
        $_SESSION['tipo_mensaje'] = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Añadir Vídeo</title>
    <link rel="stylesheet" href="css/estilos.css?v=<?php echo time(); ?>">
</head>
<body>
    <h1 style="text-align:center;">Gestión de Vídeo</h1>
    
    <h3 style="text-align:center; color:#666;"><?php echo $titulo_evento; ?></h3>

    <form action="guardar_video.php" method="POST">
        
        <input type="hidden" name="id_actuacion" value="<?php echo $id; ?>">

        <label>Enlace de YouTube:</label>
        <input type="text" name="video_url" value="<?php echo $video_url; ?>" placeholder="https://youtube.com/..." required>
        
        <p style="font-size:0.9em; color:#888;">Copia y pega aquí la dirección del vídeo del concierto.</p>

        <input type="submit" name="guardar_video" value="Guardar Vídeo" style="background-color: #c4302b;">
        
        <a href="actuaciones.php">Cancelar</a>
    </form>
</body>
</html>