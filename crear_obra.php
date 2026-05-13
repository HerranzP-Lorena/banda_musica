<?php
// --- INICIO DEL BLOQUE PHP: Lógica que se ejecuta en el servidor antes de cargar la web ---

// 1. Cargamos el archivo de conexión central (db.php ya contiene session_start).
// Este archivo es el que permite que la App se comunique con la base de datos de música.
include 'includes/db.php';

// 2. SEGURIDAD DE ACCESO: Verificamos si el usuario ha pasado por la pantalla de login.
// Si no existe la sesión 'usuario_logueado', lo enviamos de vuelta al login por seguridad.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit(); // Cortamos la ejecución para que nadie sin permiso vea el formulario.
}

// 3. RECUPERACIÓN DEL ROL: Identificamos si el usuario es Admin, Directiva, Profesor o Músico.
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// 4. CONTROL DE PRIVILEGIOS: En el archivo musical, permitimos crear contenido a Admin, Directiva y Profesores.
// El símbolo != significa "Diferente a". Si no es ninguno de los tres, lo mandamos al inicio.
if ($rol != 'Administrador' && $rol != 'admin' && $rol != 'Directiva' && $rol != 'Profesor') {
    header("Location: index.php");
    exit();
}

// 5. PROCESAMIENTO DEL FORMULARIO: Este bloque se activa solo si el usuario pulsa el botón de Guardar (POST).
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // SEGURIDAD TFG: Usamos mysqli_real_escape_string para "limpiar" los textos y las URLs.
    // Esto evita que caracteres extraños rompan la consulta o permitan ataques de Inyección SQL.
    $titulo = mysqli_real_escape_string($db, $_POST['titulo']);
    $compositor = mysqli_real_escape_string($db, $_POST['compositor']);
    $tipo = mysqli_real_escape_string($db, $_POST['tipo']);
    $enlace_partitura = mysqli_real_escape_string($db, $_POST['enlace_partitura']);
    $enlace_audio = mysqli_real_escape_string($db, $_POST['enlace_audio']);

    // 6. SQL: Preparamos la sentencia INSERT para crear la nueva ficha musical en la tabla 'repertorio'.
    $sql = "INSERT INTO repertorio (titulo, compositor, tipo, enlace_partitura, enlace_audio) 
            VALUES ('$titulo', '$compositor', '$tipo', '$enlace_partitura', '$enlace_audio')";

    // 7. EJECUCIÓN: Mandamos la orden a la base de datos y evaluamos si el resultado fue exitoso.
    if (mysqli_query($db, $sql)) {
        // Operación exitosa: guardamos un mensaje de confirmación y redirigimos al repertorio.
        $_SESSION['mensaje'] = "Obra musical añadida correctamente al archivo. 🎼";
        $_SESSION['tipo_mensaje'] = "exito";
        header("Location: repertorio.php");
        exit();
    } else {
        // Fallo técnico: capturamos el mensaje de error del servidor de base de datos.
        $error = "Error al guardar la obra musical: " . mysqli_error($db);
    }
}
// --- FIN DEL BLOQUE PHP ---
?>

<!DOCTYPE html>
<html lang="es"> <head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Añadir Obra - Archivo Musical</title>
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
        <h1>Añadir Nueva Obra</h1>
    </div>

    <div class="contenedor-interior">
        
        <div class="formulario-caja">
            <h2 class="texto-elegante titulo-mes-calendario">Ficha Técnica Musical</h2>

            <?php if(isset($error)) { ?>
                <div class="alerta-error">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form action="crear_obra.php" method="POST">
                
                <div class="grupo-form">
                    <label>Título de la Obra:</label>
                    <input type="text" name="titulo" class="input-form" required placeholder="Ej: EL Gato Montés">
                </div>

                <div class="grupo-form">
                    <label>Compositor:</label>
                    <input type="text" name="compositor" class="input-form" required placeholder="Ej: Manuel Penella Moreno">
                </div>

                <div class="grupo-form">
                    <label>Tipo / Género Musical:</label>
                    <input type="text" name="tipo" class="input-form" required placeholder="Ej: Pasodoble, Marcha Mora, BSO...">
                </div>

                <div class="grupo-form">
                    <label>Enlace a Partituras (Opcional):</label>
                    <input type="url" name="enlace_partitura" class="input-form" placeholder="Enlace de Google Drive, Dropbox...">
                </div>

                <div class="grupo-form">
                    <label>Enlace a Audio/Vídeo (Opcional):</label>
                    <input type="url" name="enlace_audio" class="input-form" placeholder="Enlace de YouTube, Spotify...">
                </div>

                <div class="botones-area">
                    <button type="submit" class="btn">
                        Guardar Obra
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