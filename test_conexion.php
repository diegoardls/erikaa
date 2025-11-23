<?php
require_once 'config/database.php';

$conexion = getConnection();

if ($conexion) {
    echo "✅ Conexión exitosa a la base de datos!<br>";
    echo "Información del servidor: " . $conexion->getAttribute(PDO::ATTR_SERVER_VERSION);
} else {
    echo "❌ No se pudo conectar a la base de datos";
}
?>
