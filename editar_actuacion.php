<?php
// --- INICIO DEL BLOQUE PHP: Lógica de servidor para la edición ---

// 1. Cargamos la conexión a la base de datos (db.php ya incluye session_start).
include 'includes/db.php';

// 2. SEGURIDAD DE SESIÓN: Comprobamos que el usuario esté identificado.
// Si no hay sesión, lo redirigimos al login por protección.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// 3. RECUPERACIÓN DEL ROL: Obtenemos el cargo del usuario (Admin, Directiva o Músico).
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// 4. CONTROL DE ACCESO (CANDADO): Solo la cúpula administrativa puede editar eventos.
// El operador != significa "No es igual a". Si no tiene permiso, lo mandamos al inicio.
if ($rol != 'Administrador' && $rol != 'admin' && $rol != 'Directiva') {
    header("Location: index.php");
    exit();
}

// Inicializamos el error vacío para que no aparezca nada al cargar la página.
$error = "";

// 5. CARGA DE DATOS EXISTENTES (MÉTODO GET):
// Al hacer clic en "Editar" desde la agenda, el ID nos llega por la dirección URL.
if (isset($_GET['id'])) {

    // SEGURIDAD TFG: Convertimos el ID a número entero (int) para evitar hackeos en la URL.
    $id = (int) $_GET['id'];

    // Buscamos la actuación concreta en la base de datos para cargar sus datos actuales.
    $query = "SELECT * FROM actuaciones WHERE id_actuacion = $id";
    $result = mysqli_query($db, $query);

    // Si encontramos el registro, guardamos los datos en variables para el formulario.
    if (mysqli_num_rows($result) == 1) {
        $fila = mysqli_fetch_assoc($result); // Extraemos los datos como un array asociativo.
        $fecha = $fila['fecha'];
        $hora = $fila['hora'];
        $tipo = $fila['tipo'];
        $lugar = $fila['lugar'];
        $descripcion = $fila['descripcion'];
    } else {
        // Si el ID no existe en la BD, devolvemos al usuario a la agenda.
        header("Location: actuaciones.php");
        exit();
    }
}

// 6. PROCESAMIENTO DE LA ACTUALIZACIÓN (MÉTODO POST):
if (isset($_POST['actualizar'])) {

    $id = (int) $_POST['id_actuacion'];

    $fecha = mysqli_real_escape_string($db, $_POST['fecha']);
    $hora = mysqli_real_escape_string($db, $_POST['hora']);
    $tipo = mysqli_real_escape_string($db, $_POST['tipo']);
    $lugar = mysqli_real_escape_string($db, $_POST['lugar']);
    $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']);

    // Manejo del vídeo
    if (isset($_POST['video_url'])) {
        $video_url = mysqli_real_escape_string($db, $_POST['video_url']);
        $sql_video = ", video_url = '$video_url'";
    } else {
        $sql_video = "";
    }

    $query = "UPDATE actuaciones SET 
                fecha = '$fecha', 
                hora = '$hora', 
                tipo = '$tipo', 
                lugar = '$lugar', 
                descripcion = '$descripcion'
                $sql_video 
              WHERE id_actuacion = $id";

    $resultado = mysqli_query($db, $query);

    if ($resultado) {
        // Si todo salió bien, guardamos un mensaje de éxito y volvemos a la agenda.
        $_SESSION['mensaje'] = "Evento actualizado correctamente. ✅";
        $_SESSION['tipo_mensaje'] = "exito";
        header("Location: actuaciones.php");
        exit();
    } else {
        // Si hubo un error técnico, lo capturamos para informar al usuario.
        $error = "Error al actualizar en la base de datos: " . mysqli_error($db);
    }
}

// --- FIN DEL BLOQUE PHP ---
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Actuación - Banda de Música</title>
    <link rel="stylesheet" href="css/estilos.css?v=<?php echo time(); ?>">
</head>

<body>

    <div class="portada-header">
        <div class="user-info texto-elegante">
            Hola, <span
                class="nombre-usuario"><?php echo htmlspecialchars(ucfirst($_SESSION['usuario_logueado'])); ?></span>
            <span class="rol-tag"><?php echo $rol; ?></span>
        </div>
        <div class="navegacion-header">
            <a href="index.php" class="texto-elegante enlace-nav">Inicio</a>
            <span class="separador-nav">|</span>
            <a href="actuaciones.php" class="texto-elegante enlace-nav">Agenda</a>
            <span class="separador-nav">|</span>
            <a href="logout.php" class="texto-elegante enlace-nav color-burdeos" style="font-weight:600;">Cerrar
                Sesión</a>
        </div>
    </div>

    <div class="mini-banner-interior"
        style="background-image: url('https://images.unsplash.com/photo-1465847899084-d164df4dedc6?auto=format&fit=crop&w=1920&q=80');">
        <h1>Editar Actuación</h1>
    </div>

    <div class="contenedor-interior">

        <div class="formulario-caja">
            <h2 class="texto-elegante titulo-mes-calendario">Modificar Evento</h2>

            <?php if (!empty($error)) { ?>
                <div class="alerta-error">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form action="editar_actuacion.php" method="POST">

                <input type="hidden" name="id_actuacion" value="<?php echo $id; ?>">

                <div class="grupo-form">
                    <label>Fecha del evento:</label>
                    <input type="date" name="fecha" class="input-form" value="<?php echo htmlspecialchars($fecha); ?>"
                        required>
                </div>

                <div class="grupo-form">
                    <label>Hora de convocatoria:</label>
                    <input type="time" name="hora" class="input-form" value="<?php echo htmlspecialchars($hora); ?>"
                        required>
                </div>

                <div class="grupo-form">
                    <label>Tipo de Actuación:</label>
                    <input type="text" name="tipo" class="input-form" value="<?php echo htmlspecialchars($tipo); ?>"
                        required>
                </div>

                <div class="grupo-form">
                    <label>Lugar / Localización:</label>
                    <input type="text" name="lugar" class="input-form" value="<?php echo htmlspecialchars($lugar); ?>"
                        required>
                </div>

                <div class="grupo-form">
                    <label>Detalles / Descripción:</label>
                    <textarea name="descripcion" class="input-form"
                        rows="4"><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>

                <?php
                // Comparamos la fecha del evento con la de hoy.
                // Si el evento ya pasó, mostramos el campo para añadir vídeo.
                if ($fecha <= date('Y-m-d')):
                ?>
                    <div class="grupo-formulario">
                        <label for="video_url" class="label-elegante">Enlace Multimedia (YouTube/Vimeo):</label>
                        <input type="url" name="video_url" id="video_url" class="input-form"
                            value="<?php echo htmlspecialchars($fila['video_url']); ?>"
                            placeholder="https://www.youtube.com/watch?v=...">
                        <small class="texto-informativo-vacio">Deja este campo vacío si quieres eliminar el vídeo
                            actual.</small>
                    </div>
                <?php endif; ?>

                <div class="botones-area">
                    <button type="submit" name="actualizar" class="btn">
                        Actualizar Evento
                    </button>

                    <a href="actuaciones.php" class="btn-gris">
                        Cancelar y volver
                    </a>
                </div>

            </form>
        </div>

    </div>

    <footer class="footer-intranet">
        <p>&copy; <?php echo date('Y'); ?> AdagioApp: Plataforma de Gestión de Bandas de Música</p>
        <p>Proyecto de Fin de Grado desarrollado por <span class="firma-creadora">Lorena Herranz Pascual</span></p>
    </footer>

</body>

</html>