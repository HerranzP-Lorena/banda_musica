<?php
// --- INICIO DEL BLOQUE PHP: Lógica de servidor para la edición de partituras ---

// 1. Cargamos el archivo de conexión central (db.php ya incluye session_start).
// Este archivo permite la comunicación con la base de datos del archivo musical.
include 'includes/db.php';

// 2. SEGURIDAD DE SESIÓN: Comprobamos que el usuario esté identificado en el sistema.
// Si no hay sesión iniciada, lo mandamos al login para evitar accesos no autorizados.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// 3. RECUPERACIÓN DEL ROL: Obtenemos el cargo del usuario (Admin, Directiva, Profesor o Músico).
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// 4. CONTROL DE PRIVILEGIOS (EL CANDADO): Permitimos editar a Admin, Directiva y Profesores.
// Si el usuario es un 'Músico' raso, lo bloqueamos y lo mandamos a la página de inicio.
if ($rol != 'Administrador' && $rol != 'admin' && $rol != 'Directiva' && $rol != 'Profesor') {
    header("Location: index.php");
    exit();
}

// 5. CARGA DE DATOS EXISTENTES (MÉTODO GET):
// Al pulsar "Editar" desde el repertorio, el ID de la obra nos llega por la dirección URL.
if (isset($_GET['id'])) {

    // SEGURIDAD TFG: Forzamos el ID a número entero (int) para evitar hackeos en la URL.
    $id_obra = (int) $_GET['id'];

    // Consultamos la tabla 'repertorio' para sacar los datos actuales de esta obra.
    $query = "SELECT * FROM repertorio WHERE id_obra = $id_obra";
    $result = mysqli_query($db, $query);

    // Si encontramos el registro, guardamos los datos en variables para autorrellenar el formulario.
    if (mysqli_num_rows($result) == 1) {
        $fila = mysqli_fetch_assoc($result); // Extraemos los datos como array asociativo.
        $titulo = $fila['titulo'];
        $compositor = $fila['compositor'];
        $tipo = $fila['tipo'];
        $enlace_partitura = $fila['enlace_partitura'];
        $enlace_audio = $fila['enlace_audio'];
    } else {
        // Si el ID no existe (alguien lo ha inventado en la URL), volvemos al listado.
        header("Location: repertorio.php");
        exit();
    }
}

// 6. PROCESAMIENTO DE LA ACTUALIZACIÓN (MÉTODO POST):
// Este bloque se activa cuando el usuario pulsa el botón de "Actualizar Obra".
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Recuperamos el ID del campo oculto (input hidden) y lo saneamos.
    $id_obra = (int) $_POST['id_obra'];

    // SEGURIDAD TFG: Limpiamos los textos introducidos con escape_string para evitar Inyecciones SQL.
    $titulo = mysqli_real_escape_string($db, $_POST['titulo']);
    $compositor = mysqli_real_escape_string($db, $_POST['compositor']);
    $tipo = mysqli_real_escape_string($db, $_POST['tipo']);
    $enlace_partitura = mysqli_real_escape_string($db, $_POST['enlace_partitura']);
    $enlace_audio = mysqli_real_escape_string($db, $_POST['enlace_audio']);

    // Preparamos la sentencia SQL UPDATE para guardar los nuevos cambios.
    $sql = "UPDATE repertorio SET titulo = '$titulo', compositor = '$compositor', tipo = '$tipo', 
            enlace_partitura = '$enlace_partitura', enlace_audio = '$enlace_audio' WHERE id_obra = $id_obra";

    // 7. GESTIÓN DE NOTIFICACIONES Y REDIRECCIÓN FINAL:
    if (mysqli_query($db, $sql)) {
        // Si todo fue bien, guardamos un mensaje de confirmación y volvemos al repertorio.
        $_SESSION['mensaje'] = "Datos de la obra actualizados correctamente. ✅";
        $_SESSION['tipo_mensaje'] = "exito";
        header("Location: repertorio.php");
        exit();
    } else {
        // Si hubo un fallo en el servidor, capturamos el error para informarlo.
        $error = "Error al actualizar la obra musical: " . mysqli_error($db);
    }
}
// --- FIN DEL BLOQUE PHP ---
?>

<!DOCTYPE html>
<html lang="es"> <head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Editar Obra - Archivo Musical</title>
    <link rel="stylesheet" href="css/estilos.css?v=<?php echo time(); ?>">
</head>
<body>

    <div class="portada-header">
        <div class="user-info texto-elegante">
            Hola, <span class="nombre-usuario"><?php echo htmlspecialchars(ucfirst($_SESSION['usuario_logueado'])); ?></span>
            <span class="rol-tag"><?php echo $rol; ?></span>
        </div>
        <div class="navegacion-header">
            <a href="index.php" class="texto-elegante enlace-nav">Inicio</a>
            <span class="separador-nav">|</span>
            <a href="perfil.php" class="texto-elegante enlace-nav">Ajustes</a>
            <span class="separador-nav">|</span>
            <a href="logout.php" class="texto-elegante enlace-nav color-burdeos" style="font-weight:600;">Cerrar Sesión</a>
        </div>
    </div>

    <div class="mini-banner-interior" style="background-image: url('https://images.unsplash.com/photo-1507838153414-b4b713384a76?auto=format&fit=crop&w=1920&q=80');">
        <h1>Editar Datos de la Obra</h1>
    </div>

    <div class="contenedor-interior">

        <div class="formulario-caja">
            <h2 class="texto-elegante titulo-mes-calendario">Modificar Ficha</h2>

            <?php if (isset($error)) { ?>
                <div class="alerta-error">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form action="editar_obra.php" method="POST">

                <input type="hidden" name="id_obra" value="<?php echo htmlspecialchars($id_obra); ?>">

                <div class="grupo-form">
                    <label>Título de la Obra:</label>
                    <input type="text" name="titulo" class="input-form" value="<?php echo htmlspecialchars($titulo); ?>" required>
                </div>

                <div class="grupo-form">
                    <label>Compositor:</label>
                    <input type="text" name="compositor" class="input-form" value="<?php echo htmlspecialchars($compositor); ?>" required>
                </div>

                <div class="grupo-form">
                    <label>Tipo / Género Musical:</label>
                    <input type="text" name="tipo" class="input-form" value="<?php echo htmlspecialchars($tipo); ?>" required>
                </div>

                <div class="grupo-form">
                    <label>Enlace a Partituras (Opcional):</label>
                    <input type="url" name="enlace_partitura" class="input-form" value="<?php echo htmlspecialchars($enlace_partitura); ?>">
                </div>

                <div class="grupo-form">
                    <label>Enlace a Audio de Referencia (Opcional):</label>
                    <input type="url" name="enlace_audio" class="input-form" value="<?php echo htmlspecialchars($enlace_audio); ?>">
                </div>

                <div class="botones-area">
                    <button type="submit" class="btn">
                        Actualizar Obra
                    </button>

                    <a href="repertorio.php" class="btn-gris">
                        Cancelar y volver
                    </a>
                </div>
            </form>
        </div>

    </div>

    <footer class="footer-intranet">
        <p>&copy; <?php echo date('Y'); ?>AdagioApp: Plataforma de Gestión de Bandas de Música</p>
        <p>Proyecto de Fin de Grado desarrollado por <span class="firma-creadora">Lorena Herranz Pascual</span></p>
    </footer>

</body>
</html>