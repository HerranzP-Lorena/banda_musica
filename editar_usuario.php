<?php
// --- INICIO DEL BLOQUE PHP: Lógica de servidor para la edición de usuarios ---

// 1. Cargamos la conexión a la base de datos y la configuración de sesión activa.
include 'includes/db.php';

// 2. SEGURIDAD: Comprobamos si el usuario ha iniciado sesión.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// 3. RECUPERACIÓN DE DATOS DE SESIÓN: Obtenemos el rango del usuario.
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// 4. CONTROL DE ACCESO (CANDADO): Solo los Administradores pueden editar usuarios.
if ($rol != 'Administrador' && $rol != 'admin') {
    header("Location: index.php");
    exit();
}

// 5. CARGA DE DATOS EXISTENTES (MÉTODO GET):
if (isset($_GET['id'])) {

    // SEGURIDAD TFG: Forzamos el ID a número entero (int) para evitar ataques por URL.
    $id_usuario = (int)$_GET['id'];

    $query = "SELECT * FROM usuarios WHERE id_usuario = $id_usuario";
    $result = mysqli_query($db, $query);

    if (mysqli_num_rows($result) == 1) {
        $fila = mysqli_fetch_assoc($result);
        $nombre_usuario = $fila['nombre_usuario'];
        $rol_usuario = $fila['rol'];
    } else {
        header("Location: usuarios.php");
        exit();
    }
}

// 6. ACTUALIZACIÓN DE DATOS (MÉTODO POST):
$error = "";

if (isset($_POST['actualizar'])) {

    $id = (int)$_POST['id_usuario'];
    $nombre_usuario = mysqli_real_escape_string($db, $_POST['nombre_usuario']);
    $rol_usuario = mysqli_real_escape_string($db, $_POST['rol_usuario']);

    // VALIDACIÓN: Si se ha escrito contraseña, comprobamos que las dos coincidan.
    if (!empty($_POST['nueva_password'])) {
        if ($_POST['nueva_password'] !== $_POST['confirma_password']) {
            // Las contraseñas no coinciden: guardamos el error y NO actualizamos nada.
            $error = "❌ Las contraseñas no coinciden. Por favor, compruébalas.";
        } else {
            // --- PUNTO CLAVE TFG: SEGURIDAD BCRYPT ---
            // Coinciden: generamos el hash seguro antes de guardar.
            $pass_encriptada = password_hash($_POST['nueva_password'], PASSWORD_BCRYPT);
            $sql_pass = ", password = '$pass_encriptada'";
        }
    } else {
        // Si no se escribe nada, la contraseña actual no se modifica.
        $sql_pass = "";
    }

    // Solo ejecutamos el UPDATE si no hay error de validación.
    if (empty($error)) {

        $query = "UPDATE usuarios SET 
                    nombre_usuario = '$nombre_usuario', 
                    rol = '$rol_usuario'
                    $sql_pass
                  WHERE id_usuario = $id";

        $resultado = mysqli_query($db, $query);

        // 7. GESTIÓN DE NOTIFICACIONES Y REDIRECCIÓN FINAL:
        if ($resultado) {
            $_SESSION['mensaje'] = "Usuario actualizado correctamente. ✅";
            $_SESSION['tipo_mensaje'] = "exito";
            header("Location: usuarios.php");
            exit();
        } else {
            $error = "❌ No se pudieron actualizar los datos: " . mysqli_error($db);
        }
    }
}
// --- FIN DEL BLOQUE PHP ---
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - Banda de Música</title>
    <link rel="stylesheet" href="css/estilos.css?v=<?php echo time(); ?>">
    <style>
        /* Contenedor relativo para posicionar el ojo dentro del input de contraseña */
        .input-password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-password-wrapper .input-form {
            width: 100%;
            padding-right: 2.5rem;
        }
        .btn-ver-password {
            position: absolute;
            right: 0.75rem;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            color: #888;
            display: flex;
            align-items: center;
        }
        .btn-ver-password:hover { color: #333; }
        .btn-ver-password svg { width: 20px; height: 20px; }

        /* Estilo del error para que resalte igual que el éxito pero en rojo */
        .alerta-error {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            margin-bottom: 25px;
            border: 1px solid #fca5a5;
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
            <a href="usuarios.php" class="texto-elegante enlace-nav">Usuarios</a>
            <span class="separador-nav">|</span>
            <a href="logout.php" class="texto-elegante enlace-nav color-burdeos" style="font-weight:600;">Cerrar Sesión</a>
        </div>
    </div>

    <div class="mini-banner-interior" style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1920&q=80');">
        <h1>Editar Usuario</h1>
    </div>

    <div class="contenedor-interior">

        <div class="formulario-caja">
            <h2 class="texto-elegante titulo-mes-calendario">Modificar Datos de Acceso</h2>

            <?php if (!empty($error)) { ?>
                <div class="alerta-error">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form action="editar_usuario.php" method="POST">

                <input type="hidden" name="id_usuario" value="<?php echo htmlspecialchars($id_usuario); ?>">

                <div class="grupo-form">
                    <label>Nombre de Usuario:</label>
                    <input type="text" name="nombre_usuario" class="input-form" value="<?php echo htmlspecialchars($nombre_usuario); ?>" required>
                </div>

                <div class="grupo-form">
                    <label>Rol / Rango:</label>
                    <select name="rol_usuario" class="input-form" required>
                        <option value="Músico"        <?php if($rol_usuario == 'Músico')        echo 'selected'; ?>>Músico</option>
                        <option value="Profesor"      <?php if($rol_usuario == 'Profesor')      echo 'selected'; ?>>Profesor</option>
                        <option value="Directiva"     <?php if($rol_usuario == 'Directiva')     echo 'selected'; ?>>Directiva</option>
                        <option value="Administrador" <?php if($rol_usuario == 'Administrador' || $rol_usuario == 'admin') echo 'selected'; ?>>Administrador</option>
                    </select>
                </div>

                <div class="grupo-form">
                    <label>Nueva Contraseña: <small class="texto-informativo-vacio">(Déjalo vacío para no cambiarla)</small></label>
                    <div class="input-password-wrapper">
                        <input type="password" name="nueva_password" id="nueva-password" class="input-form" placeholder="Escribe solo si quieres cambiarla">
                        <button type="button" class="btn-ver-password" onclick="togglePassword('nueva-password', this)" aria-label="Mostrar u ocultar contraseña">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- CAMPO NUEVO: Repetir contraseña para confirmar que no hay errores al escribir -->
                <div class="grupo-form">
                    <label>Repetir Nueva Contraseña:</label>
                    <div class="input-password-wrapper">
                        <input type="password" name="confirma_password" id="confirma-password" class="input-form" placeholder="Repite la contraseña anterior">
                        <button type="button" class="btn-ver-password" onclick="togglePassword('confirma-password', this)" aria-label="Mostrar u ocultar contraseña">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="botones-area">
                    <button type="submit" name="actualizar" class="btn">
                        Actualizar Usuario
                    </button>

                    <a href="usuarios.php" class="btn-gris">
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

    <script>
        // FUNCIÓN TOGGLE: Alterna el input entre tipo "password" (oculto) y "text" (visible).
        function togglePassword(inputId, boton) {
            const input = document.getElementById(inputId);
            const svg = boton.querySelector('svg');

            if (input.type === 'password') {
                // Mostramos la contraseña y cambiamos el icono a "ojo tachado"
                input.type = 'text';