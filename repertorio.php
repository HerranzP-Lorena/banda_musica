<?php
// --- INICIO DEL BLOQUE PHP: Lógica de servidor y control de datos ---

// 1. Cargamos la conexión a la base de datos (db.php ya activa la sesión).
include 'includes/db.php';

// 2. SEGURIDAD: Si no hay un usuario identificado, lo mandamos al login.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// 3. RECUPERACIÓN DE ROL Y PERMISOS:
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';
// Definimos quién puede añadir, editar o borrar (Admin, Directiva y Profesores).
$puede_gestionar = ($rol == 'Administrador' || $rol == 'admin' || $rol == 'Directiva' || $rol == 'Profesor');

// 4. LÓGICA DE BÚSQUEDA:
// Capturamos el texto del buscador y lo saneamos con escape_string para evitar Inyección SQL.
$busqueda = isset($_GET['busqueda']) ? mysqli_real_escape_string($db, $_GET['busqueda']) : "";

// Si hay búsqueda, generamos el filtro SQL usando el operador LIKE para coincidencias parciales.
$whereSQL = !empty($busqueda) ? " WHERE titulo LIKE '%$busqueda%' OR compositor LIKE '%$busqueda%' OR tipo LIKE '%$busqueda%'" : "";

// 5. LÓGICA DE ORDENACIÓN:
// Capturamos la columna por la que ordenar y la dirección (Ascendente/Descendente).
$columna_orden = isset($_GET['col']) ? mysqli_real_escape_string($db, $_GET['col']) : 'titulo';
$orden_dir = (isset($_GET['orden']) && $_GET['orden'] == 'DESC') ? 'DESC' : 'ASC';

// 6. CONSULTA FINAL: Ejecutamos la búsqueda y ordenación en la tabla 'repertorio'.
$sql = "SELECT * FROM repertorio $whereSQL ORDER BY $columna_orden $orden_dir";
$resultado = mysqli_query($db, $sql);

// Preparamos el parámetro de búsqueda para los enlaces de ordenación (para no perder el filtro).
$query_busqueda = !empty($busqueda) ? "&busqueda=" . urlencode($busqueda) : "";

// --- FIN DEL BLOQUE PHP ---
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Repertorio - Banda de Música</title>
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

    <div class="mini-banner-interior" style="background-image: url('https://images.unsplash.com/photo-1507838153414-b4b713384a76?auto=format&fit=crop&w=1920&q=80');">
        <h1>Archivo y Repertorio</h1>
    </div>

    <div class="contenedor-interior">

        <div class="fila-acciones-premium">
            <form method="GET" action="repertorio.php" class="formulario-busqueda">
                <input type="text" name="busqueda" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar título, autor o género..." class="input-form">
                <button type="submit" class="btn btn-buscar">
                    <svg viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: white;"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z" /></svg>
                    Buscar
                </button>
                <?php if (!empty($busqueda)): ?>
                    <a href="repertorio.php" class="btn-gris">Limpiar</a>
                <?php endif; ?>
            </form>

            <?php if ($puede_gestionar): ?>
                <a href="crear_obra.php" class="btn">
                    <svg viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: white;"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z" /></svg>
                    Añadir nueva obra
                </a>
            <?php endif; ?>
        </div>

        <div class="tabla-container">
            <table>
                <thead>
                    <tr>
                        <th><a href="?col=titulo&orden=<?php echo ($orden_dir == 'ASC' && $columna_orden == 'titulo') ? 'DESC' : 'ASC'; ?><?php echo $query_busqueda; ?>">Título <?php echo ($columna_orden == 'titulo') ? ($orden_dir == 'ASC' ? '▼' : '▲') : ''; ?></a></th>
                        <th><a href="?col=compositor&orden=<?php echo ($orden_dir == 'ASC' && $columna_orden == 'compositor') ? 'DESC' : 'ASC'; ?><?php echo $query_busqueda; ?>">Compositor <?php echo ($columna_orden == 'compositor') ? ($orden_dir == 'ASC' ? '▼' : '▲') : ''; ?></a></th>
                        <th><a href="?col=tipo&orden=<?php echo ($orden_dir == 'ASC' && $columna_orden == 'tipo') ? 'DESC' : 'ASC'; ?><?php echo $query_busqueda; ?>">Género <?php echo ($columna_orden == 'tipo') ? ($orden_dir == 'ASC' ? '▼' : '▲') : ''; ?></a></th>
                        <th>Partitura</th>
                        <th>Audio</th>
                        <?php if ($puede_gestionar) echo "<th>Gestión</th>"; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($resultado) > 0): ?>
                        <?php while ($obra = mysqli_fetch_assoc($resultado)): ?>
                            <tr>
                                <td class="celda-principal"><?php echo htmlspecialchars($obra['titulo']); ?></td>
                                <td><?php echo htmlspecialchars($obra['compositor']); ?></td>
                                <td><?php echo htmlspecialchars($obra['tipo']); ?></td>
                                <td>
                                    <?php if (!empty($obra['enlace_partitura'])): ?>
                                        <a href="<?php echo htmlspecialchars($obra['enlace_partitura']); ?>" target="_blank" class="btn-accion-tabla">
                                            <svg viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: currentColor;"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z" /></svg>
                                            PDF
                                        </a>
                                    <?php else: ?>
                                        <span class="celda-secundaria" style="font-style:italic;">Sin archivo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($obra['enlace_audio'])): ?>
                                        <a href="<?php echo htmlspecialchars($obra['enlace_audio']); ?>" target="_blank" class="btn-accion-tabla">
                                            <svg viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: currentColor;"><path d="M8 5v14l11-7z" /></svg>
                                            Escuchar
                                        </a>
                                    <?php else: ?>
                                        <span class="celda-secundaria" style="font-style:italic;">Sin audio</span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($puede_gestionar): ?>
                                    <td class="celda-acciones">
                                        <a href="editar_obra.php?id=<?php echo $obra['id_obra']; ?>" class="btn-icono color-gris-icon" title="Editar">
                                            <svg class="icono-svg" viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" /></svg>
                                        </a>
                                        <a href="borrar_obra.php?id=<?php echo $obra['id_obra']; ?>" class="btn-icono color-burdeos" title="Borrar" onclick="return confirm('¿Eliminar esta obra?')">
                                            <svg class="icono-svg" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" /></svg>
                                        </a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="<?php echo $puede_gestionar ? '6' : '5'; ?>" style="text-align:center; padding: 20px;">No hay obras que coincidan con la búsqueda.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="contenedor-volver">
            <a href="index.php" class="btn-volver">
                <svg class="icono-svg" style="margin-right:8px;" viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z" /></svg>
                Volver al inicio
            </a>
        </div>
    </div>

    <footer class="footer-intranet">
        <p>&copy; <?php echo date('Y'); ?> Banda de Música. Plataforma de Gestión Interna.</p>
        <p>Proyecto de Fin de Grado desarrollado por <span class="firma-creadora">Lorena Herranz Pascual</span></p>
    </footer>

</body>
</html>