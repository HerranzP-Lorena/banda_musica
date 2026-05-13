<?php
// --- INICIO DEL BLOQUE PHP: Lógica de datos y seguridad ---

// 1. Cargamos la conexión a la base de datos (db.php ya activa la sesión).
include 'includes/db.php';

// 2. SEGURIDAD: Si no hay sesión iniciada, el usuario no puede estar aquí.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// 3. ROLES Y PERMISOS:
// Obtenemos el rango del usuario (Admin, Directiva o Músico).
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';
// Definimos si el usuario tiene permiso para añadir, editar o borrar.
$puede_gestionar = ($rol == 'Administrador' || $rol == 'admin' || $rol == 'Directiva');

// 4. LÓGICA DE BÚSQUEDA:
// Capturamos el texto del buscador y lo "limpiamos" con escape_string para evitar Inyección SQL.
$busqueda = isset($_GET['busqueda']) ? mysqli_real_escape_string($db, $_GET['busqueda']) : "";

// Si hay una búsqueda, preparamos el "filtro" (WHERE) para la consulta SQL.
$whereSQL = !empty($busqueda) ? " WHERE nombre LIKE '%$busqueda%' OR apellidos LIKE '%$busqueda%' OR instrumento LIKE '%$busqueda%' OR familia LIKE '%$busqueda%' OR email LIKE '%$busqueda%'" : "";

// 5. LÓGICA DE ORDENACIÓN:
// Decidimos por qué columna ordenar y en qué dirección (Ascendente o Descendente).
$columna_orden = isset($_GET['col']) ? mysqli_real_escape_string($db, $_GET['col']) : 'apellidos';
$orden_dir = (isset($_GET['orden']) && $_GET['orden'] == 'DESC') ? 'DESC' : 'ASC';

// 6. CONSULTA SQL FINAL:
// Unimos la búsqueda, el orden y la dirección en una sola orden para la base de datos.
$sql = "SELECT * FROM musicos $whereSQL ORDER BY $columna_orden $orden_dir";
$resultado = mysqli_query($db, $sql);

// Preparamos una variable para que, al ordenar, no se nos borre lo que habíamos buscado.
$query_busqueda = !empty($busqueda) ? "&busqueda=" . urlencode($busqueda) : "";

// --- FIN DEL BLOQUE PHP ---
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plantilla - Banda de Música</title>
    <link rel="stylesheet" href="css/estilos.css?v=<?php echo time(); ?>">
    <style>
        /* AJUSTE DE TABLA: Reducimos fuente y padding para que todas las columnas
           quepan en pantalla sin necesidad de scroll horizontal */
        .tabla-container table {
            font-size: 0.82rem;
            table-layout: fixed;
            width: 100%;
        }

        /* Reducimos el espacio interno de cada celda */
        .tabla-container th,
        .tabla-container td {
            padding: 8px 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis; /* Si el texto es muy largo, añade "..." al final */
        }

        /* Anchos proporcionales para cada columna */
        .tabla-container th:nth-child(1), /* Nombre */
        .tabla-container td:nth-child(1) { width: 10%; }

        .tabla-container th:nth-child(2), /* Apellidos */
        .tabla-container td:nth-child(2) { width: 14%; }

        .tabla-container th:nth-child(3), /* Instrumento */
        .tabla-container td:nth-child(3) { width: 12%; }

        .tabla-container th:nth-child(4), /* Familia */
        .tabla-container td:nth-child(4) { width: 11%; }

        .tabla-container th:nth-child(5), /* Teléfono */
        .tabla-container td:nth-child(5) { width: 10%; }

        .tabla-container th:nth-child(6), /* Email */
        .tabla-container td:nth-child(6) { width: 20%; }

        .tabla-container th:nth-child(7), /* Fecha de Alta */
        .tabla-container td:nth-child(7) { width: 11%; }

        .tabla-container th:nth-child(8), /* Gestión */
        .tabla-container td:nth-child(8) { width: 9%; text-align: center; }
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
            <a href="perfil.php" class="texto-elegante enlace-nav">Ajustes</a>
            <span class="separador-nav">|</span>
            <a href="logout.php" class="texto-elegante enlace-nav color-burdeos enlace-logout">Cerrar Sesión</a>
        </div>
    </div>

    <div class="mini-banner-interior" style="background-image: url('https://images.unsplash.com/photo-1511192336575-5a79af67a629?auto=format&fit=crop&w=1920&q=80');">
        <h1>Plantilla de Músicos</h1>
    </div>

    <div class="contenedor-interior">

        <div class="fila-acciones-premium">
            <form method="GET" action="musicos.php" class="formulario-busqueda">
                <input type="text" name="busqueda" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar músico, instrumento o email..." class="input-form">
                <button type="submit" class="btn btn-buscar">
                    <svg viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: white; margin-right: 5px;">
                        <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z" />
                    </svg>
                    Buscar
                </button>
                <?php if (!empty($busqueda)): ?>
                    <a href="musicos.php" class="btn-gris">Limpiar</a>
                <?php endif; ?>
            </form>

            <?php if ($puede_gestionar): ?>
                <a href="crear_musico.php" class="btn">
                    <svg viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: white; margin-right: 5px;">
                        <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z" />
                    </svg>
                    Añadir Músico
                </a>
            <?php endif; ?>
        </div>

        <div class="tabla-container">
            <table>
                <thead>
                    <tr>
                        <th><a href="?col=nombre&orden=<?php echo ($orden_dir == 'ASC' && $columna_orden == 'nombre') ? 'DESC' : 'ASC'; ?><?php echo $query_busqueda; ?>">Nombre <?php echo ($columna_orden == 'nombre') ? ($orden_dir == 'ASC' ? '▼' : '▲') : ''; ?></a></th>
                        <th><a href="?col=apellidos&orden=<?php echo ($orden_dir == 'ASC' && $columna_orden == 'apellidos') ? 'DESC' : 'ASC'; ?><?php echo $query_busqueda; ?>">Apellidos <?php echo ($columna_orden == 'apellidos') ? ($orden_dir == 'ASC' ? '▼' : '▲') : ''; ?></a></th>
                        <th><a href="?col=instrumento&orden=<?php echo ($orden_dir == 'ASC' && $columna_orden == 'instrumento') ? 'DESC' : 'ASC'; ?><?php echo $query_busqueda; ?>">Instrumento <?php echo ($columna_orden == 'instrumento') ? ($orden_dir == 'ASC' ? '▼' : '▲') : ''; ?></a></th>
                        <th><a href="?col=familia&orden=<?php echo ($orden_dir == 'ASC' && $columna_orden == 'familia') ? 'DESC' : 'ASC'; ?><?php echo $query_busqueda; ?>">Familia <?php echo ($columna_orden == 'familia') ? ($orden_dir == 'ASC' ? '▼' : '▲') : ''; ?></a></th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th><a href="?col=fecha_alta&orden=<?php echo ($orden_dir == 'ASC' && $columna_orden == 'fecha_alta') ? 'DESC' : 'ASC'; ?><?php echo $query_busqueda; ?>">Fecha de Alta <?php echo ($columna_orden == 'fecha_alta') ? ($orden_dir == 'ASC' ? '▼' : '▲') : ''; ?></a></th>
                        <?php if ($puede_gestionar) echo "<th>Gestión</th>"; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($resultado) > 0): ?>
                        <?php while ($musico = mysqli_fetch_assoc($resultado)): ?>
                            <tr>
                                <td class="celda-principal"><?php echo htmlspecialchars($musico['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($musico['apellidos']); ?></td>
                                <td class="texto-instrumento"><?php echo htmlspecialchars($musico['instrumento']); ?></td>
                                <td><span class="celda-secundaria"><?php echo htmlspecialchars($musico['familia']); ?></span></td>
                                <td><?php echo htmlspecialchars($musico['telefono']); ?></td>
                                <td class="celda-secundaria">
                                    <?php if (!empty($musico['email'])): ?>
                                        <a href="mailto:<?php echo htmlspecialchars($musico['email']); ?>" class="enlace-email">
                                            <?php echo htmlspecialchars($musico['email']); ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="texto-informativo-vacio">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="celda-secundaria">
                                    <?php if (!empty($musico['fecha_alta'])): ?>
                                        <?php echo date('d/m/Y', strtotime($musico['fecha_alta'])); ?>
                                    <?php else: ?>
                                        <span class="texto-informativo-vacio">-</span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($puede_gestionar): ?>
                                    <td class="celda-acciones">
                                        <a href="editar_musico.php?id=<?php echo $musico['id_musico']; ?>" class="btn-icono color-gris-icon" title="Editar">
                                            <svg class="icono-svg" viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" /></svg>
                                        </a>
                                        <a href="borrar_musico.php?id=<?php echo $musico['id_musico']; ?>" class="btn-icono color-burdeos" title="Borrar" onclick="return confirm('¿Seguro que deseas eliminar a este músico?')">
                                            <svg class="icono-svg" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" /></svg>
                                        </a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?php echo $puede_gestionar ? '8' : '7'; ?>" class="sin-resultados">
                                No se han encontrado músicos con ese criterio de búsqueda.
                            </td>
                        </tr>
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
        <p>&copy; <?php echo date('Y'); ?>AdagioApp: Plataforma de Gestión de Bandas de Música</p>
        <p>Proyecto de Fin de Grado desarrollado por <span class="firma-creadora">Lorena Herranz Pascual</span></p>
    </footer>

</body>
</html>