<?php
// --- INICIO DEL BLOQUE PHP: Lógica de servidor para la edición de integrantes ---

// 1. Cargamos la conexión a la base de datos y la configuración de sesión activa.
include 'includes/db.php';

// 2. SEGURIDAD: Comprobamos si el usuario ha iniciado sesión.
// Si no existe la sesión, lo redirigimos fuera de la App para proteger los datos.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit(); // Detenemos la ejecución del script.
}

// 3. RECUPERACIÓN DE DATOS DE SESIÓN: Obtenemos el rango del usuario (Admin, Directiva o Músico).
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// 4. CONTROL DE ACCESO (CANDADO): Solo la cúpula directiva o administradores pueden editar fichas.
// El símbolo != significa "Diferente a". Si no tiene permiso, lo mandamos al inicio.
if ($rol != 'Administrador' && $rol != 'admin' && $rol != 'Directiva') {
    header("Location: index.php");
    exit();
}

// 5. CARGA DE DATOS EXISTENTES (MÉTODO GET):
// Al entrar en esta página, recibimos el ID del músico por la URL para saber a quién editar.
if (isset($_GET['id'])) {
    
    // SEGURIDAD TFG: Forzamos el ID a número entero (int) para evitar ataques por URL.
    $id_musico = (int)$_GET['id'];
    
    // Consultamos todos los campos del músico seleccionado en la tabla 'musicos'.
    $query = "SELECT * FROM musicos WHERE id_musico = $id_musico";
    $result = mysqli_query($db, $query);

    // Si encontramos el registro, guardamos sus datos en variables para rellenar el formulario.
    if (mysqli_num_rows($result) == 1) {
        $fila = mysqli_fetch_assoc($result); // Obtenemos el registro como array asociativo.
        $nombre = $fila['nombre'];
        $apellidos = $fila['apellidos'];
        $instrumento = $fila['instrumento'];
        $familia = $fila['familia'];
        $telefono = $fila['telefono'];
        $email = $fila['email'];
        $fecha_alta = $fila['fecha_alta'];
    } else {
        // Si el ID es falso o no existe, devolvemos al usuario al listado de la plantilla.
        header("Location: musicos.php");
        exit();
    }
}

// 6. ACTUALIZACIÓN DE DATOS (MÉTODO POST):
// Este bloque se ejecuta solo cuando el usuario pulsa el botón de "Actualizar Información".
if (isset($_POST['actualizar'])) {
    
    // Recuperamos el ID del campo oculto y nos aseguramos de que sea un número.
    $id = (int)$_POST['id_musico'];
    
    // SEGURIDAD TFG: Limpiamos los textos introducidos con escape_string para evitar Inyecciones SQL.
    $nombre = mysqli_real_escape_string($db, $_POST['nombre']);
    $apellidos = mysqli_real_escape_string($db, $_POST['apellidos']);
    $instrumento = mysqli_real_escape_string($db, $_POST['instrumento']);
    $familia = mysqli_real_escape_string($db, $_POST['familia']);
    $telefono = mysqli_real_escape_string($db, $_POST['telefono']);
    $email = mysqli_real_escape_string($db, $_POST['email']);

    // Preparamos la sentencia SQL UPDATE para sobreescribir los datos en el registro correcto.
    $query = "UPDATE musicos SET nombre = '$nombre', apellidos = '$apellidos', instrumento = '$instrumento', 
              familia = '$familia', telefono = '$telefono', email = '$email' WHERE id_musico = $id";
    
    // Ejecutamos la orden en la base de datos.
    $resultado = mysqli_query($db, $query);
    
    // 7. GESTIÓN DE NOTIFICACIONES Y REDIRECCIÓN FINAL:
    if ($resultado) {
        // Si la actualización fue exitosa, preparamos un mensaje de confirmación en la sesión.
        $_SESSION['mensaje'] = "Datos del músico actualizados correctamente. ✅";
        $_SESSION['tipo_mensaje'] = "exito";
        header("Location: musicos.php");
        exit();
    } else {
        // Si hubo un fallo técnico, capturamos el mensaje de error para informarlo.
        $error = "No se pudieron actualizar los datos: " . mysqli_error($db);
    }
}
// --- FIN DEL BLOQUE PHP ---
?>

<!DOCTYPE html>
<html lang="es"> <head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Editar Músico - Banda de Música</title>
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
        <h1>Editar Ficha del Músico</h1>
    </div>

    <div class="contenedor-interior">
        
        <div class="formulario-caja">
            <h2 class="texto-elegante titulo-mes-calendario">Modificar Datos</h2>

            <?php if(isset($error)) { ?>
                <div class="alerta-error">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form action="editar_musico.php" method="POST">
                
                <input type="hidden" name="id_musico" value="<?php echo htmlspecialchars($id_musico); ?>">

                <div class="grupo-form">
                    <label>Nombre:</label>
                    <input type="text" name="nombre" class="input-form" value="<?php echo htmlspecialchars($nombre); ?>" required>
                </div>

                <div class="grupo-form">
                    <label>Apellidos:</label>
                    <input type="text" name="apellidos" class="input-form" value="<?php echo htmlspecialchars($apellidos); ?>" required>
                </div>

                <div class="grupo-form">
                    <label>Instrumento:</label>
                    <input type="text" name="instrumento" class="input-form" value="<?php echo htmlspecialchars($instrumento); ?>" required>
                </div>

                <div class="grupo-form">
                    <label>Familia instrumental:</label>
                    <select name="familia" class="input-form" required>
                        <option value="Viento Madera" <?php if($familia == 'Viento Madera') echo 'selected'; ?>>Viento Madera</option>
                        <option value="Viento Metal" <?php if($familia == 'Viento Metal') echo 'selected'; ?>>Viento Metal</option>
                        <option value="Percusión" <?php if($familia == 'Percusión') echo 'selected'; ?>>Percusión</option>
                        <option value="Cuerda" <?php if($familia == 'Cuerda') echo 'selected'; ?>>Cuerda</option>
                        <option value="Otro" <?php if($familia == 'Otro') echo 'selected'; ?>>Otro</option>
                    </select>
                </div>

                <div class="grupo-form">
                    <label>Teléfono de contacto:</label>
                    <input type="text" name="telefono" class="input-form" value="<?php echo htmlspecialchars($telefono); ?>">
                </div>

                <div class="grupo-form">
                    <label>Correo electrónico:</label>
                    <input type="email" name="email" class="input-form" value="<?php echo htmlspecialchars($email); ?>">
                </div>

                <div class="grupo-form">
                    <label>Fecha de alta en el sistema:</label>
                    <input type="text" name="fecha_alta" class="input-form" value="<?php echo htmlspecialchars($fecha_alta); ?>" readonly>
                </div>

                <div class="botones-area">
                    <button type="submit" name="actualizar" class="btn">
                        Actualizar Información
                    </button>
                    
                    <a href="musicos.php" class="btn-gris">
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