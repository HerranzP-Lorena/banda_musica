<?php
include 'includes/db.php';

//Si no estás logueado, fuera.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// FASE 1: CARGAR DATOS (Cuando entras a la página por primera vez)
// Compruebo: ¿Vienes de hacer clic en el enlace "Editar"? (Traes un ID en la URL)
if (isset($_GET['id'])) {
    $id_musico = $_GET['id'];

    // Le pido a la BBDD toda la ficha de este músico concreto
    $query = "SELECT * FROM musicos WHERE id_musico = $id_musico";
    $result = mysqli_query($db, $query);

    // Si encuentro al músico, saco sus datos de la tabla y los guardo en variables PHP.
    // Estas variables ($nombre, $familia...) las usaré abajo para rellenar los huecos del formulario.
    if (mysqli_num_rows($result) == 1) {
        $fila = mysqli_fetch_array($result);

        $nombre = $fila['nombre'];
        $apellidos = $fila['apellidos'];
        $instrumento = $fila['instrumento'];
        $familia = $fila['familia'];
        $telefono = $fila['telefono'];
        $email = $fila['email'];
        $fecha_alta = $fila['fecha_alta'];
    }
}

// FASE 2: GUARDAR CAMBIOS (Cuando pulsas el botón "Actualizar")
if (isset($_POST['actualizar'])) {

    // TRUCO IMPORTANTE: Recupero el ID que estaba escondido en el formulario (input hidden).
    // Sin este ID, la base de datos no sabría a qué músico cambiarle el nombre.
    $id = $_POST['id_musico'];

    // Recojo los datos nuevos que el usuario ha escrito
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $instrumento = $_POST['instrumento'];
    $familia = $_POST['familia'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    // Preparo la orden UPDATE (Actualizar).
    // "Pon estos nuevos valores DONDE el id sea el que tengo guardado".
    $query = "UPDATE musicos set nombre = '$nombre', apellidos = '$apellidos', instrumento = '$instrumento', familia = '$familia', telefono = '$telefono', email = '$email' WHERE id_musico = $id";

    // Ejecuto la orden
    $resultado = mysqli_query($db, $query);

    // Compruebo si salió bien
    if ($resultado) {
        // ÉXITO: Guardo mensaje verde y te mando a la lista de músicos
        $_SESSION['mensaje'] = "Datos actualizados correctamente. ✅";
        $_SESSION['tipo_mensaje'] = "exito";

        header("Location: musicos.php");
        exit();
    } else {
        // ERROR: Guardo mensaje rojo y te dejo aquí para que lo veas
        $_SESSION['mensaje'] = "No se pudieron actualizar los datos.";
        $_SESSION['tipo_mensaje'] = "error";
    }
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

    <?php if (isset($_SESSION['mensaje']) && $_SESSION['tipo_mensaje'] == 'error') { ?>
        <div class="alerta alerta-error">
            <?php echo $_SESSION['mensaje'];
            unset($_SESSION['mensaje']); ?>
        </div>
    <?php } ?>

    <form action="editar_musico.php" method="POST">
        
        <input type="hidden" name="id_musico" value="<?php echo $id_musico; ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $nombre; ?>" required>

        <label>Apellidos:</label>
        <input type="text" name="apellidos" value="<?php echo $apellidos; ?>" required>

        <label>Instrumento:</label>
        <input type="text" name="instrumento" value="<?php echo $instrumento; ?>" required>

        <label>Familia:</label>
        <select name="familia" required
            style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">
            
            <option value="Viento Madera" <?php if ($familia == 'Viento Madera') echo 'selected'; ?>>Viento Madera</option>
            
            <option value="Viento Metal" <?php if ($familia == 'Viento Metal') echo 'selected'; ?>>Viento Metal</option>
            
            <option value="Percusión" <?php if ($familia == 'Percusión') echo 'selected'; ?>>Percusión</option>
            
            <option value="Cuerda" <?php if ($familia == 'Cuerda') echo 'selected'; ?>>Cuerda</option>
            
            <option value="Otro" <?php if ($familia == 'Otro') echo 'selected'; ?>>Otro</option>
        </select>

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="<?php echo $telefono; ?>">

        <label>Email:</label>
        <input type="text" name="email" value="<?php echo $email; ?>">

        <label>Fecha de alta (No editable):</label>
        <input type="text" name="fecha_alta" value="<?php echo $fecha_alta; ?>" readonly
            style="background-color: #e9ecef;">

        <input type="submit" name="actualizar" value="Actualizar Información">
        
        <a href="musicos.php" style="margin-right: 20px;">Cancelar</a>
        <a href="index.php">Volver al Menú principal</a>

    </form>
</body>

</html>