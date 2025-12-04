<?php
// 1. Incluimos la conexión a la base de datos
include 'includes/db.php';

// 2. Comprobamos si el formulario se ha enviado (si se pulsó el botón "guardar_musico")
if (isset($_POST['guardar_musico'])) {
    
    // Recogemos los datos que el usuario escribió en el formulario
    // Usamos $_POST porque el formulario usa el método POST (más seguro que GET)
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos']; 
    $instrumento = $_POST['instrumento'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    // 3. Preparamos la sentencia SQL de inserción
    // OJO: Usamos la función NOW() de MySQL en el último campo.
    // Esto hace que la base de datos guarde la fecha y hora exacta del momento automáticamente.
    $sql = "INSERT INTO musicos (nombre, apellidos, instrumento, telefono, email, fecha_alta) 
            VALUES ('$nombre', '$apellidos', '$instrumento', '$telefono', '$email', NOW())";

    // 4. Ejecutamos la consulta en la base de datos
    $resultado = mysqli_query($db, $sql);

    // 5. Verificamos si se guardó correctamente
    if ($resultado) {
        // Si todo fue bien, redirigimos al usuario a la lista de músicos
        header("Location: musicos.php");
        exit(); // Terminamos la ejecución del script aquí
    } else {
        // Si falló, mostramos el error en pantalla
        echo "Error al guardar: " . mysqli_error($db);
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

    <form action="crear_musico.php" method="POST">
        
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Apellidos:</label> 
        <input type="text" name="apellidos" required>

        <label>Instrumento:</label>
        <input type="text" name="instrumento" required>

        <label>Teléfono:</label>
        <input type="text" name="telefono">

        <label>Email:</label>
        <input type="email" name="email">

        <input type="submit" name="guardar_musico" value="Guardar Músico">
        
        <a href="musicos.php">Cancelar</a>
    </form>
    
</body>
</html>