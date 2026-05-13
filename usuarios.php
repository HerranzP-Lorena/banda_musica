<?php
// --- INICIO DEL BLOQUE PHP (Control de administración) ---

// 1. Cargamos la conexión a la base de datos y sesión.
include 'includes/db.php';

// 2. SEGURIDAD DE ACCESO: Verificamos si hay sesión.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// 3. CANDADO DE ROL: Esta página es crítica. Solo permitimos Administradores.
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';
if ($rol != 'Administrador' && $rol != 'admin') {
    // Si un profesor o músico intenta entrar aquí, se le expulsa al inicio.
    header("Location: index.php");
    exit();
}

// 4. LÓGICA DE BÚSQUEDA (MÉTODO GET):
// Capturamos el término de búsqueda 'q' y lo saneamos para evitar Inyección SQL.
$busqueda = isset($_GET['q']) ? mysqli_real_escape_string($db, $_GET['q']) : '';

// 5. LÓGICA DE ORDENACIÓN DINÁMICA:
// Controlamos por qué columna ordenar y en qué dirección (ASC/DESC).
$orden = isset($_GET['orden']) ? $_GET['orden'] : 'nombre_usuario';
$direccion = (isset($_GET['dir']) && $_GET['dir'] == 'desc') ? 'DESC' : 'ASC';
// Creamos un interruptor para que al hacer clic cambie el sentido del orden.
$nueva_dir = ($direccion == 'ASC') ? 'desc' : 'asc';

// 6. CONSTRUCCIÓN DE LA CONSULTA SQL:
$sql = "SELECT * FROM usuarios";
if ($busqueda != '') {
    // Buscamos coincidencias tanto en el nombre como en el rango.
    $sql .= " WHERE nombre_usuario LIKE '%$busqueda%' OR rol LIKE '%$busqueda%'";
}
$sql .= " ORDER BY $orden $direccion";

// Ejecutamos la consulta final.
$resultado = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios - Banda de Música</title>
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
            <a href="perfil.php" class="texto-elegante enlace-nav">Ajustes</a>
            <span class="separador-nav">|</span>
            <a href="logout.php" class="texto-elegante enlace-nav color-burdeos" style="font-weight:600;">Cerrar Sesión</a>
        </div>
    </div>

    <div class="mini-banner-interior" style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1920&q=80');">
        <h1>Gestión de Accesos</h1>
    </div>

    <div class="contenedor-interior">
        
        <div class="fila-acciones-premium">
            <form action="usuarios.php" method="GET" class="formulario-busqueda">
                <input type="text" name="q" placeholder="Buscar por nombre o rol..." value="<?php echo htmlspecialchars($busqueda); ?>" class="input-form">
                <button type="submit" class="btn btn-buscar">
                    <svg viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: white;"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                    Buscar
                </button>
                <?php if($busqueda != '') { ?>
                    <a href="usuarios.php" class="btn-gris">Limpiar</a>
                <?php } ?>
            </form>

            <a href="crear_usuario.php" class="btn">
                <svg viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: white;"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                Añadir miembro
            </a>
        </div>

        <div class="tabla-container">
            <table>
                <thead>
                    <tr>
                        <th><a href="usuarios.php?orden=nombre_usuario&dir=<?php echo $nueva_dir; ?>&q=<?php echo $busqueda; ?>">Nombre de Usuario <?php if($orden=='nombre_usuario') echo ($direccion=='ASC')?'▼':'▲'; ?></a></th>
                        <th><a href="usuarios.php?orden=rol&dir=<?php echo $nueva_dir; ?>&q=<?php echo $busqueda; ?>">Rango / Rol <?php if($orden=='rol') echo ($direccion=='ASC')?'▼':'▲'; ?></a></th>
                        <th style="text-align: center;">Gestión</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($resultado) > 0) {
                        while($fila = mysqli_fetch_assoc($resultado)) { 
                            $r = $fila['rol'];
                            // Asignamos la clase CSS según el nombre del rol para el color de la etiqueta.
                            $clase_rol = 'pill-musico';
                            if ($r == 'Administrador' || $r == 'admin') $clase_rol = 'pill-admin';
                            elseif ($r == 'Directiva') $clase_rol = 'pill-directiva';
                            elseif ($r == 'Profesor') $clase_rol = 'pill-profesor';
                    ?>
                    <tr>
                        <td class="celda-principal"><?php echo htmlspecialchars($fila['nombre_usuario']); ?></td>
                        <td>
                            <span class="rol-pill <?php echo $clase_rol; ?>">
                                <?php echo htmlspecialchars($r); ?>
                            </span>
                        </td>
                        <td class="celda-acciones" style="text-align: center;">
                            <?php if ($fila['id_usuario'] != $_SESSION['id_usuario']) { ?>

                                <!-- BOTÓN EDITAR: Lleva a editar_usuario.php con el ID del usuario -->
                                <a href="editar_usuario.php?id=<?php echo $fila['id_usuario']; ?>" class="btn-icono" title="Editar">
                                    <svg class="icono-svg" viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                </a>

                                <!-- BOTÓN BORRAR: Ya existía, se mantiene igual -->
                                <a href="borrar_usuario.php?id=<?php echo $fila['id_usuario']; ?>" class="btn-icono color-burdeos" onclick="return confirm('¿Seguro que deseas eliminar este acceso?');" title="Eliminar">
                                    <svg class="icono-svg" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                </a>

                            <?php } else { ?>
                                <span class="tag-sesion-activa">
                                    <svg viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                                    Sesión activa
                                </span>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } } else { ?>
                        <tr><td colspan="3" style="text-align:center; padding: 30px;">No se han encontrado miembros registrados.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="contenedor-volver">
            <a href="index.php" class="btn-volver">
                <svg class="icono-svg" style="margin-right:8px;" viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
                Volver al inicio
            </a>
        </div>
    </div>

    <footer class="footer-intranet">
        <p>&copy; <?php echo date('Y'); ?> AdagioApp: Plataforma de Gestión de Bandas de Música</p>
        <p>Proyecto de Fin de Grado desarrollado por <span class="firma-creadora">Lorena Herranz Pascual</span></p>
    </footer>

</body>
</html>