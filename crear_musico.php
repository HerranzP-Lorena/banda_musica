<?php
// --- INICIO DEL BLOQUE PHP: Lógica que procesa el servidor ---

// 1. Cargamos la conexión a la base de datos (db.php ya tiene session_start).
// Esto permite que el archivo sepa dónde guardar los datos y quién está navegando.
include 'includes/db.php';

// 2. SEGURIDAD DE SESIÓN: Comprobamos si el usuario ha pasado por el login.
// Si no existe la variable 'usuario_logueado', lo expulsamos a login.php.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit(); // Detenemos la lectura del código por seguridad.
}

// 3. RECUPERACIÓN DE DATOS: Obtenemos el rango del usuario (Admin, Directiva o Músico).
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// 4. CONTROL DE ACCESO (EL CANDADO): Solo permitimos que entren Administradores o Directiva.
// El símbolo != significa "Diferente a". Si no es uno de ellos, se va al index.php.
if ($rol != 'Administrador' && $rol != 'admin' && $rol != 'Directiva') {
    header("Location: index.php");
    exit();
}

// 5. PROCESAMIENTO DEL FORMULARIO: Este bloque se activa solo al enviar el formulario (POST).
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // SEGURIDAD TFG: Usamos mysqli_real_escape_string para "limpiar" los datos que escribe el usuario.
    // Esto evita ataques de Inyección SQL, donde alguien intentaría meter código malicioso.
    $nombre = mysqli_real_escape_string($db, $_POST['nombre']);
    $apellidos = mysqli_real_escape_string($db, $_POST['apellidos']);
    $instrumento = mysqli_real_escape_string($db, $_POST['instrumento']);
    $familia = mysqli_real_escape_string($db, $_POST['familia']);
    $telefono = mysqli_real_escape_string($db, $_POST['telefono']);

    // 6. OPERACIÓN EN BASE DE DATOS: Preparamos la orden para insertar al nuevo integrante.
    // CORRECCIÓN: Añadimos fecha_alta con CURDATE() para que MySQL guarde automáticamente
    // la fecha actual del servidor en el momento en que se registra al músico.
    $sql = "INSERT INTO musicos (nombre, apellidos, instrumento, familia, telefono, fecha_alta) 
            VALUES ('$nombre', '$apellidos', '$instrumento', '$familia', '$telefono', CURDATE())";

    // 7. EJECUCIÓN: Mandamos la orden a la base de datos y comprobamos si fue exitosa.
    if (mysqli_query($db, $sql)) {
        // Guardamos un mensaje de éxito en la sesión para mostrarlo después.
        $_SESSION['mensaje'] = "Músico añadido correctamente a la plantilla. ✅";
        $_SESSION['tipo_mensaje'] = "exito";
        // Redirigimos a la pantalla principal de la plantilla de músicos.
        header("Location: musicos.php");
        exit();
    } else {
        // Si hay un fallo técnico, capturamos el mensaje de error.
        $error = "Error al guardar en el sistema: " . mysqli_error($db);
    }
}
// --- FIN DEL BLOQUE PHP ---
?>

<!DOCTYPE html>
<html lang="es"> <head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Añadir Músico - Banda de Música</title>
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
            <a href="musicos.php" class="texto-elegante enlace-nav">Plantilla</a>
            <span class="separador-nav">|</span>
            <a href="logout.php" class="texto-elegante enlace-nav color-burdeos" style="font-weight:600;">Cerrar Sesión</a>
        </div>
    </div>

    <div class="mini-banner-interior" style="background-image: url('https://images.unsplash.com/photo-1511192336575-5a79af67a629?auto=format&fit=crop&w=1920&q=80');">
        <h1>Añadir Nuevo Músico</h1>
    </div>

    <div class="contenedor-interior">
        
        <div class="formulario-caja">
            <h2 class="texto-elegante titulo-mes-calendario">Ficha de Ingreso</h2>

            <?php if(isset($error)) { ?>
                <div class="alerta-error">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form action="crear_musico.php" method="POST">
                
                <div class="grupo-form">
                    <label>Nombre del integrante:</label>
                    <input type="text" name="nombre" class="input-form" required>
                </div>

                <div class="grupo-form">
                    <label>Apellidos:</label>
                    <input type="text" name="apellidos" class="input-form" required>
                </div>

                <div class="grupo-form">
                    <label>Instrumento principal:</label>
                    <input type="text" name="instrumento" class="input-form" placeholder="Ej: Clarinete, Trompeta..." required>
                </div>

                <div class="grupo-form">
                    <label>Familia instrumental:</label>
                    <select name="familia" class="input-form" required>
                        <option value="Viento Madera">Viento Madera</option>
                        <option value="Viento Metal">Viento Metal</option>
                        <option value="Percusión">Percusión</option>
                        <option value="Cuerda">Cuerda</option>
                    </select>
                </div>

                <div class="grupo-form">
                    <label>Teléfono de contacto:</label>
                    <input type="text" name="telefono" class="input-form" placeholder="Número de móvil o fijo...">
                </div>

                <div class="botones-area">
                    <button type="submit" class="btn">
                        Guardar Músico
                    </button>
                    
                    <a href="musicos.php" class="btn-gris">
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