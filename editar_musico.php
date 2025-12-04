<?php
// Incluimos la conexión a la base de datos
include 'includes/db.php';

// PARTE 1: PETICIÓN GET (Cargar datos)
// Si llegamos a esta página a través del enlace "Editar" de la tabla, recibimos un ID
if (isset($_GET['id'])) {
    $id_musico = $_GET['id'];
    
    // Consultamos los datos de ese músico específico para rellenar el formulario
    $query = "SELECT * FROM musicos WHERE id_musico = $id_musico";
    $result = mysqli_query($db, $query);

    // Si existe el músico, extraemos sus datos y los guardamos en variables
    if (mysqli_num_rows($result) == 1) {
        $fila = mysqli_fetch_array($result);
        
        $nombre = $fila['nombre'];
        $apellidos = $fila['apellidos'];
        $instrumento = $fila['instrumento'];
        $telefono = $fila['telefono'];
        $email = $fila['email'];
        $fecha_alta = $fila['fecha_alta'];
    }
}

// PARTE 2: PETICIÓN POST (Guardar cambios)
// Si el usuario ha pulsado el botón "Actualizar Información"
if (isset($_POST['actualizar'])) {
    
    // Recogemos el ID del campo oculto (input type="hidden")
    // Esto es vital porque el ID no se ve en el formulario, pero es necesario para el WHERE
    $id = $_POST['id_musico'];
    
    // Recogemos el resto de datos modificados
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $instrumento = $_POST['instrumento'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    // Ejecutamos la sentencia UPDATE filtrando por el ID
    $query = "UPDATE musicos set nombre = '$nombre', apellidos = '$apellidos', instrumento = '$instrumento', telefono = '$telefono', email = '$email' WHERE id_musico = $id";
    
    mysqli_query($db, $query);
    
    // Redirigimos de vuelta al listado principal
    header("Location: musicos.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Músico</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

    <h1 style="text-align:center;">Editar Músico</h1>

    <form action="editar_musico.php" method="POST">
        <!-- CAMPO OCULTO: Enviamos el ID sin que el usuario lo vea para saber qué registro actualizar -->
        <input type="hidden" name="id_musico" value="<?php echo $id_musico; ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $nombre; ?>" required>

        <label>Apellidos:</label>
        <input type="text" name="apellidos" value="<?php echo $apellidos; ?>" required>

        <label>Instrumento:</label>
        <input type="text" name="instrumento" value="<?php echo $instrumento; ?>" required>

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="<?php echo $telefono; ?>">

        <label>Email:</label>
        <input type="text" name="email" value="<?php echo $email; ?>">

        <!-- Campo de solo lectura (readonly) para mostrar la fecha sin permitir cambios -->
        <label>Fecha de alta (No editable):</label>
        <input type="text" name="fecha_alta" value="<?php echo $fecha_alta; ?>" readonly style="background-color: #e9ecef;">

        <input type="submit" name="actualizar" value="Actualizar Información">
        <a href="musicos.php">Cancelar</a>
    </form>
    
</body>
</html>