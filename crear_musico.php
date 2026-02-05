<?php

include 'includes/db.php';


// SEGURIDAD
// Compruebo: ¿Existe la variable de sesión 'usuario_logueado'?
if (!isset($_SESSION['usuario_logueado'])) {
    // Si NO existe, los mando a la página de login.
    header("Location: login.php");
    // so exit() para que el código se pare aquí y no ejecute nada más.
    exit();
}


//  PROCESAR EL FORMULARIO (Lógica de guardado)
// Pregunto: ¿El usuario ha pulsado el botón que se llama "guardar_musico"?
// Si entra a la página por primera vez, esto será falso y saltará al HTML directamente.
if (isset($_POST['guardar_musico'])) {

    // PASO A: Recogida de datos
    // Cojo lo que el usuario escribió en los inputs del formulario y lo meto en variables.
    // Uso $_POST porque el formulario viaja de forma "oculta" y segura.
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $instrumento = $_POST['instrumento'];
    $familia = $_POST['familia']; // Este viene del desplegable (select)
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    // PASO B: Preparar la orden SQL
    // Escribo la sentencia INSERT. Le digo: "Mete en la tabla 'musicos' estos valores..."
    // NOTA CLAVE: En el campo 'fecha_alta', uso la función NOW() de MySQL.
    // NOW() escribe automáticamente la fecha y hora exacta del momento en que se guarda.
    $sql = "INSERT INTO musicos (nombre, apellidos, instrumento, familia, telefono, email, fecha_alta) 
            VALUES ('$nombre', '$apellidos', '$instrumento', '$familia', '$telefono', '$email', NOW())";

    // PASO C: Ejecutar la orden
    // Mando la consulta ($sql) a la base de datos ($db) y guardo el resultado.
    $resultado = mysqli_query($db, $sql);

    // PASO D: Comprobar el resultado
    if ($resultado) {
        // SI SALIÓ BIEN (TRUE):
        // 1. Guardo un mensaje de éxito en la sesión
        $_SESSION['mensaje'] = "¡Músico creado correctamente! 🎺";
        $_SESSION['tipo_mensaje'] = "exito"; // Etiqueta para ponerlo verde luego.

        // 2. Redirijo al usuario a la lista general para que vea al nuevo músico.
        header("Location: musicos.php");
        exit(); // Termino el script aquí.
    } else {
        // SI SALIÓ MAL (FALSE):
        // Guardo el mensaje de error con el detalle técnico (mysqli_error) para saber qué pasó.
        // No redirijo a ningún lado, dejo que cargue el formulario de abajo para reintentar.
        $_SESSION['mensaje'] = "Error al guardar: " . mysqli_error($db);
        $_SESSION['tipo_mensaje'] = "error"; // Etiqueta para ponerlo rojo.
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Añadir Músico</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

    <h1 style="text-align:center;">Añadir Nuevo Músico</h1>

    <?php if (isset($_SESSION['mensaje']) && $_SESSION['tipo_mensaje'] == 'error') { ?>
        <div class="alerta alerta-error">
            <?php 
            echo $_SESSION['mensaje'];
            // Borro el mensaje para que si recarga la página, desaparezca el error.
            unset($_SESSION['mensaje']); 
            ?>
        </div>
    <?php } ?>

    <form action="crear_musico.php" method="POST">

        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Apellidos:</label>
        <input type="text" name="apellidos" required>

        <label>Instrumento:</label>
        <input type="text" name="instrumento" required>

        <label>Familia:</label>
        <select name="familia" required
            style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">
            <option value="">-- Selecciona una familia --</option>
            <option value="Viento Madera">Viento Madera</option>
            <option value="Viento Metal">Viento Metal</option>
            <option value="Percusión">Percusión</option>
            <option value="Cuerda">Cuerda</option>
            <option value="Otro">Otro</option>
        </select>

        <label>Teléfono:</label>
        <input type="text" name="telefono">

        <label>Email:</label>
        <input type="email" name="email">

        <input type="submit" name="guardar_musico" value="Guardar Músico">

        <a href="musicos.php" style="margin-right: 20px;">Cancelar</a>
        <a href="index.php">Volver al menú principal</a>

    </form>

</body>

</html>