<?php
// --- INICIO DEL BLOQUE PHP: Lógica de servidor para la creación de usuarios ---

// 1. Cargamos la conexión a la base de datos (db.php ya tiene session_start).
include 'includes/db.php';

// 2. SEGURIDAD DE SESIÓN: Comprobamos si el usuario ha pasado por el login.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// 3. RECUPERACIÓN DE DATOS: Obtenemos el rango del usuario.
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// 4. CONTROL DE ACCESO (CANDADO): Solo los Administradores pueden crear usuarios.
if ($rol != 'Administrador' && $rol != 'admin') {
    header("Location: index.php");
    exit();
}

// 5. PROCESAMIENTO DEL FORMULARIO: Este bloque se activa solo al enviar el formulario (POST).
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nuevo_user = mysqli_real_escape_string($db, $_POST['nombre_usuario']);
    $pass = $_POST['password'];
    $confirma_pass = $_POST['confirma_password'];
    $rol_nuevo = mysqli_real_escape_string($db, $_POST['rol']);

    // VALIDACIÓN: Comprobamos que las dos contraseñas escritas coincidan.
    if ($pass !== $confirma_pass) {
        $error = "❌ Las contraseñas no coinciden. Por favor, compruébalas.";
    } else {
        // --- PUNTO CLAVE TFG: SEGURIDAD BCRYPT ---
        // Generamos un hash seguro. Nunca guardamos la clave real en la base de datos.
        $pass_cifrada = password_hash($pass, PASSWORD_BCRYPT);

        $sql = "INSERT INTO usuarios (nombre_usuario, password, rol) 
                VALUES ('$nuevo_user', '$pass_cifrada', '$rol_nuevo')";

        if (mysqli_query($db, $sql)) {
            $_SESSION['mensaje'] = "Usuario creado con éxito. 🔑";
            $_SESSION['tipo_mensaje'] = "exito";
            header("Location: usuarios.php");
            exit();
        } else {
            $error = "❌ Error al registrar el acceso: " . mysqli_error($db);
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
    <title>Añadir Usuario - Banda de Música</title>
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
            <a href="logout.php" class="texto-elegante enlace-nav color-burdeos" style="font-weight:600;">Cerrar Sesión</a>
        </div>
    </div>

    <div class="mini-banner-interior" style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1920&q=80');">
        <h1>Añadir Nuevo Acceso</h1>
    </div>

    <div class="contenedor-interior">
        <div class="formulario-caja">
            <h2 class="texto-elegante titulo-mes-calendario">Credenciales del Sistema</h2>

            <?php if (!empty($error)) { ?>
                <div class="alerta-error">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form action="crear_usuario.php" method="POST" autocomplete="off">

                <div class="grupo-form">
                    <label>Nombre de Usuario (Login):</label>
                    <input type="text" name="nombre_usuario" class="input-form" required autocomplete="none" placeholder="Ej: clarinete_juan">
                </div>

                <div class="grupo-form">
                    <label>Contraseña de acceso:</label>
                    <!-- Campo contraseña con icono de ojo -->
                    <div class="input-password-wrapper">
                        <input type="password" name="password" id="password" class="input-form" required autocomplete="new-password" placeholder="Clave de acceso segura">
                        <button type="button" class="btn-ver-password" onclick="togglePassword('password', this)" aria-label="Mostrar u ocultar contraseña">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- CAMPO NUEVO: Repetir contraseña para confirmar que no hay errores al escribir -->
                <div class="grupo-form">
                    <label>Repetir Contraseña:</label>
                    <div class="input-password-wrapper">
                        <input type="password" name="confirma_password" id="confirma-password" class="input-form" required autocomplete="new-password" placeholder="Repite la contraseña anterior">
                        <button type="button" class="btn-ver-password" onclick="togglePassword('confirma-password', this)" aria-label="Mostrar u ocultar contraseña">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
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
                svg.innerHTML = `
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                    <line x1="1" y1="1" x2="23" y2="23"/>
                `;
            } else {
                // Ocultamos la contraseña y volvemos al icono de "ojo abierto"
                input.type = 'password';
                svg.innerHTML = `
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
            }
        }
    </script>

</body>
</html>