<?php
require_once 'config/database.php';

try {
    $conexion = getConnection();
    
    // Eliminar usuario con ID 4 (Carlos que insertamos)
    $id_usuario = 4;
    
    $sql = "DELETE FROM usuarios WHERE id = :id";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id', $id_usuario);
    
    if ($stmt->execute()) {
        if ($stmt->rowCount() > 0) {
            echo "✅ Usuario eliminado correctamente<br>";
            echo "Filas eliminadas: " . $stmt->rowCount();
        } else {
            echo "⚠️ No se encontró el usuario con ID: $id_usuario";
        }
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
