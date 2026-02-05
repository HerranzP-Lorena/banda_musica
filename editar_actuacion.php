<?php

include 'includes/db.php';

// Si no hay usuario logueado, lo echo fuera.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// FASE 1: CARGAR DATOS (Cuando entro a la página por primera vez)
// Compruebo: ¿He llegado aquí con un ID en la URL? (ej: editar_actuacion.php?id=5)
if (isset($_GET['id'])) {
    // Guardo el ID que quiero editar
    $id = $_GET['id'];
    
    // Le pido a la base de datos TODA la información de esa actuación concreta
    $query = "SELECT * FROM actuaciones WHERE id_actuacion = $id";
    $result = mysqli_query($db, $query);

    // Si encuentro exactamente 1 resultado (que es lo normal)...
    if (mysqli_num_rows($result) == 1) {
        // ...convierto esa fila de la BBDD en un array para poder usar los datos
        $fila = mysqli_fetch_array($result);
        
        // Relleno estas variables. Luego las usaré abajo en el HTML 
        // para que los cuadros de texto (inputs) aparezcan ya rellenos con la info actual.
        $fecha = $fila['fecha'];
        $hora = $fila['hora'];
        $tipo = $fila['tipo']; 
        $lugar = $fila['lugar'];
        $descripcion = $fila['descripcion'];
        $video_url = $fila['video_url'];
    }
}

// FASE 2: ACTUALIZAR DATOS (Cuando pulso el botón "Actualizar")

if (isset($_POST['actualizar'])) {
    // IMPORTANTE: Recupero el ID que envié oculto en el formulario (ver input type="hidden" abajo)
    // Sin esto, la base de datos no sabría a qué fila afectar.
    $id = $_POST['id_actuacion'];
    
    // Recojo los datos nuevos que el usuario ha corregido en el formulario
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    // Limpio los textos para evitar problemas con comillas (seguridad)
    $tipo = mysqli_real_escape_string($db, $_POST['tipo']); 
    $lugar = mysqli_real_escape_string($db, $_POST['lugar']);
    $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']);
    $video_url = mysqli_real_escape_string($db, $_POST['video_url']); 

    // PREPARO LA SENTENCIA SQL "UPDATE"
    // Le digo: "Actualiza la tabla actuaciones y pon estos valores nuevos DONDE el id sea este"
    $query = "UPDATE actuaciones set fecha = '$fecha', hora = '$hora', tipo = '$tipo', lugar = '$lugar', descripcion = '$descripcion', video_url = '$video_url' WHERE id_actuacion = $id";
    
    // Ejecuto la orden
    $resultado = mysqli_query($db, $query);

    // GESTIÓN DE RESULTADO
    if ($resultado) {
        // Si salió bien: Mensaje verde y vuelta al listado
        $_SESSION['mensaje'] = "Evento actualizado correctamente. ✅";
        $_SESSION['tipo_mensaje'] = "exito";
        header("Location: actuaciones.php");
        exit();
    } else {
        // Si salió mal: Mensaje rojo y me quedo aquí
        $_SESSION['mensaje'] = "Error al actualizar: " . mysqli_error($db);
        $_SESSION['tipo_mensaje'] = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Actuación</title>
    <link rel="stylesheet" href="css/estilos.css?v=<?php echo time(); ?>">
</head>
<body>
    <h1 style="text-align:center;">Editar Actuación</h1>

    <?php if(isset($_SESSION['mensaje']) && $_SESSION['tipo_mensaje'] == 'error') { ?>
        <div class="alerta alerta-error">
            <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
        </div>
    <?php } ?>

    <form action="editar_actuacion.php" method="POST">
        
        <input type="hidden" name="id_actuacion" value="<?php echo $id; ?>">

        <label>Fecha:</label>
        <input type="date" name="fecha" value="<?php echo $fecha; ?>" required>

        <label>Hora:</label>
        <input type="time" name="hora" value="<?php echo $hora; ?>" required>

        <label>Tipo de Actuación:</label>
        <input type="text" name="tipo" value="<?php echo $tipo; ?>" required>

        <label>Lugar:</label>
        <input type="text" name="lugar" value="<?php echo $lugar; ?>" required>

        <label>Detalles / Descripción:</label>
        <textarea name="descripcion" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; margin-bottom: 15px; font-family: inherit;"><?php echo $descripcion; ?></textarea>
        
        <input type="submit" name="actualizar" value="Actualizar Evento">
        
        <a href="actuaciones.php" style="margin-right: 20px;">Cancelar</a>
        <a href="index.php">Volver al menú principal</a>
    </form>
</body>
</html>