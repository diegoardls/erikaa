<?php
require_once 'config/database.php';

try {
    $conexion = getConnection();
    
    // Consulta simple
    $sql = "SELECT * FROM usuarios";
    $stmt = $conexion->query($sql);
    $usuarios = $stmt->fetchAll();
    
    echo "<h3>Usuarios en la base de datos:</h3>";
    
    foreach ($usuarios as $usuario) {
        echo "ID: {$usuario['id']} - ";
        echo "Nombre: {$usuario['nombre']} - ";
        echo "Email: {$usuario['email']} - ";
        echo "Rol: {$usuario['rol']}<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
