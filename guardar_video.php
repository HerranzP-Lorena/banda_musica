<?php
// --- INICIO DEL BLOQUE PHP: Lógica para gestionar enlaces multimedia ---

// 1. Cargamos el archivo de conexión y sesión. Es la base para hablar con la BD.
include 'includes/db.php';

// 2. SEGURIDAD DE SESIÓN: Si el usuario no está logueado, lo expulsamos al login.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit(); // Cortamos la ejecución para proteger la privacidad de la App.
}

// 3. CONTROL DE ACCESO (ROLES): Identificamos quién intenta guardar el vídeo.
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// CANDADO: Solo Administradores y Directiva pueden editar el archivo histórico.
// Si un Músico o Profesor intenta entrar, lo mandamos al inicio.
if ($rol != 'Administrador' && $rol != 'admin' && $rol != 'Directiva') {
    header("Location: index.php");
    exit();
}

// 4. INICIALIZACIÓN DE VARIABLES:
$video_url = "";
$titulo_evento = "";
$id = 0; 

// 5. CARGA DE DATOS (MÉTODO GET): Se ejecuta al llegar desde la agenda.
if (isset($_GET['id'])) {
    // SEGURIDAD TFG: Casting a (int) para evitar que inyecten código por la URL.
    $id = (int)$_GET['id']; 
    
    // Consultamos la actuación para mostrarle al usuario QUÉ evento está editando.
    $query = "SELECT * FROM actuaciones WHERE id_actuacion = $id";
    $result = mysqli_query($db, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $fila = mysqli_fetch_assoc($result);
        $video_url = $fila['video_url']; // Cargamos el vídeo si ya tuviera uno.
        
        // Creamos una frase descriptiva: "Concierto en Plaza Mayor (15-05-2026)"
        $titulo_evento = $fila['tipo'] . " en " . $fila['lugar'] . " (" . date("d-m-Y", strtotime($fila['fecha'])) . ")";
    }
}

// 6. GUARDAR DATOS (MÉTODO POST): Se ejecuta al pulsar el botón de Guardar.
if (isset($_POST['guardar_video'])) {
    
    // Recuperamos el ID del campo oculto y el enlace del input.
    $id = (int)$_POST['id_actuacion'];
    // SEGURIDAD TFG: Limpiamos la URL para evitar ataques de Inyección SQL.
    $video_url = mysqli_real_escape_string($db, $_POST['video_url']); 

    // SQL UPDATE: Actualizamos SOLO la columna 'video_url' del ID seleccionado.
    $query = "UPDATE actuaciones SET video_url = '$video_url' WHERE id_actuacion = $id";
    $resultado = mysqli_query($db, $query);

    // 7. GESTIÓN DE RESPUESTA:
    if ($resultado) {
        // Éxito: Mensaje verde y volvemos a la agenda.
        $_SESSION['mensaje'] = "Enlace de vídeo guardado correctamente en el historial. 🎥";
        $_SESSION['tipo_mensaje'] = "exito";
        header("Location: actuaciones.php");
        exit();
    } else {
        // Fallo: Guardamos el error para mostrarlo en rojo.
        $error = "Error al vincular el vídeo: " . mysqli_error($db);
        
        // Re-generamos el título para que no se pierda al recargar la página por error.
        $query_titulo = "SELECT tipo, lugar, fecha FROM actuaciones WHERE id_actuacion = $id";
        $res_titulo = mysqli_query($db, $query_titulo);
        if($res_titulo && mysqli_num_rows($res_titulo) > 0){
            $fila_t = mysqli_fetch_assoc($res_titulo);
            $titulo_evento = $fila_t['tipo'] . " en " . $fila_t['lugar'] . " (" . date("d-m-Y", strtotime($fila_t['fecha'])) . ")";
        }
    }
}
// --- FIN DEL BLOQUE PHP ---
?>

<!DOCTYPE html>
<html lang="es"> <head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Añadir Vídeo - Banda de Música</title>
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
            <a href="actuaciones.php" class="texto-elegante enlace-nav">Agenda</a>
            <span class="separador-nav">|</span>
            <a href="logout.php" class="texto-elegante enlace-nav color-burdeos" style="font-weight:600;">Cerrar Sesión</a>
        </div>
    </div>

    <div class="mini-banner-interior" style="background-image: url('https://images.unsplash.com/photo-1465847899084-d164df4dedc6?auto=format&fit=crop&w=1920&q=80');">
        <h1>Archivo Multimedia</h1>
    </div>

    <div class="contenedor-interior">
        
        <div class="formulario-caja">
            <h2 class="texto-elegante titulo-mes-calendario">Vincular Vídeo</h2>

            <?php if(!empty($titulo_evento)) { ?>
                <div class="info-evento-vinculo">
                    <span class="etiqueta-pequena">Evento seleccionado:</span><br>
                    <span class="texto-evento-detalle"><?php echo htmlspecialchars($titulo_evento); ?></span>
                </div>
            <?php } ?>

            <?php if(isset($error)) { ?>
                <div class="alerta-error">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form action="guardar_video.php" method="POST">
                
                <input type="hidden" name="id_actuacion" value="<?php echo htmlspecialchars($id); ?>">

                <div class="grupo-form">
                    <label>Enlace de YouTube:</label>
                    <input type="url" name="video_url" class="input-form" value="<?php echo htmlspecialchars($video_url); ?>" placeholder="https://www.youtube.com/watch?v=..." required>
                    
                    <p class="texto-ayuda-form">
                        <svg class="icono-ayuda" viewBox="0 0 24 24"><path d="M11 7h2v2h-2zm0 4h2v6h-2zm1-9C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                        Copia y pega la dirección completa desde tu navegador.
                    </p>
                </div>

                <div class="botones-area">
                    <button type="submit" name="guardar_video" class="btn">
                        Guardar Enlace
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