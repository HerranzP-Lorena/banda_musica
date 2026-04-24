<?php
// --- INICIO DEL BLOQUE PHP: Lógica de seguridad personal ---

// 1. Cargamos la conexión a la base de datos (db.php ya activa la sesión).
include 'includes/db.php';

// 2. SEGURIDAD: Si no hay usuario logueado, lo mandamos al login.
// No permitimos que nadie acceda a la configuración sin identificarse.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// 3. RECUPERACIÓN DE PERFIL: Sacamos el rol para la cabecera.
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// 4. PROCESAMIENTO DEL CAMBIO DE CLAVE (MÉTODO POST):
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nueva_pass = $_POST['nueva_password'];
    $confirma_pass = $_POST['confirma_password'];

    // VALIDACIÓN DE SEGURIDAD: Comprobamos que el usuario ha escrito lo mismo en ambos cuadros.
    if ($nueva_pass === $confirma_pass) {
        
        // Obtenemos el ID del usuario actual desde la "caja fuerte" de la sesión.
        $id_usuario = $_SESSION['id_usuario'];
        
        // --- PUNTO CLAVE TFG: SEGURIDAD BCRYPT ---
        // Generamos un hash seguro. Nunca guardamos la clave real "1234",
        // sino una cadena cifrada irreversible.
        $pass_encriptada = password_hash($nueva_pass, PASSWORD_BCRYPT);

        // 5. SQL UPDATE: Actualizamos la contraseña del usuario logueado.
        $sql = "UPDATE usuarios SET password = '$pass_encriptada' WHERE id_usuario = $id_usuario";
        
        if (mysqli_query($db, $sql)) {
            // Éxito: Guardamos confirmación visual.
            $_SESSION['mensaje'] = "Tu contraseña ha sido actualizada con éxito. ✅";
            $_SESSION['tipo_mensaje'] = "exito";
        } else {
            // Error técnico: Fallo en la base de datos.
            $_SESSION['mensaje'] = "Error técnico al guardar en la base de datos.";
            $_SESSION['tipo_mensaje'] = "error";
        }
    } else {
        // Error de validación: Las claves no coinciden.
        $_SESSION['mensaje'] = "Las contraseñas no coinciden. Inténtalo de nuevo.";
        $_SESSION['tipo_mensaje'] = "error";
    }
    
    // 6. REDIRECCIÓN: Limpiamos el formulario para evitar re-envíos accidentales.
    header("Location: perfil.php");
    exit();
}
// --- FIN DEL BLOQUE PHP ---
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Banda de Música</title>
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
            <a href="logout.php" class="texto-elegante enlace-nav color-burdeos enlace-logout">Cerrar Sesión</a>
        </div>
    </div>

    <div class="mini-banner-interior" style="background-image: url('https://images.unsplash.com/photo-1507838153414-b4b713384a76?auto=format&fit=crop&w=1920&q=80');">
        <h1>Configuración de Cuenta</h1>
    </div>

    <div class="contenedor-interior">
        
        <div class="formulario-caja">
            
            <h2 class="texto-elegante titulo-mes-calendario">Ajustes de Seguridad</h2>

            <?php if(isset($_SESSION['mensaje'])) { 
                $clase_alerta = ($_SESSION['tipo_mensaje'] == 'error') ? 'alerta-error' : 'alerta-exito';
            ?>
                <div class="<?php echo $clase_alerta; ?>">
                    <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']); ?>
                </div>
            <?php } ?>

            <p class="usuario-info-texto">
                Usuario activo: <span class="nombre-resaltado"><?php echo htmlspecialchars($_SESSION['usuario_logueado']); ?></span>
            </p>

            <form action="perfil.php" method="POST">
                
                <div class="grupo-form">
                    <label>Nueva Contraseña:</label>
                    <input type="password" name="nueva_password" class="input-form" required placeholder="Mínimo 6 caracteres sugerido">
                </div>

                <div class="grupo-form">
                    <label>Confirmar Contraseña:</label>
                    <input type="password" name="confirma_password" class="input-form" required placeholder="Repite la contraseña anterior">
                </div>

                <div class="botones-area">
                    <button type="submit" class="btn">
                        Guardar Nueva Clave
                    </button>
                    
                    <a href="index.php" class="btn-gris">
                        Volver al inicio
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