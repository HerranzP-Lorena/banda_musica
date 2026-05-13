<?php
// --- INICIO DEL BLOQUE PHP: Lógica de autenticación ---

// 1. Cargamos la conexión a la base de datos (db.php ya activa session_start).
include 'includes/db.php';

// 2. CONTROL DE FLUJO: Si el usuario ya está dentro (sesión activa),
// no debe ver el login. Lo mandamos directo al panel de control (index.php).
if (isset($_SESSION['usuario_logueado'])) {
    header("Location: index.php");
    exit();
}

// Inicializamos la variable de error vacía.
$error = "";

// 3. PROCESAMIENTO DEL FORMULARIO: Solo se ejecuta al pulsar "Acceder" (POST).
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // SEGURIDAD TFG (Sanitización): Limpiamos el nombre de usuario.
    // mysqli_real_escape_string evita ataques de Inyección SQL.
    $usuario = mysqli_real_escape_string($db, $_POST['usuario']);

    // Capturamos la contraseña tal cual (la verificaremos mediante hash).
    $password = $_POST['password'];

    // 4. CONSULTA SQL: Buscamos al usuario en la base de datos por su nombre.
    $sql = "SELECT id_usuario, password, rol FROM usuarios WHERE nombre_usuario = '$usuario'";
    $resultado = mysqli_query($db, $sql);

    // 5. VERIFICACIÓN DE EXISTENCIA: ¿Existe ese usuario?
    if (mysqli_num_rows($resultado) == 1) {
        $fila = mysqli_fetch_assoc($resultado);

        // --- PUNTO CLAVE TFG: VERIFICACIÓN CRIPTOGRÁFICA ---
        // Usamos password_verify(). Esta función toma la clave escrita y la compara
        // con el hash BCRYPT guardado en la base de datos.
        if (password_verify($password, $fila['password'])) {

            // ÉXITO: Creamos la "Llave Virtual" (Sesión).
            // Guardamos datos clave para que el resto de la App sepa quién es el usuario.
            $_SESSION['usuario_logueado'] = $usuario;
            $_SESSION['id_usuario'] = $fila['id_usuario'];
            $_SESSION['rol'] = $fila['rol'];

            // Redirección al panel principal.
            header("Location: index.php");
            exit();

        } else {
            // Error: El usuario existe pero la contraseña no coincide con el hash.
            $error = "Contraseña incorrecta.";
        }
    } else {
        // Error: No hay ningún registro con ese nombre de usuario.
        $error = "El usuario no existe.";
    }
}
// --- FIN DEL BLOQUE PHP ---
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Banda de Música</title>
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

<body class="body-login">
    <div class="login-card">
        <h2 class="texto-elegante titulo-login">Acceso a la plataforma</h2>

        <?php if ($error != "") { ?>
            <div class="alerta-error-login">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form action="login.php" method="POST" autocomplete="off" class="formulario-login">

            <div class="grupo-form">
                <label>Nombre de Usuario</label>
                <input type="text" name="usuario" class="input-form" required placeholder="Tu usuario" autocomplete="new-password">
            </div>

            <div class="grupo-form">
                <label>Contraseña</label>
                <!-- Envolvemos el input en un div relativo para colocar el ojo encima -->
                <div class="input-password-wrapper">
                    <input type="password" name="password" id="password-login" class="input-form" required placeholder="Tu clave" autocomplete="new-password">
                    <!-- Botón ojo: al hacer clic llama a la función togglePassword -->
                    <button type="button" class="btn-ver-password" onclick="togglePassword('password-login', this)" aria-label="Mostrar u ocultar contraseña">
                        <!-- Icono ojo abierto (visible por defecto) -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-acceso">
                Acceder
                <svg viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: currentColor;">
                    <path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z" />
                </svg>
            </button>
        </form>

        <p class="pie-login">
            Área privada exclusiva para los miembros de la banda.
        </p>
    </div>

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