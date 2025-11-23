<?php
require_once 'config/database.php';

try {
    $conexion = getConnection();
    
    // Datos del nuevo usuario
    $nombre = "Carlos Ruiz";
    $email = "carlos@ejemplo.com";
    $password = password_hash("mi_password", PASSWORD_DEFAULT); // Encriptar contraseña
    $rol = "estudiante";
        
    $sql = "INSERT INTO usuarios (nombre, email, password, rol) 
            VALUES (:nombre, :email, :password, :rol)";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    $stmt->bindParam(':rol', $rol);
    
    if ($stmt->execute()) {
        echo "✅ Usuario registrado exitosamente<br>";
        echo "ID del nuevo usuario: " . $conexion->lastInsertId();
    }
    
} catch (PDOException $e) {
    // Error 23000 = Email duplicado (UNIQUE constraint)
    if ($e->getCode() == 23000) {
        echo "❌ Error: El email ya está registrado";
    } else {
        echo "❌ Error: " . $e->getMessage();
    }
}
?>
