<?php
require_once 'config/database.php';

try {
    $conexion = getConnection();
    
    // Buscar usuario por email usando prepared statement
    $email_buscar = "juan@ejemplo.com";
    
    $sql = "SELECT * FROM usuarios WHERE email = :email";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':email', $email_buscar);
    $stmt->execute();
    
    $usuario = $stmt->fetch();
    
    if ($usuario) {
        echo "<h3>Usuario encontrado:</h3>";
        echo "Nombre: {$usuario['nombre']}<br>";
        echo "Email: {$usuario['email']}<br>";
        echo "Rol: {$usuario['rol']}<br>";
        echo "Fecha de registro: {$usuario['fecha_registro']}<br>";
    } else {
        echo "⚠️ Usuario no encontrado";
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
