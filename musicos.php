<?php
// 1. Incluimos el archivo de configuración para conectar a la BBDD
include 'includes/db.php';

// 2. Preparamos la consulta SQL: Pedimos TODOS (*) los datos de la tabla 'musicos'
$sql = "SELECT * FROM musicos";

// 3. Ejecutamos la consulta y guardamos el resultado en la variable $consulta
$consulta = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Banda de Música</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

    <h1>Listado de Músicos</h1>

    <a href="crear_musico.php" class="btn">Añadir Nuevo Músico 🎶</a>
    <a href="index.php" class="btn" style="background-color: #27ae60;;">🏠 Volver al Panel</a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Instrumento</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Fecha alta</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // 4. Bucle WHILE:
            // La función mysqli_fetch_assoc coge la siguiente fila de resultados y la convierte en un array ($fila)
            // El bucle se repite mientras queden músicos por mostrar
            while ($fila = mysqli_fetch_assoc($consulta)) {
            ?>
                <tr>
                    <td><?php echo $fila['nombre']; ?></td>
                    <td><?php echo $fila['apellidos']; ?></td>
                    <td><?php echo $fila['instrumento']; ?></td>
                    <td><?php echo $fila['telefono']; ?></td>
                    <td><?php echo $fila['email']; ?></td>
                    <td><?php echo $fila['fecha_alta']; ?></td>
                    <td>
                        <a href="editar_musico.php?id=<?php echo $fila['id_musico']; ?>">✏️ Editar</a>
                        |
                        <a href="borrar_musico.php?id=<?php echo $fila['id_musico']; ?>"
                            onclick="return confirm('¿Estás segura?');" style="color:red;">🗑️ Borrar</a>
                    </td>
                </tr>
            <?php
            } // Fin del bucle while
            ?>
        </tbody>
    </table>

</body>
</html>