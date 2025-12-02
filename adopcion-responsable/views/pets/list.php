<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/PetModel.php';

// Verificar si el usuario está logueado
if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$petModel = new PetModel($db);

// Obtener mascotas disponibles
$mascotas = $petModel->getAvailablePets();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mascotas Disponibles - Adopción Responsable</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="nav-container">
            <div class="logo">
                <a href="../../index.php">🐾 Adopción Responsable</a>
            </div>
            
            <nav>
                <ul class="nav-menu">
                    <li><a href="../../index.php">Inicio</a></li>
                    <li><a href="list.php" style="color: var(--accent-color);">Mascotas</a></li>
                    <li><a href="../adoption/my_adoptions.php">Mis Adopciones</a></li>
                    <li><a href="../tracking/history.php">Seguimiento</a></li>
                    <?php if(isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin'): ?>
                        <li><a href="../admin/dashboard.php">👑 Admin</a></li>
                    <?php endif; ?>
                </ul>
            </nav>

            <div class="user-menu">
                <span style="color: var(--accent-color);">Hola, <?php echo $_SESSION['user_name']; ?></span>
                <a href="../auth/logout.php" class="btn-primary">Cerrar Sesión</a>
            </div>
        </div>
    </header>

    <main class="main-container">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: var(--primary-light); margin-bottom: 1rem;">🐕 Mascotas Buscando Hogar</h1>
            <p style="color: var(--text-light); font-size: 1.1rem;">Encuentra a tu compañero perfecto entre estos angelitos</p>
        </div>

        <div class="filters" style="background: rgba(45, 55, 72, 0.8); padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem; border: 1px solid var(--primary-light);">
            <h3 style="color: var(--accent-color); margin-bottom: 1rem;">🔍 Filtrar Mascotas</h3>
            <form method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label for="tipo">Tipo:</label>
                    <select id="tipo" name="tipo">
                        <option value="">Todos</option>
                        <option value="perro">Perros</option>
                        <option value="gato">Gatos</option>
                        <option value="otro">Otros</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="sexo">Sexo:</label>
                    <select id="sexo" name="sexo">
                        <option value="">Todos</option>
                        <option value="macho">Macho</option>
                        <option value="hembra">Hembra</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="edad">Edad:</label>
                    <select id="edad" name="edad">
                        <option value="">Todas</option>
                        <option value="1">Cachorro (0-1 año)</option>
                        <option value="2">Joven (1-3 años)</option>
                        <option value="3">Adulto (3+ años)</option>
                    </select>
                </div>
                <div class="form-group" style="display: flex; align-items: end;">
                    <button type="submit" class="btn-primary">Filtrar</button>
                </div>
            </form>
        </div>

        <div class="pet-grid">
            <?php if(count($mascotas) > 0): ?>
                <?php foreach($mascotas as $mascota): ?>
                    
                    <?php 
                        // --- LÓGICA DE FOTO CORREGIDA ---
                        // Por defecto, asumimos que usa la imagen genérica
                        $rutaImagen = '../../assets/images/default-pet.jpg';
                        
                        // Si la base de datos tiene un nombre de archivo y NO es 'default-pet.jpg', usamos la carpeta uploads
                        if (!empty($mascota['foto_principal']) && $mascota['foto_principal'] != 'default-pet.jpg') {
                            $rutaImagen = "../../uploads/pets/" . $mascota['foto_principal'];
                        }
                    ?>

                    <div class="pet-card">
                        <img src="<?php echo $rutaImagen; ?>" alt="<?php echo $mascota['nombre']; ?>" class="pet-image" style="object-fit: cover;">
                        
                        <div class="pet-info">
                            <h3 class="pet-name"><?php echo $mascota['nombre']; ?></h3>
                            <div class="pet-details">
                                <p><strong>Especie:</strong> <?php echo ucfirst($mascota['tipo']); ?></p>
                                <p><strong>Sexo:</strong> <?php echo $mascota['sexo']; ?></p>
                                <p><strong>Edad:</strong> <?php echo $mascota['edad']; ?> años</p>
                                <p><strong>Esterilizado:</strong> <?php echo $mascota['esterilizado'] ? 'Sí' : 'No'; ?></p>
                                <p><strong>Vacunado:</strong> <?php echo $mascota['vacunado'] ? 'Sí' : 'No'; ?></p>
                                <p style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?php echo $mascota['descripcion']; ?>
                                </p>
                            </div>
                            <a href="detail.php?id=<?php echo $mascota['id_mascota']; ?>" class="btn-adopt">👀 Ver Detalles</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: rgba(45, 55, 72, 0.8); border-radius: 10px; border: 1px solid var(--primary-light);">
                    <h3 style="color: var(--accent-color); margin-bottom: 1rem;">😔 No hay mascotas disponibles en este momento</h3>
                    <p style="color: var(--text-light);">Pero puedes publicar una mascota que necesite hogar</p>
                    <a href="publish.php" class="btn-primary" style="margin-top: 1rem;">Publicar Mascota</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>