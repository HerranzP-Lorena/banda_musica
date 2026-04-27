<?php
// --- INICIO DEL BLOQUE PHP (Lógica del servidor) ---

// 1. Incluimos la conexión a la base de datos para poder hacer consultas.
include 'includes/db.php';

// 2. SEGURIDAD: Si no existe la variable de sesión 'usuario_logueado', el usuario no ha entrado legalmente.
// Lo expulsamos a login.php para proteger la App.
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// 3. ROLES: Sacamos el rol de la sesión (si no hay, por defecto es Músico).
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Músico';

// 4. PERMISOS: Creamos una variable "pregunta" (booleana). 
// Solo será verdadera (true) si el usuario es Administrador o Directiva.
$puede_gestionar = ($rol == 'Administrador' || $rol == 'admin' || $rol == 'Directiva');

// 5. VARIABLES DEL CALENDARIO:
// Capturamos el mes y año que vienen por la URL (ej: actuaciones.php?mes=4).
// (int) convierte el dato en número por seguridad (evita ataques por URL).
$mes_actual = isset($_GET['mes']) ? (int) $_GET['mes'] : (int) date('n');
$anio_actual = isset($_GET['anio']) ? (int) $_GET['anio'] : (int) date('Y');

// Definimos los nombres en español porque PHP por defecto los da en inglés.
$meses_espanol = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
$nombre_mes = $meses_espanol[$mes_actual - 1];

// 6. NAVEGACIÓN (Mes anterior y siguiente):
$mes_ant = $mes_actual - 1;
$anio_ant = $anio_actual;
if ($mes_ant == 0) {
    $mes_ant = 12;
    $anio_ant--;
} // Si el mes es 0, vamos a diciembre del año anterior.

$mes_sig = $mes_actual + 1;
$anio_sig = $anio_actual;
if ($mes_sig == 13) {
    $mes_sig = 1;
    $anio_sig++;
} // Si el mes es 13, vamos a enero del año siguiente.

// 7. ESTRUCTURA DEL MES:
// mktime crea una fecha interna para que PHP nos diga:
// - primer_dia_mes: en qué día de la semana cae el día 1 (1=Lunes, 7=Domingo).
// - total_dias_mes: cuántos días tiene ese mes (28, 30, 31...).
$primer_dia_mes = date('N', mktime(0, 0, 0, $mes_actual, 1, $anio_actual));
$total_dias_mes = date('t', mktime(0, 0, 0, $mes_actual, 1, $anio_actual));

// 8. CONSULTAS SQL:
// A. Buscamos los eventos de este mes concreto para dibujarlos en el calendario.
$sql_mes = "SELECT DAY(fecha) as dia, tipo FROM actuaciones WHERE MONTH(fecha) = $mes_actual AND YEAR(fecha) = $anio_actual";
$res_mes = mysqli_query($db, $sql_mes);
$eventos_calendario = []; // Array vacío para guardar los días que tienen "lío".
if ($res_mes) {
    while ($fila = mysqli_fetch_assoc($res_mes)) {
        $eventos_calendario[$fila['dia']] = $fila['tipo'];
    }
}

// B. TABLA PRÓXIMAS: Eventos con fecha de hoy o futura (>= CURDATE()).
$sql_proximas = "SELECT * FROM actuaciones WHERE fecha >= CURDATE() ORDER BY fecha ASC, hora ASC";
$resultado_proximas = mysqli_query($db, $sql_proximas);

// C. TABLA PASADAS: Eventos con fecha anterior a hoy (< CURDATE()).
$sql_pasadas = "SELECT * FROM actuaciones WHERE fecha < CURDATE() ORDER BY fecha DESC, hora DESC";
$resultado_pasadas = mysqli_query($db, $sql_pasadas);

// --- FIN DEL BLOQUE PHP ---
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda - Banda de Música</title>
    <link rel="stylesheet" href="css/estilos.css?v=<?php echo time(); ?>">
</head>

<body>

    <div class="portada-header">
        <div class="user-info texto-elegante">
            Hola, <span
                class="nombre-usuario"><?php echo htmlspecialchars(ucfirst($_SESSION['usuario_logueado'])); ?></span>
            <span class="rol-tag"><?php echo $rol; ?></span>
        </div>
        <div class="navegacion-header">
            <a href="index.php" class="texto-elegante enlace-nav">Inicio</a>
            <span class="separador-nav">|</span>
            <a href="perfil.php" class="texto-elegante enlace-nav">Ajustes</a>
            <span class="separador-nav">|</span>
            <a href="logout.php" class="texto-elegante enlace-nav color-burdeos" style="font-weight:600;">Cerrar
                Sesión</a>
        </div>
    </div>

    <div class="mini-banner-interior"
        style="background-image: url('https://images.unsplash.com/photo-1465847899084-d164df4dedc6?auto=format&fit=crop&w=1920&q=80');">
        <h1>Agenda y Eventos</h1>
    </div>

    <div class="contenedor-interior">

        <div class="calendario-wrapper">
            <div class="calendario-header">
                <a href="actuaciones.php?mes=<?php echo $mes_ant; ?>&anio=<?php echo $anio_ant; ?>"
                    class="btn-mes-flecha">
                    <svg viewBox="0 0 24 24">
                        <path d="M15.41 16.59L10.83 12l4.58-4.59L14 6l-6 6 6 6 1.41-1.41z" />
                    </svg>
                    <?php echo $meses_espanol[$mes_ant - 1]; ?>
                </a>

                <h2 class="texto-elegante titulo-mes-calendario"><?php echo $nombre_mes . " " . $anio_actual; ?></h2>

                <a href="actuaciones.php?mes=<?php echo $mes_sig; ?>&anio=<?php echo $anio_sig; ?>"
                    class="btn-mes-flecha">
                    <?php echo $meses_espanol[$mes_sig - 1]; ?>
                    <svg viewBox="0 0 24 24">
                        <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z" />
                    </svg>
                </a>
            </div>

            <div class="calendario-grid">
                <div class="dia-semana">Lun</div>
                <div class="dia-semana">Mar</div>
                <div class="dia-semana">Mié</div>
                <div class="dia-semana">Jue</div>
                <div class="dia-semana">Vie</div>
                <div class="dia-semana">Sáb</div>
                <div class="dia-semana">Dom</div>

                <?php
                // Dibujamos las celdas vacías del principio (si el mes empieza un miércoles, Lun y Mar están vacíos)
                for ($i = 1; $i < $primer_dia_mes; $i++) {
                    echo "<div class='dia-numero dia-vacio'></div>";
                }

                // Dibujamos los días reales del mes
                for ($dia = 1; $dia <= $total_dias_mes; $dia++) {
                    // Si el día está en nuestro array de eventos, le ponemos una clase CSS especial para que brille
                    $clase_extra = isset($eventos_calendario[$dia]) ? 'dia-con-evento' : '';
                    echo "<div class='dia-numero $clase_extra'>$dia";

                    // Si hay evento, escribimos el nombre del evento debajo del número
                    if (isset($eventos_calendario[$dia])) {
                        echo "<span class='texto-evento-calendario'>" . htmlspecialchars($eventos_calendario[$dia]) . "</span>";
                    }
                    echo "</div>";
                }
                ?>
            </div>
        </div>

        <div class="fila-acciones-premium">
            <div class="buscador-posicion">
                <svg class="lupa-buscador" viewBox="0 0 24 24">
                    <path
                        d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z" />
                </svg>
                <input type="text" id="filtro_rapido" placeholder="Buscar compromiso..." onkeyup="filtrarTabla()"
                    class="input-form input-con-lupa">
            </div>

            <?php if ($puede_gestionar): ?>
                <a href="crear_actuacion.php" class="btn btn-alineado">
                    <svg viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: white;">
                        <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z" />
                    </svg>
                    Nuevo Evento
                </a>
            <?php endif; ?>
        </div>

        <h2 class="texto-elegante titulo-tabla-oro">Próximos Compromisos</h2>

        <div class="tabla-container">
            <table id="tabla_proximas">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Tipo</th>
                        <th>Lugar</th>
                        <th>Detalles</th>
                        <?php if ($puede_gestionar)
                            echo "<th>Gestión</th>"; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = mysqli_fetch_assoc($resultado_proximas)): ?>
                        <tr>
                            <td class="celda-principal"><?php echo date("d/m/Y", strtotime($fila['fecha'])); ?></td>
                            <td><?php echo date("H:i", strtotime($fila['hora'])); ?></td>
                            <td><?php echo htmlspecialchars($fila['tipo']); ?></td>
                            <td>📍 <?php echo htmlspecialchars($fila['lugar']); ?></td>
                            <td class="celda-secundaria columna-detalles">
                                <?php
                                if (!empty($fila['descripcion'])) {
                                    echo nl2br(htmlspecialchars($fila['descripcion']));
                                } else {
                                    echo '<span class="texto-informativo-vacio">Sin detalles adicionales</span>';
                                }
                                ?>
                            </td>
                            <?php if ($puede_gestionar) { ?>
                                <td class="celda-acciones">
                                    <a href="editar_actuacion.php?id=<?php echo $fila['id_actuacion']; ?>"
                                        class="btn-icono color-gris-icon" title="Editar">
                                        <svg class="icono-svg" viewBox="0 0 24 24">
                                            <path
                                                d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" />
                                        </svg>
                                    </a>
                                    <a href="borrar_actuacion.php?id=<?php echo $fila['id_actuacion']; ?>"
                                        class="btn-icono color-burdeos" title="Borrar"
                                        onclick="return confirm('¿Eliminar evento?')">
                                        <svg class="icono-svg" viewBox="0 0 24 24">
                                            <path
                                                d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" />
                                        </svg>
                                    </a>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <h2 class="texto-elegante titulo-tabla-gris">Archivo Histórico</h2>

        <div class="tabla-container">
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Evento</th>
                        <th>Lugar</th>
                        <th>Multimedia</th>
                        <?php if ($puede_gestionar)
                            echo "<th>Gestión</th>"; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = mysqli_fetch_assoc($resultado_pasadas)): ?>
                        <tr>
                            <td class="celda-secundaria">
                                <?php echo date("d/m/Y", strtotime($fila['fecha'])); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($fila['tipo']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($fila['lugar']); ?>
                            </td>

                            <td>
                                <?php if (!empty($fila['video_url'])): ?>
                                    <a href="<?php echo htmlspecialchars($fila['video_url']); ?>" target="_blank"
                                        class="btn-video-historial">
                                        <svg class="icono-svg" viewBox="0 0 24 24">
                                            <path
                                                d="M17 10.5V7c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1v10c0 .55.45 1 1 1h12c.55 0 1-.45 1-1v-3.5l4 4v-11l-4 4z" />
                                        </svg>
                                        Ver Vídeo
                                    </a>
                                <?php else: ?>
                                    <span class="texto-informativo-vacio">Sin vídeo</span>
                                <?php endif; ?>
                            </td>

                            <?php if ($puede_gestionar) { ?>
                                <td class="celda-acciones">
                                    <a href="editar_actuacion.php?id=<?php echo $fila['id_actuacion']; ?>"
                                        class="btn-icono color-gris-icon" title="Editar">
                                        <svg class="icono-svg" viewBox="0 0 24 24">
                                            <path
                                                d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" />
                                        </svg>
                                    </a>
                                    <a href="borrar_actuacion.php?id=<?php echo $fila['id_actuacion']; ?>"
                                        class="btn-icono color-burdeos" title="Borrar"
                                        onclick="return confirm('¿Eliminar registro histórico?')">
                                        <svg class="icono-svg" viewBox="0 0 24 24">
                                            <path
                                                d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" />
                                        </svg>
                                    </a>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="contenedor-volver">
            <a href="index.php" class="btn-volver">
                <svg class="icono-svg" viewBox="0 0 24 24">
                    <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z" />
                </svg>
                Volver al inicio
            </a>
        </div>
    </div>

    <footer class="footer-intranet">
        <p>&copy; <?php echo date('Y'); ?> AdagioApp: Plataforma de Gestión de Bandas de Música</p>
        <p>Proyecto de Fin de Grado desarrollado por <span class="firma-creadora">Lorena Herranz Pascual</span></p>
    </footer>

    <script>
        function filtrarTabla() {
            var input = document.getElementById("filtro_rapido"); // El cuadro de texto
            var filter = input.value.toUpperCase(); // Convertimos a mayúsculas para que no importe si escribes 'a' o 'A'
            var table = document.getElementById("tabla_proximas"); // La tabla donde buscamos
            var tr = table.getElementsByTagName("tr"); // Todas las filas

            for (var i = 1; i < tr.length; i++) { // Saltamos la fila 0 (encabezados)
                var found = false;
                var td = tr[i].getElementsByTagName("td");
                for (var j = 0; j < td.length; j++) { // Miramos cada celda de la fila
                    if (td[j] && td[j].innerHTML.toUpperCase().indexOf(filter) > -1) {
                        found = true; // Si hay coincidencia, marcamos como encontrado
                    }
                }
                // Si lo encontramos mostramos la fila (""), si no la ocultamos ("none")
                tr[i].style.display = found ? "" : "none";
            }
        }
    </script>
</body>

</html>