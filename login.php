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
</head>

<body class="body-login"> <div class="login-card">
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
                <input type="password" name="password" class="input-form" required placeholder="Tu clave" autocomplete="new-password">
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

</body>
</html>