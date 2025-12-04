<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control - Banda de Música</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

    <div class="dashboard-container">
        <h1>🎹Menú Principal</h1>
        <p class="welcome-text">Bienvenida, Directora. Selecciona una opción:</p>

        <div class="menu-grid">
            
            <a href="musicos.php" class="card card-active">
                <div class="icon">🎺</div>
                <h3>Músicos</h3>
                <p>Gestionar plantilla</p>
            </a>

            <div class="card card-disabled">
                <div class="icon">📅</div>
                <h3>Actuaciones</h3>
                <p>Próximamente</p>
            </div>

            <div class="card card-disabled">
                <div class="icon">🎼</div>
                <h3>Repertorio</h3>
                <p>Próximamente</p>
            </div>

            <div class="card card-disabled">
                <div class="icon">👥</div>
                <h3>Usuarios</h3>
                <p>Próximamente</p>
            </div>

        </div>
    </div>
</body>
</html>