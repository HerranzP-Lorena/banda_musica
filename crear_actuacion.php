<?php
// --- INICIO DEL BLOQUE PHP: Lógica que procesa el servidor antes de mostrar la página ---

// 1. Incluimos la conexión a la base de datos (contiene la configuración y el inicio de sesión).
include 'includes/db.php';

// 2. SEGURIDAD: Comprobamos si el usuario ha iniciado sesión correctamente.
// Si no existe la variable 'usuario_logueado', lo enviamos de vuelta al login.php.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit(); // Detenemos la lectura del código por seguridad.
}

// 3. RECUPERACIÓN DE DATOS: Obtenemos el rango del usuario desde la sesión (Admin, Directiva o Músico).
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// 4. CONTROL DE ACCESO: Solo permitimos que entren Administradores o miembros de la Directiva.
// Si el rol es diferente a estos tres valores permitidos, lo mandamos a la página de inicio.
if ($rol != 'Administrador' && $rol != 'admin' && $rol != 'Directiva') {
    header("Location: index.php");
    exit();
}

// 5. PROCESAMIENTO: Este bloque se ejecuta solo si el usuario pulsa el botón de enviar (POST).
if (isset($_POST['guardar_actuacion'])) {
    
    // SEGURIDAD TFG: Usamos mysqli_real_escape_string para "limpiar" los datos que escribe el usuario.
    // Esto evita que puedan hackear la base de datos inyectando código SQL malicioso.
    $fecha = mysqli_real_escape_string($db, $_POST['fecha']);
    $hora = mysqli_real_escape_string($db, $_POST['hora']);
    $tipo = mysqli_real_escape_string($db, $_POST['tipo']);
    $lugar = mysqli_real_escape_string($db, $_POST['lugar']);
    $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']);

    // 6. SQL: Preparamos la orden para insertar la nueva fila en la tabla de la base de datos.
    $sql = "INSERT INTO actuaciones (fecha, hora, tipo, lugar, descripcion) 
            VALUES ('$fecha', '$hora', '$tipo', '$lugar', '$descripcion')";

    // 7. EJECUCIÓN: Mandamos la orden a la base de datos y guardamos el resultado (éxito o fallo).
    $resultado = mysqli_query($db, $sql);

    // 8. NOTIFICACIÓN: Si se guardó bien, preparamos un mensaje verde y volvemos a la agenda.
    if ($resultado) {
        $_SESSION['mensaje'] = "Actuación registrada correctamente. 📅";
        $_SESSION['tipo_mensaje'] = "exito";
        header("Location: actuaciones.php");
        exit();
    } else {
        // Si falló, guardamos el mensaje de error para mostrarlo en rojo.
        $_SESSION['mensaje'] = "Error al guardar en la base de datos: " . mysqli_error($db);
        $_SESSION['tipo_mensaje'] = "error";
    }
}
// --- FIN DEL BLOQUE PHP ---
?>

<!DOCTYPE html>
<html lang="es"> <head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Añadir Actuación - Banda de Música</title>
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
        <h1>Nueva Actuación</h1>
    </div>

    <div class="contenedor-interior">
        
        <div class="formulario-caja">
            <h2 class="texto-elegante titulo-mes-calendario">Detalles del Evento</h2>

            <?php if(isset($_SESSION['mensaje']) && $_SESSION['tipo_mensaje'] == 'error') { ?>
                <div class="alerta-error">
                    <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']); ?>
                </div>
            <?php } ?>

            <form action="crear_actuacion.php" method="POST">
                
                <div class="grupo-form">
                    <label>Fecha de la actuación:</label> 
                    <input type="date" name="fecha" class="input-form" required>
                </div>

                <div class="grupo-form">
                    <label>Hora de convocatoria:</label>
                    <input type="time" name="hora" class="input-form" required>
                </div>

                <div class="grupo-form">
                    <label>Tipo de Actuación:</label>
                    <input type="text" name="tipo" class="input-form" placeholder="Ej: Concierto, Ensayo, Pasacalles..." required>
                </div>

                <div class="grupo-form">
                    <label>Lugar / Ubicación:</label>
                    <input type="text" name="lugar" class="input-form" placeholder="Pueblo, plaza o teatro..." required>
                </div>

                <div class="grupo-form">
                    <label>Detalles adicionales:</label>
                    <textarea name="descripcion" class="input-form" rows="4" placeholder="Indicar aquí el repertorio, uniforme o puntos de encuentro..."></textarea>
                </div>

                <div class="botones-area">
                    <button type="submit" name="guardar_actuacion" class="btn">
                        Guardar Actuación en la App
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