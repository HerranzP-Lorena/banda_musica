<?php
// --- INICIO DEL BLOQUE PHP: Lógica de control de acceso ---

// 1. Cargamos la conexión y la sesión. Es el "portero" de la App.
include 'includes/db.php';

// 2. SEGURIDAD: Si no hay un usuario identificado en la sesión, 
// no le dejamos ver el panel y lo mandamos a la puerta (login.php).
if (!isset($_SESSION['usuario_logueado'])) { 
    header("Location: login.php"); 
    exit(); 
}

// 3. RECUPERACIÓN DE PERFIL: Sacamos el rol (Admin, Directiva, Músico...) 
// para personalizar qué botones del menú puede ver esta persona.
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// --- FIN DEL BLOQUE PHP ---
?>

<!DOCTYPE html>
<html lang="es"> <head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>AdagioApp</title>
    <link rel="stylesheet" href="css/estilos.css?v=<?php echo time(); ?>">
</head>
<body>

    <div class="portada-header">
        <div class="user-info texto-elegante">
            Hola, <span class="nombre-usuario"><?php echo htmlspecialchars(ucfirst($_SESSION['usuario_logueado'])); ?></span> 
            <span class="rol-tag"><?php echo $rol; ?></span>
        </div>
        <div class="navegacion-header">
            <a href="perfil.php" class="texto-elegante enlace-nav">Ajustes</a>
            <span class="separador-nav">|</span>
            <a href="logout.php" class="texto-elegante enlace-nav color-burdeos enlace-logout">Cerrar Sesión</a>
        </div>
    </div>

    <div class="bienvenida-hero">
        <h1 class="texto-elegante hero-titulo">Bienvenidos a AdagioApp</h1>
        <p class="hero-subtitulo">Gestión y organización de nuestra Banda de Música</p>
    </div>

    <div class="grid-fotos-menu">
        
        <a href="repertorio.php" class="tarjeta-foto">
            <div class="foto-fondo" style="background-image: url('https://images.unsplash.com/photo-1507838153414-b4b713384a76?auto=format&fit=crop&w=1200&q=80');"></div>
            <div class="filtro-oscuro"></div> <div class="contenido-foto">
                <svg class="icono-menu" viewBox="0 0 24 24"><path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/></svg>
                <h3 class="texto-elegante">Archivo Musical</h3>
                <p>Partituras y audios de referencia</p>
            </div>
        </a>

        <a href="actuaciones.php" class="tarjeta-foto">
            <div class="foto-fondo" style="background-image: url('https://images.unsplash.com/photo-1465847899084-d164df4dedc6?auto=format&fit=crop&w=1200&q=80');"></div>
            <div class="filtro-oscuro"></div>
            <div class="contenido-foto">
                <svg class="icono-menu" viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>
                <h3 class="texto-elegante">Agenda y Eventos</h3>
                <p>Calendario y próximos compromisos</p>
            </div>
        </a>

        <a href="musicos.php" class="tarjeta-foto">
            <div class="foto-fondo" style="background-image: url('https://images.unsplash.com/photo-1730097055638-a35647a829f5?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');"></div>
            <div class="filtro-oscuro"></div>
            <div class="contenido-foto">
                <svg class="icono-menu" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                <h3 class="texto-elegante">La Plantilla de músicos</h3>
                <p>Listado de músicos activos</p>
            </div>
        </a>

        <?php if ($rol == 'Administrador' || $rol == 'admin') { ?>
        <a href="usuarios.php" class="tarjeta-foto">
            <div class="foto-fondo" style="background-image: url('https://images.unsplash.com/photo-1650894752171-646c917f277b?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');"></div>
            <div class="filtro-oscuro"></div>
            <div class="contenido-foto">
                <svg class="icono-menu" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
                <h3 class="texto-elegante">Todos los miembros</h3>
                <p>Músicos, Profesorado y Junta Directiva</p>
            </div>
        </a>
        <?php } ?>

    </div>

    <footer class="footer-intranet">
        <p>&copy; <?php echo date('Y'); ?> AdagioApp: Plataforma de Gestión de Bandas de Música</p>
        <p>Proyecto de Fin de Grado desarrollado por <span class="firma-creadora">Lorena Herranz Pascual</span></p>
    </footer>

</body>
</html>