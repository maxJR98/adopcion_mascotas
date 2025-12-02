

<?php
echo "<h1>🔧 Verificación del Sistema UWE</h1>";
echo "<style>body {font-family: Arial; margin: 20px; background: #1a202c; color: white;}</style>";

// Verificar sesión
session_start();
echo "<h2>✅ Sesión: " . (isset($_SESSION['user_id']) ? 'Activa' : 'Inactiva') . "</h2>";

// Verificar archivos esenciales
$essential_files = [
    'index.php',
    'config/database.php',
    'config/constants.php',
    'controllers/AuthController.php',
    'models/UserModel.php',
    'models/PetModel.php',
    'models/AdoptionModel.php',
    'models/TrackingModel.php',
    'views/auth/login.php',
    'views/auth/register.php',
    'views/auth/logout.php',
    'views/pets/list.php',
    'views/pets/detail.php',
    'views/pets/publish.php',
    'views/adoption/form.php',
    'views/adoption/contract.php',
    'views/adoption/my_adoptions.php',
    'views/tracking/history.php',
    'views/tracking/upload.php',
    'views/admin/dashboard.php',
    'assets/css/style.css'
];

echo "<h2>📁 Verificación de Archivos:</h2>";
foreach($essential_files as $file) {
    if(file_exists($file)) {
        echo "<p style='color: #48BB78;'>✅ $file</p>";
    } else {
        echo "<p style='color: #E53E3E;'>❌ $file - FALTANTE</p>";
    }
}

// Verificar base de datos
try {
    $pdo = new PDO("mysql:host=localhost;dbname=adopcion_responsable", "root", "");
    echo "<p style='color: #48BB78;'>✅ Conexión a MySQL: Exitosa</p>";
    
    // Verificar tablas
    $tables = ['usuarios', 'mascotas', 'adopciones', 'seguimiento', 'contenido_informativo'];
    foreach($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        echo "<p style='color: " . ($stmt->rowCount() > 0 ? '#48BB78' : '#E53E3E') . ";'>" . 
             ($stmt->rowCount() > 0 ? '✅' : '❌') . " Tabla: $table</p>";
    }
    
} catch(PDOException $e) {
    echo "<p style='color: #E53E3E;'>❌ Error BD: " . $e->getMessage() . "</p>";
}

// Verificar usuarios en BD
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM usuarios");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p style='color: #48BB78;'>✅ Usuarios en BD: " . $result['total'] . "</p>";
    
    // Mostrar usuarios
    $stmt = $pdo->query("SELECT id_usuario, nombre, email, tipo FROM usuarios");
    echo "<h3>👥 Usuarios Registrados:</h3>";
    while($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<p>🔹 {$user['nombre']} ({$user['email']}) - {$user['tipo']}</p>";
    }
    
} catch(Exception $e) {
    echo "<p style='color: #E53E3E;'>❌ Error al leer usuarios: " . $e->getMessage() . "</p>";
}

echo "<h2>🔗 Enlaces de Prueba:</h2>";
echo "<ul>";
echo "<li><a href='index.php' style='color: #9F7AEA;'>🏠 Página Principal</a></li>";
echo "<li><a href='views/auth/login.php' style='color: #9F7AEA;'>🔐 Login</a></li>";
echo "<li><a href='views/auth/register.php' style='color: #9F7AEA;'>📝 Registro</a></li>";
echo "<li><a href='views/pets/list.php' style='color: #9F7AEA;'>🐕 Lista de Mascotas</a></li>";
echo "</ul>";

echo "<h2>🔧 Solución de Problemas:</h2>";
echo "<p>Si hay archivos faltantes, créalos con el código que te he proporcionado.</p>";
echo "<p>Si la BD tiene problemas, ejecuta el SQL de creación nuevamente.</p>";
?>