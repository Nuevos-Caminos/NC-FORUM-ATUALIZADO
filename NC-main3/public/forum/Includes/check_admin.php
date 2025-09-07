<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['username'] !== 'admin') {
    
    // Termina la ejecución del script y muestra un mensaje de error.
    http_response_code(403); // Opcional: Envía un código de estado "Forbidden"
    echo "<h1>Acceso Denegado</h1>";
    echo "<p>No tienes los permisos necesarios para acceder a esta página.</p>";
    echo '<a href="index.php">Volver a la página principal</a>';
    
    exit(); // Detiene el script aquí.
}
?>