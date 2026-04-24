<?php
// --- LÓGICA PHP (Mantenemos toda la seguridad y el hashing que explicamos antes) ---
include 'includes/db.php';

if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

if ($rol != 'Administrador' && $rol != 'admin') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nuevo_user = mysqli_real_escape_string($db, $_POST['nombre_usuario']);
    $pass = $_POST['password']; 
    $rol_nuevo = mysqli_real_escape_string($db, $_POST['rol']);
    $pass_cifrada = password_hash($pass, PASSWORD_BCRYPT);
    
    $sql = "INSERT INTO usuarios (nombre_usuario, password, rol) VALUES ('$nuevo_user', '$pass_cifrada', '$rol_nuevo')";
    
    if (mysqli_query($db, $sql)) {
        $_SESSION['mensaje'] = "Usuario creado con éxito. 🔑";
        $_SESSION['tipo_mensaje'] = "exito";
        header("Location: usuarios.php");
        exit();
    } else {
        $error = "Error al registrar el acceso: " . mysqli_error($db);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir Usuario - Banda de Música</title>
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
            <a href="logout.php" class="texto-elegante enlace-nav color-burdeos" style="font-weight:600;">Cerrar Sesión</a>
        </div>
    </div>

    <div class="mini-banner-interior" style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1920&q=80');">
        <h1>Añadir Nuevo Acceso</h1>
    </div>

    <div class="contenedor-interior">
        <div class="formulario-caja">
            <h2 class="texto-elegante titulo-mes-calendario">Credenciales del Sistema</h2>

            <?php if(isset($error)) { echo "<div class='alerta-error'>$error</div>"; } ?>

            <form action="crear_usuario.php" method="POST" autocomplete="off">
                
                <div class="grupo-form">
                    <label>Nombre de Usuario (Login):</label>
                    <input type="text" name="nombre_usuario" class="input-form" required autocomplete="none" placeholder="Ej: clarinete_juan">
                </div>

                <div class="grupo-form">
                    <label>Contraseña de acceso:</label>
                    <input type="password" name="password" class="input-form" required autocomplete="new-password" placeholder="Clave de acceso seguro">
                </div>

                <div class="grupo-form">
                    <label>Rol / Permisos en la App:</label>
                    <select name="rol" class="input-form" required>
                        <option value="Administrador">Administrador</option>
                        <option value="Profesor">Profesor</option>
                        <option value="Directiva">Directiva</option>
                        <option value="Músico" selected>Músico</option>
                    </select>
                </div>

                <div class="botones-area">
                    <button type="submit" class="btn">
                        Guardar Usuario
                    </button>
                    
                    <a href="usuarios.php" class="btn-gris">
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