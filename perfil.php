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
    <style>
        /* Contenedor relativo para posicionar el ojo dentro del input */
        .input-password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-password-wrapper .input-form {
            width: 100%;
            padding-right: 2.5rem; /* Espacio para que el ojo no tape el texto */
        }
        /* Botón del ojo: sin fondo, posicionado a la derecha */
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
        .btn-ver-password:hover {
            color: #333;
        }
        .btn-ver-password svg {
            width: 20px;
            height: 20px;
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
                    <?php 
                        echo $_SESSION['mensaje']; 
                        // Se eliminan las variables de sesión para que el mensaje no vuelva a aparecer
                        unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']); 
                    ?>
                </div>
            <?php } ?>

            <p class="usuario-info-texto">
                Usuario activo: <span class="nombre-resaltado"><?php echo htmlspecialchars($_SESSION['usuario_logueado']); ?></span>
            </p>

            <form action="perfil.php" method="POST">
                
                <div class="grupo-form">
                    <label>Nueva Contraseña:</label>
                    <!-- Envolvemos el input en un div relativo para colocar el ojo encima -->
                    <div class="input-password-wrapper">
                        <input type="password" name="nueva_password" id="nueva-password" class="input-form" required placeholder="Mínimo 6 caracteres sugerido">
                        <!-- Botón ojo para el campo de nueva contraseña -->
                        <button type="button" class="btn-ver-password" onclick="togglePassword('nueva-password', this)" aria-label="Mostrar u ocultar contraseña">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="grupo-form">
                    <label>Confirmar Contraseña:</label>
                    <!-- Envolvemos el input en un div relativo para colocar el ojo encima -->
                    <div class="input-password-wrapper">
                        <input type="password" name="confirma_password" id="confirma-password" class="input-form" required placeholder="Repite la contraseña anterior">
                        <!-- Botón ojo para el campo de confirmación -->
                        <button type="button" class="btn-ver-password" onclick="togglePassword('confirma-password', this)" aria-label="Mostrar u ocultar contraseña">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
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
        <p>&copy; <?php echo date('Y'); ?> AdagioApp: Plataforma de Gestión de Bandas de Música</p>
        <p>Proyecto de Fin de Grado desarrollado por <span class="firma-creadora">Lorena Herranz Pascual</span></p>
    </footer>

    <script>
        // FUNCIÓN TOGGLE: Alterna el input entre tipo "password" (oculto) y "text" (visible).
        // Recibe el ID del input y el botón que fue pulsado para cambiar el icono.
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