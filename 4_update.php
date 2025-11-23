<?php
require_once 'config/database.php';

try {
    $conexion = getConnection();
    
    // Actualizar nombre del usuario con ID 1
    $nuevo_nombre = "Juan Pérez Actualizado";
    $id_usuario = 1;
    
    $sql = "UPDATE usuarios SET nombre = :nombre WHERE id = :id";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':nombre', $nuevo_nombre);
    $stmt->bindParam(':id', $id_usuario);
    
    if ($stmt->execute()) {
        echo "✅ Usuario actualizado correctamente<br>";
        echo "Filas afectadas: " . $stmt->rowCount();
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
