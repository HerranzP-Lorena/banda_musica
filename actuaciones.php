<?php
// 1. CONFIGURACIÓN INICIAL Y CONSULTAS A LA BASE DE DATOS

// Cargo el archivo 'db.php'.
// Esto hace dos cosas: conecta con la base de datos y arranca la sesión ($_SESSION)
// para que podamos usar variables temporales (como los mensajes de aviso).
include 'includes/db.php';

// CONSULTA 1: PRÓXIMAS ACTUACIONES 
// Preparo la orden SQL: Quiero todas las columnas (*) de la tabla 'actuaciones'.
// FILTRO: Solo las que la fecha sea igual o mayor (>=) a hoy (CURDATE).
// ORDEN ascendente
$sql_futuras = "SELECT * FROM actuaciones WHERE fecha >= CURDATE() ORDER BY fecha ASC, hora ASC";

// Ejecuto la orden en la base de datos ($db) y guardo el resultado en $consulta_futuras
$consulta_futuras = mysqli_query($db, $sql_futuras);

// CONSULTA 2: ACTUACIONES PASADAS 
// orden SQL:las actuaciones cuya fecha sea menor (<) a hoy.
// ORDEN descendente para que priemro aparezca la actuación más reciente 

$sql_pasadas = "SELECT * FROM actuaciones WHERE fecha < CURDATE() ORDER BY fecha DESC, hora DESC";

// Ejecuto la orden y guardo el resultado en $consulta_pasadas
$consulta_pasadas = mysqli_query($db, $sql_pasadas);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Actuaciones</title>
    
    <link rel="stylesheet" href="css/estilos.css?v=<?php echo time(); ?>">
</head>
<body>

    <h1>Gestión de Actuaciones</h1>

    <div style="margin-bottom: 20px; text-align: center;">
        <a href="crear_actuacion.php" class="btn">Añadir Nueva Actuación 📅</a>
        <a href="index.php" class="btn" >🏠 Volver al Menú principal</a>
    </div>
    
    <?php 
    // Existe alguna variable 'mensaje' guardada en la sesión?
    if(isset($_SESSION['mensaje'])) { ?>
        
        <div id="mensaje-flash" class="alerta alerta-<?php echo $_SESSION['tipo_mensaje']; ?>">
            <?php echo $_SESSION['mensaje']; ?>
        </div>
        
        <?php 
        // IMPORTANTE: Borro el mensaje de la memoria inmediatamente.
        // Si no hago esto, al recargar la página el mensaje seguiría apareciendo.
        unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']); 
        ?>
    <?php } ?>


    <h2>🚀 Próximas Actuaciones</h2>
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Tipo</th>
                <th>Lugar</th>
                <th>Detalles</th>
                <th>Gestión</th> </tr>
        </thead>
        <tbody>
            <?php
            // PASO 1: Comprobar si la consulta vino vacía
            // mysqli_num_rows cuenta cuántas filas devolvió la base de datos.
            if(mysqli_num_rows($consulta_futuras) == 0) {
                // Si es 0, pinto una fila avisando de que no hay nada
                echo "<tr><td colspan='6' style='text-align:center; padding: 20px;'>No hay eventos programados en el calendario próximo.</td></tr>";
            }

            // PASO 2: Bucle para recorrer los resultados
            // mysqli_fetch_assoc coge la siguiente fila de resultados y la convierte en un array llamado $fila.
            // El bucle se repite mientras queden filas.
            while ($fila = mysqli_fetch_assoc($consulta_futuras)) {
                
                // Formateo de fecha: strtotime convierte el texto de la BBDD a tiempo, y date lo pinta como Día-Mes-Año
                $f_envio = date("d-m-Y", strtotime($fila['fecha']));
                // Formateo de hora: Solo quiero Hora:Minutos (sin segundos)
                $h_envio = date("H:i", strtotime($fila['hora']));
            ?>
                <tr>
                    <td style="font-weight: bold; color: #27ae60;"><?php echo $f_envio; ?></td>
                    <td><?php echo $h_envio; ?></td>
                    <td><?php echo $fila['tipo']; ?></td>
                    <td><?php echo $fila['lugar']; ?></td>
                    <td><?php echo $fila['descripcion']; ?></td>
                    
                    <td>
                        <a href="editar_actuacion.php?id=<?php echo $fila['id_actuacion']; ?>">✏️ Editar</a>
                        |
                        <a href="borrar_actuacion.php?id=<?php echo $fila['id_actuacion']; ?>" 
                           onclick="return confirm('¿Seguro que quieres eliminar este evento futuro?');" 
                           style="color:red;">🗑️ Borrar</a>
                    </td>
                </tr>
            <?php } // Cierre del bucle while ?>
        </tbody>
    </table>


    <h2>📂 Actuaciones Pasadas</h2>
    <table class="tabla-historico">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Tipo</th>
                <th>Lugar</th>
                <th>Detalles</th>
                <th>Archivo Vídeo</th> </tr>
        </thead>
        <tbody>
            <?php
            // Compruebo si no hay datos en el historial
            if(mysqli_num_rows($consulta_pasadas) == 0) {
                echo "<tr><td colspan='5' style='text-align:center; padding: 20px;'>El archivo histórico está vacío actualmente.</td></tr>";
            }

            // Bucle para recorrer el historial
            while ($fila = mysqli_fetch_assoc($consulta_pasadas)) {
                // Formateo la fecha igual que antes
                $f_lista = date("d-m-Y", strtotime($fila['fecha']));
            ?>
                <tr>
                    <td><?php echo $f_lista; ?></td>
                    <td><?php echo $fila['tipo']; ?></td>
                    <td><?php echo $fila['lugar']; ?></td>
                    <td><?php echo $fila['descripcion']; ?></td>
                    <td>
                        <?php if(!empty($fila['video_url'])) { ?>
                            
                            <a href="<?php echo $fila['video_url']; ?>" target="_blank" class="btn-video">▶ Ver Vídeo</a>
                            <a href="guardar_video.php?id=<?php echo $fila['id_actuacion']; ?>" class="btn-gris" title="Editar enlace">✏️</a>
                        
                        <?php } else { ?>
                            
                            <a href="guardar_video.php?id=<?php echo $fila['id_actuacion']; ?>" class="btn-gris" >➕ Añadir Vídeo</a>
                        
                        <?php } // Fin del if/else de vídeos ?>
                    </td>
                </tr>
            <?php } // Fin del while del histórico ?>
        </tbody>
    </table>

    <script>
        // document.addEventListener: Espera a que todo el HTML esté cargado antes de ejecutar nada
        document.addEventListener('DOMContentLoaded', function() {
            
            // Busco en el HTML si existe el div del mensaje flash por su ID
            const alerta = document.getElementById('mensaje-flash');
            
            // Si la variable 'alerta' tiene algo (es decir, el mensaje existe)...
            if (alerta) {
                // ...activo un temporizador (setTimeout).
                // Espera 3000 milisegundos (3 segundos) y luego ejecuta la función de dentro.
                setTimeout(() => {
                    
                    // PASO 1: Desvanecer
                    // Cambio el estilo CSS para que la transición de opacidad dure 0.6 segundos
                    alerta.style.transition = "opacity 0.6s ease";
                    // Pongo la opacidad a 0 (invisible)
                    alerta.style.opacity = "0";
                    
                    // PASO 2: Eliminar
                    // Espero 600ms (lo que tarda en desvanecerse) y luego borro el elemento del HTML
                    // con .remove() para que deje de ocupar espacio en la página.
                    setTimeout(() => alerta.remove(), 600);
                    
                }, 3000); // Fin del primer timeout (espera inicial de 3s)
            }
        });
    </script>

</body>
</html>