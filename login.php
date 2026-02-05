<?php
// Conexión y comprobación de sesión 
include 'includes/db.php';



if (isset($_SESSION['usuario_logueado'])) {
    header("Location: index.php");
    exit();
}

$error = ""; // Variable vacía para guardar el mensaje si se equivoca al escribir

//PROCESAR EL FORMULARIO
// Entramos aquí solo si ha pulsado el botón "Entrar"
if (isset($_POST['login'])) {
    
    // Limpio el nombre de usuario por seguridad (evitar caracteres raros en la SQL)
    $usuario = mysqli_real_escape_string($db, $_POST['usuario']);
    $password = $_POST['password']; // La contraseña la cojo tal cual la escribe

    // PASO A: Buscar al usuario en la base de datos por su nombre
    $sql = "SELECT * FROM usuarios WHERE nombre_usuario = '$usuario'";
    $resultado = mysqli_query($db, $sql);

    // PASO B: Comprobar si he encontrado EXACTAMENTE a una persona
    if ($resultado && mysqli_num_rows($resultado) == 1) {
        
        // Saco los datos de ese usuario de la base de datos
        $datos_usuario = mysqli_fetch_assoc($resultado);
        
        // PASO C: Verificar la contraseña (LO MÁS IMPORTANTE)
        // password_verify es una función de PHP que compara la contraseña que ha escrito
        // con la contraseña encriptada (hash) que tenemos guardada.
        if (password_verify($password, $datos_usuario['password'])) {
            
            // ¡Login correcto! Guardo sus datos en la sesión
            $_SESSION['usuario_logueado'] = true; // Esta es la "llave" de acceso
            $_SESSION['id_usuario'] = $datos_usuario['id_usuario'];
            $_SESSION['nombre_usuario'] = $datos_usuario['nombre_usuario'];
            $_SESSION['rol'] = $datos_usuario['rol']; // Guardo si es admin o usuario normal
            
            // Preparo el mensaje de bienvenida
            $_SESSION['mensaje'] = "¡Bienvenida de nuevo, " . $datos_usuario['nombre_usuario'] . "! 👋";
            $_SESSION['tipo_mensaje'] = "exito";

            // Lo mando al panel principal
            header("Location: index.php");
            exit();
            
        } else {
            // El usuario existe, pero la contraseña está mal
            $error = "Contraseña incorrecta.";
        }
    } else {
        // No ha encontrado a nadie con ese nombre de usuario
        $error = "El usuario no existe.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - Banda de Música</title>
    <link rel="stylesheet" href="css/estilos.css?v=<?php echo time(); ?>">
</head>
<body class="cuerpo-login">
    
    <div class="login-container">
        <span class="login-icon">🔐</span>
        <h2 style="margin-top:0;">Acceso Privado</h2>
        <p style="color:#666; margin-bottom:20px;">Gestión de Banda de Música</p>

        <?php if(!empty($error)) { ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php } ?>

        <form action="login.php" method="POST" autocomplete="off" style="box-shadow:none; padding:0; max-width:100%;">
            
            <label style="text-align:left;">Usuario:</label>
            <input type="text" name="usuario" required autocomplete="off">

            <label style="text-align:left;">Contraseña:</label>
            <input type="password" name="password" required autocomplete="new-password">

            <input type="submit" name="login" value="Entrar">
        </form>
    </div>

</body>
</html>