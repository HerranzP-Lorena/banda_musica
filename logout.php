
<?php
// 1. Recuperamos la sesión actual
session_start();

// 2. Borramos todas las variables de sesión
session_unset();

// 3. Destruimos la sesión completamente
session_destroy();

// 4. Mandamos al usuario a la portada (login)
header("Location: login.php");
exit();
?>