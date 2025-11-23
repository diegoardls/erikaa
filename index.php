<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica PHP + MySQL + PDO</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            color: #333;
        }
        .menu {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .menu a {
            display: block;
            padding: 10px;
            margin: 5px 0;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s;
        }
        .menu a:hover {
            background: #0056b3;
        }
        .section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
        }
    </style>
</head>
<body>
    <h1>🎓 Práctica PHP + MySQL + PDO</h1>
    
    <div class="menu">
        <h2>🔧 Configuración</h2>
        <a href="test_conexion.php" target="_blank">✅ Probar Conexión</a>
        
        <div class="section">
            <h2>📋 Operaciones CRUD Básicas</h2>
            <a href="1_select_simple.php" target="_blank">1️⃣ SELECT - Ver todos los usuarios</a>
            <a href="2_select_where.php" target="_blank">2️⃣ SELECT WHERE - Buscar usuario específico</a>
            <a href="3_insert.php" target="_blank">3️⃣ INSERT - Insertar nuevo usuario</a>
            <a href="4_update.php" target="_blank">4️⃣ UPDATE - Actualizar usuario</a>
            <a href="5_delete.php" target="_blank">5️⃣ DELETE - Eliminar usuario</a>
        </div>
        
        <div class="section">
            <h2>🔐 Sistema de Autenticación</h2>
            <a href="registro_proceso.php" target="_blank">📝 Registro de Usuario</a>
            <a href="login_proceso.php" target="_blank">🔑 Login de Usuario</a>
        </div>
        
        <div class="section">
            <h2>🧪 Pruebas</h2>
            <a href="prueba_completa.php" target="_blank">🚀 Prueba Completa</a>
            <a href="listar_usuarios.php" target="_blank">👥 Listar Usuarios (Tabla HTML)</a>
        </div>
    </div>
</body>
</html>
