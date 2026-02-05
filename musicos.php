<?php
// 1. CONEXIÓN Y SEGURIDAD
include 'includes/db.php';

// (Lo de siempre: si no hay sesión, fuera)
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// 2.CONSTRUCCIÓN DE LA CONSULTA SQL

// Empiezo con la consulta básica: "Traéme a todo el mundo"
$sql = "SELECT * FROM musicos";


// PASO A: EL BUSCADOR
// Inicializo la variable vacía por si acaso no buscan nada
$busqueda = "";

// Compruebo: ¿Ha escrito alguien algo en la cajita de búsqueda?
if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
    
    // Limpio el texto por seguridad
    $busqueda = mysqli_real_escape_string($db, $_GET['busqueda']);
    
    // Añado la cláusula WHERE a la consulta básica.
    // El operador 'LIKE' con los porcentajes (%) significa "que contenga este texto".
    // Uso 'OR' para buscar en TODAS las columnas a la vez.
    $sql .= " WHERE nombre LIKE '%$busqueda%' 
              OR apellidos LIKE '%$busqueda%' 
              OR instrumento LIKE '%$busqueda%'
              OR familia LIKE '%$busqueda%'
              OR telefono LIKE '%$busqueda%'
              OR email LIKE '%$busqueda%'";
}


// PASO B: LA ORDENACIÓN (Clic en los encabezados)
// Miro si en la URL me piden ordenar por alguna columna (?col=instrumento)
$columna_orden = isset($_GET['col']) ? $_GET['col'] : null;

// SEGURIDAD EXTRA: Lista blanca.
// Solo permito ordenar por estas columnas exactas. Si alguien intenta poner trucos raros en la URL, lo ignoro.
$columnas_permitidas = ['nombre', 'apellidos', 'instrumento', 'familia', 'telefono', 'email', 'fecha_alta'];

// Si la columna que me piden es válida...
if ($columna_orden && in_array($columna_orden, $columnas_permitidas)) {
    // ...añado el ORDER BY a la consulta
    $sql .= " ORDER BY " . $columna_orden . " ASC";
} else {
    // Si no me piden nada (o es inválido), ordeno por Apellidos por defecto para que la lista se vea ordenada.
    $sql .= " ORDER BY apellidos ASC";
}


// PASO C: EJECUTAR LA CONSULTA FINAL
// Ahora que ya tengo la frase SQL completa (SELECT + WHERE + ORDER BY), la lanzo.
$consulta = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Músicos</title>
    <link rel="stylesheet" href="css/estilos.css?v=<?php echo time(); ?>">
</head>
<body>

    <h1>Listado de Músicos</h1>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <a href="crear_musico.php" class="btn">Añadir Nuevo Músico 🎶</a>
            <a href="index.php" class="btn" >🏠 Volver al Manú Principal</a>
        </div>
    </div>
    
    <form action="musicos.php" method="GET" class="buscador-form">
        
        <input type="text" name="busqueda" placeholder="Buscar por nombre, familia, instrumento..." value="<?php echo $busqueda; ?>">
        
        <input type="submit" value="Buscar 🔍" class="btn" style="margin-bottom:0;">
        
        <?php if($busqueda != "") { ?>
            <a href="musicos.php" class="btn" style="background-color: gray; margin-bottom:0;">Ver todos</a>
        <?php } ?>
    </form>

    <?php if(isset($_SESSION['mensaje'])) { ?>
        <div id="mensaje-flash" class="alerta alerta-<?php echo $_SESSION['tipo_mensaje']; ?>">
            <?php echo $_SESSION['mensaje']; ?>
        </div>
        <?php unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']); ?>
    <?php } ?>

    <table>
        <thead>
            <tr>
                <th>Apellidos 
                    <?php if ($columna_orden == 'apellidos') { ?>
                        <a href="musicos.php?busqueda=<?php echo $busqueda; ?>" class="ordenar-link orden-activo" title="Quitar orden">✕</a>
                    <?php } else { ?>
                        <a href="musicos.php?col=apellidos&busqueda=<?php echo $busqueda; ?>" class="ordenar-link" title="Ordenar A-Z">▼</a>
                    <?php } ?>
                </th>

                <th>Nombre 
                    <?php if ($columna_orden == 'nombre') { ?>
                        <a href="musicos.php?busqueda=<?php echo $busqueda; ?>" class="ordenar-link orden-activo" title="Quitar orden">✕</a>
                    <?php } else { ?>
                        <a href="musicos.php?col=nombre&busqueda=<?php echo $busqueda; ?>" class="ordenar-link" title="Ordenar A-Z">▼</a>
                    <?php } ?>
                </th>

                <th>Instrumento 
                    <?php if ($columna_orden == 'instrumento') { ?>
                        <a href="musicos.php?busqueda=<?php echo $busqueda; ?>" class="ordenar-link orden-activo" title="Quitar orden">✕</a>
                    <?php } else { ?>
                        <a href="musicos.php?col=instrumento&busqueda=<?php echo $busqueda; ?>" class="ordenar-link" title="Ordenar A-Z">▼</a>
                    <?php } ?>
                </th>
                
                <th>Familia 
                    <?php if ($columna_orden == 'familia') { ?>
                        <a href="musicos.php?busqueda=<?php echo $busqueda; ?>" class="ordenar-link orden-activo" title="Quitar orden">✕</a>
                    <?php } else { ?>
                        <a href="musicos.php?col=familia&busqueda=<?php echo $busqueda; ?>" class="ordenar-link" title="Ordenar A-Z">▼</a>
                    <?php } ?>
                </th>
                
                <th>Teléfono 
                    <?php if ($columna_orden == 'telefono') { ?>
                        <a href="musicos.php?busqueda=<?php echo $busqueda; ?>" class="ordenar-link orden-activo" title="Quitar orden">✕</a>
                    <?php } else { ?>
                        <a href="musicos.php?col=telefono&busqueda=<?php echo $busqueda; ?>" class="ordenar-link" title="Ordenar A-Z">▼</a>
                    <?php } ?>
                </th>

                <th>Email 
                    <?php if ($columna_orden == 'email') { ?>
                        <a href="musicos.php?busqueda=<?php echo $busqueda; ?>" class="ordenar-link orden-activo" title="Quitar orden">✕</a>
                    <?php } else { ?>
                        <a href="musicos.php?col=email&busqueda=<?php echo $busqueda; ?>" class="ordenar-link" title="Ordenar A-Z">▼</a>
                    <?php } ?>
                </th>

                <th>Fecha alta 
                    <?php if ($columna_orden == 'fecha_alta') { ?>
                        <a href="musicos.php?busqueda=<?php echo $busqueda; ?>" class="ordenar-link orden-activo" title="Quitar orden">✕</a>
                    <?php } else { ?>
                        <a href="musicos.php?col=fecha_alta&busqueda=<?php echo $busqueda; ?>" class="ordenar-link" title="Ordenar A-Z">▼</a>
                    <?php } ?>
                </th>

                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Si la búsqueda no trajo nada
            if(mysqli_num_rows($consulta) == 0) {
                echo "<tr><td colspan='8' style='text-align:center; padding: 20px;'>No se encontraron resultados.</td></tr>";
            }

            // Bucle normal para pintar filas
            while ($fila = mysqli_fetch_assoc($consulta)) {
            ?>
                <tr>
                    <td><?php echo $fila['apellidos']; ?></td>
                    <td><?php echo $fila['nombre']; ?></td>
                    <td><?php echo $fila['instrumento']; ?></td>
                    <td><?php echo $fila['familia']; ?></td>
                    <td><?php echo $fila['telefono']; ?></td>
                    <td><?php echo $fila['email']; ?></td>
                    <td><?php echo date("d-m-Y", strtotime($fila['fecha_alta'])); ?></td>
                    <td>
                        <a href="editar_musico.php?id=<?php echo $fila['id_musico']; ?>">✏️ Editar</a>
                        |
                        <a href="borrar_musico.php?id=<?php echo $fila['id_musico']; ?>"
                            onclick="return confirm('¿Seguro que quieres borrar a este músico?');" style="color:red;">🗑️ Borrar</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var mensaje = document.getElementById('mensaje-flash');
            if (mensaje) {
                setTimeout(function() {
                    mensaje.style.transition = "opacity 0.5s ease";
                    mensaje.style.opacity = "0";
                    setTimeout(function() { mensaje.style.remove(); }, 500);
                }, 3000);
            }
        });
    </script>

</body>
</html>