<?php
// --- INICIO DEL BLOQUE PHP: Lógica de servidor para la edición ---

// 1. Cargamos la conexión a la base de datos (db.php ya incluye session_start).
include 'includes/db.php';

// 2. SEGURIDAD DE SESIÓN: Comprobamos que el usuario esté identificado.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// 3. RECUPERACIÓN DEL ROL: Obtenemos el cargo del usuario (Admin, Directiva o Músico).
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// 4. CONTROL DE ACCESO (CANDADO): Solo la cúpula administrativa puede editar eventos.
if ($rol != 'Administrador' && $rol != 'admin' && $rol != 'Directiva') {
    header("Location: index.php");
    exit();
}

// 5. CARGA DE DATOS EXISTENTES (MÉTODO GET):
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $query = "SELECT * FROM actuaciones WHERE id_actuacion = $id";
    $result = mysqli_query($db, $query);

    if (mysqli_num_rows($result) == 1) {
        $fila = mysqli_fetch_assoc($result);
        $fecha = $fila['fecha'];
        $hora = $fila['hora'];
        $tipo = $fila['tipo'];
        $lugar = $fila['lugar'];
        $descripcion = $fila['descripcion'];
    } else {
        header("Location: actuaciones.php");
        exit();
    }
}

// PUNTO CLAVE: Determinamos si el evento es pasado o futuro comparando con hoy.
$es_pasado = ($fecha < date('Y-m-d'));

// 6. PROCESAMIENTO DE LA ACTUALIZACIÓN (MÉTODO POST):
$error = "";

if (isset($_POST['actualizar'])) {

    $id = (int) $_POST['id_actuacion'];

    if ($es_pasado) {
        // EVENTO PASADO: Solo actualizamos el enlace multimedia.
        $video_url = mysqli_real_escape_string($db, $_POST['video_url']);
        $query = "UPDATE actuaciones SET video_url = '$video_url' WHERE id_actuacion = $id";
    } else {
        // EVENTO FUTURO: Actualizamos todos los campos.
        $fecha = mysqli_real_escape_string($db, $_POST['fecha']);
        $hora = mysqli_real_escape_string($db, $_POST['hora']);
        $tipo = mysqli_real_escape_string($db, $_POST['tipo']);
        $lugar = mysqli_real_escape_string($db, $_POST['lugar']);
        $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']);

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
    }

    $resultado = mysqli_query($db, $query);

    if ($resultado) {
        $_SESSION['mensaje'] = "Evento actualizado correctamente. ✅";
        $_SESSION['tipo_mensaje'] = "exito";
        header("Location: actuaciones.php");
        exit();
    } else {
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
    <style>
        /* Campos bloqueados en eventos pasados */
        .input-bloqueado {
            background-color: #f3f4f6;
            color: #9ca3af;
            cursor: not-allowed;
            border: 1px solid #e5e7eb;
        }

        /* Aviso informativo para eventos históricos */
        .aviso-historico {
            background-color: #fef9c3;
            color: #854d0e;
            border: 1px solid #fde047;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* CORRECCIÓN DEL SCROLL: El formulario no debe tener altura fija */
        .formulario-caja {
            overflow: visible;
            height: auto;
        }

        .contenedor-interior {
            overflow: visible;
            height: auto;
        }
    </style>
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
            <a href="actuaciones.php" class="texto-elegante enlace-nav">Agenda</a>
            <span class="separador-nav">|</span>
            <a href="logout.php" class="texto-elegante enlace-nav color-burdeos" style="font-weight:600;">Cerrar Sesión</a>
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

            <?php if ($es_pasado) { ?>
                <div class="aviso-historico">
                    <svg viewBox="0 0 24 24" style="width:20px;height:20px;fill:#854d0e;flex-shrink:0;">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                    Este evento pertenece al <strong>Archivo Histórico</strong>. Solo es posible editar el enlace multimedia.
                </div>
            <?php } ?>

            <form action="editar_actuacion.php" method="POST">

                <input type="hidden" name="id_actuacion" value="<?php echo $id; ?>">

                <div class="grupo-form">
                    <label>Fecha del evento:</label>
                    <input type="date" name="fecha"
                        class="input-form <?php echo $es_pasado ? 'input-bloqueado' : ''; ?>"
                        value="<?php echo htmlspecialchars($fecha); ?>"
                        <?php echo $es_pasado ? 'readonly' : 'required'; ?>>
                </div>

                <div class="grupo-form">
                    <label>Hora de convocatoria:</label>
                    <input type="time" name="hora"
                        class="input-form <?php echo $es_pasado ? 'input-bloqueado' : ''; ?>"
                        value="<?php echo htmlspecialchars($hora); ?>"
                        <?php echo $es_pasado ? 'readonly' : 'required'; ?>>
                </div>

                <div class="grupo-form">
                    <label>Tipo de Actuación:</label>
                    <input type="text" name="tipo"
                        class="input-form <?php echo $es_pasado ? 'input-bloqueado' : ''; ?>"
                        value="<?php echo htmlspecialchars($tipo); ?>"
                        <?php echo $es_pasado ? 'readonly' : 'required'; ?>>
                </div>

                <div class="grupo-form">
                    <label>Lugar / Localización:</label>
                    <input type="text" name="lugar"
                        class="input-form <?php echo $es_pasado ? 'input-bloqueado' : ''; ?>"
                        value="<?php echo htmlspecialchars($lugar); ?>"
                        <?php echo $es_pasado ? 'readonly' : 'required'; ?>>
                </div>

                <div class="grupo-form">
                    <label>Detalles / Descripción:</label>
                    <textarea name="descripcion"
                        class="input-form <?php echo $es_pasado ? 'input-bloqueado' : ''; ?>"
                        rows="4"
                        <?php echo $es_pasado ? 'readonly' : ''; ?>><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>

                <!-- El enlace multimedia siempre es editable -->
                <div class="grupo-form">
                    <label>Enlace Multimedia (YouTube/Vimeo):</label>
                    <input type="url" name="video_url" id="video_url" class="input-form"
                        value="<?php echo htmlspecialchars($fila['video_url']); ?>"
                        placeholder="https://www.youtube.com/watch?v=...">
                    <small class="texto-informativo-vacio">Deja este campo vacío si quieres eliminar el vídeo actual.</small>
                </div>

                <div class="botones-area">
                    <button type="submit" name="actualizar" class="btn">
                        <?php echo $es_pasado ? 'Guardar Enlace Multimedia' : 'Actualizar Evento'; ?>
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