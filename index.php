<?php
// 1. CONEXIÓN Y SESIÓN
// Incluyo el archivo 'db.php'. Esto conecta a la base de datos e
// inicia la sesión (session_start) para que podamos leer quién está conectado.
include 'includes/db.php';

// 2. Seguridad

// Existe la variable 'usuario_logueado'?
// Si NO existe, significa que alguien está intentando entrar escribiendo la URL a mano sin pasar por el login.
if (!isset($_SESSION['usuario_logueado'])) {
    // Lo redirijo a la página de entrar.
    header("Location: login.php");
    exit(); // Detengo el código aquí.
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control - Banda de Música</title>
    
    <link rel="stylesheet" href="css/estilos.css?v=<?php echo time(); ?>">
    
    <style>
        .barra-usuario {
            display: flex;
            justify-content: space-between; /* Pone el nombre a la izquierda y el botón a la derecha */
            align-items: center;
            padding: 15px 20px;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
            margin-bottom: 30px;
            border-radius: 8px;
        }
        .btn-salir {
            background-color: #e74c3c; 
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9em;
            font-weight: bold;
        }
        .btn-salir:hover { background-color: #c0392b; } 
        .usuario-info { font-size: 1.1em; color: #555; }
    </style>
</head>
<body>

    <div class="barra-usuario">
        <span class="usuario-info">👤 Hola, <b><?php echo ucfirst($_SESSION['nombre_usuario']); ?></b></span>
        
        <a href="logout.php" class="btn-salir">Cerrar Sesión 🔒</a>
    </div>

    <div class="contenedor-inicio">
        <h1>🎹 Panel de Dirección</h1>
        <p class="saludo">Gestión integral de la banda.</p>

        <?php if(isset($_SESSION['mensaje'])) { ?>
            <div id="mensaje-flash" class="alerta alerta-<?php echo $_SESSION['tipo_mensaje']; ?>">
                <?php echo $_SESSION['mensaje']; ?>
            </div>
            <?php unset($_SESSION['mensaje']); unset($_SESSION['tipo_mensaje']); ?>
        <?php } ?>


        <div class="grid-botones">
            
            <a href="musicos.php" class="caja-opcion activo">
                <div class="icono">🎺</div>
                <h3>Músicos</h3>
                <p>Gestionar plantilla</p>
            </a>

            <a href="actuaciones.php" class="caja-opcion activo">
                <div class="icono">📅</div>
                <h3>Actuaciones</h3>
                <p>Conciertos y Eventos</p>
            </a>

            <div class="caja-opcion bloqueado">
                <div class="icono">🎼</div>
                <h3>Repertorio</h3>
                <p>Próximamente</p>
            </div>

            <div class="caja-opcion bloqueado">
                <div class="icono">👥</div>
                <h3>Usuarios</h3>
                <p>Próximamente</p>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var mensaje = document.getElementById('mensaje-flash');
            if (mensaje) {
                // Espero 3 segundos (3000ms) y hago que desaparezca
                setTimeout(function() {
                    mensaje.style.transition = "opacity 0.5s ease";
                    mensaje.style.opacity = "0";
                    // Espero medio segundo más (la duración de la transición) y lo quito del HTML
                    setTimeout(function() { mensaje.style.display = "none"; }, 500);
                }, 3000);
            }
        });
    </script>

</body>
</html>