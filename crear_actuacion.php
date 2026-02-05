<?php

include 'includes/db.php';


// SEGURIDAD 
// Existe la variable de sesión que demuestra que el usuario ha entrado correctamente?
if (!isset($_SESSION['usuario_logueado'])) {
    // Si NO existe, es un intruso. Lo mando a la página de login inmediatamente.
    header("Location: login.php");
    // Uso exit() para detener el script aquí y que no se cargue nada más.
    exit();
}


//PROCESAR EL FORMULARIO (Lógica de guardado)
// Detecto si el usuario ha pulsado el botón "Guardar" del formulario (que se llama 'guardar_actuacion').
// Si no ha pulsado el botón (es decir, acaba de entrar a la página), me salto todo este bloque IF.
if (isset($_POST['guardar_actuacion'])) {
    
    // PASO A: Recogida de datos
    // Cojo lo que el usuario escribió en las cajitas del formulario (HTML) 
    // y lo guardo en variables PHP para usarlo ahora.
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    
    // PASO B: Limpieza de seguridad (mysqli_real_escape_string)
    // IMPORTANTE: Los campos de texto libre (Tipo, Lugar, Descripción) son peligrosos.
    // Si alguien escribe una comilla (') podría romper la consulta SQL.
    // Esta función pone una "protección" a esos caracteres extraños para que la BBDD no se confunda.
    $tipo = mysqli_real_escape_string($db, $_POST['tipo']); 
    $lugar = mysqli_real_escape_string($db, $_POST['lugar']);
    $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']); 

    // PASO C: La Consulta SQL
    // Preparo la orden de inserción: "Inserta en la tabla 'actuaciones' estos valores..."
    $sql = "INSERT INTO actuaciones (fecha, hora, tipo, lugar, descripcion) 
            VALUES ('$fecha', '$hora', '$tipo', '$lugar', '$descripcion')";

    // PASO D: Ejecución
    // Lanzo la orden a la base de datos y guardo el resultado (true o false)
    $resultado = mysqli_query($db, $sql);

    // PASO E: Feedback y Redirección
    if ($resultado) {
        // SI SALIÓ BIEN:
        // 1. Guardo un mensaje de éxito en la sesión ("mochila" de datos).
        $_SESSION['mensaje'] = "Actuación registrada correctamente. 📅";
        $_SESSION['tipo_mensaje'] = "exito"; // Para ponerlo verde luego
        
        // 2. Redirijo al usuario a la lista principal para que vea su nueva actuación creada.
        header("Location: actuaciones.php");
        exit();
    } else {
        // SI SALIÓ MAL:
        // Guardo el mensaje de error pero NO redirijo, dejo que se vea el formulario
        // de nuevo para que intente arreglarlo.
        $_SESSION['mensaje'] = "Error al guardar: " . mysqli_error($db);
        $_SESSION['tipo_mensaje'] = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Añadir Actuación</title>
    <link rel="stylesheet" href="css/estilos.css?v=<?php echo time(); ?>">
</head>
<body>

    <h1 style="text-align:center;">Nueva Actuación</h1>

    <?php if(isset($_SESSION['mensaje']) && $_SESSION['tipo_mensaje'] == 'error') { ?>
        <div class="alerta alerta-error">
            <?php 
            echo $_SESSION['mensaje']; 
            // Borro el mensaje para que desaparezca al recargar
            unset($_SESSION['mensaje']); 
            ?>
        </div>
    <?php } ?>

    <form action="crear_actuacion.php" method="POST">
        
        <label>Fecha:</label> 
        <input type="date" name="fecha" required> <label>Hora:</label>
        <input type="time" name="hora" required>

    
        <label>Tipo de Actuación (Ej: Concierto, Ensayo, Pasacalles):</label>
        <input type="text" name="tipo" required>

        <label>Lugar:</label>
        <input type="text" name="lugar" required>

        <label>Detalles:</label>
        <textarea name="descripcion" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; margin-bottom: 15px; font-family: inherit;"></textarea>

        <input type="submit" name="guardar_actuacion" value="Guardar Actuación">
        
        <a href="actuaciones.php" style="margin-right: 20px;">Cancelar</a>
        <a href="index.php">Volver al menú principal</a>
    </form>
    
</body>
</html>