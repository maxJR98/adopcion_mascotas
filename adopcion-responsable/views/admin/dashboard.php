<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../../config/database.php';
require_once '../../models/UserModel.php';
require_once '../../models/PetModel.php';
require_once '../../models/AdoptionModel.php';

$database = new Database();
$db = $database->getConnection();
$userModel = new UserModel($db);
$petModel = new PetModel($db);
$adoptionModel = new AdoptionModel($db);

// Obtener estadísticas
$usersCount = $userModel->getUsersCount();
$petsCount = $petModel->getPetsCount();
$adoptionsCount = $adoptionModel->getAdoptionsCount();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Adopción Responsable</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        
        .stat-card {
            background: rgba(45, 55, 72, 0.9);
            padding: 2rem;
            border-radius: 15px;
            border: 1px solid var(--primary-light);
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(139, 95, 191, 0.3);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: var(--accent-color);
            display: block;
        }
        
        .stat-label {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-top: 0.5rem;
        }
        
        .admin-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin: 2rem 0;
        }
        
        .action-card {
            background: rgba(45, 55, 72, 0.8);
            padding: 1.5rem;
            border-radius: 10px;
            border: 1px solid var(--primary-light);
            text-align: center;
            text-decoration: none;
            color: var(--text-light);
            transition: all 0.3s ease;
        }
        
        .action-card:hover {
            background: var(--primary-light);
            color: white;
            transform: translateY(-3px);
        }
        
        .action-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            display: block;
        }
    </style>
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
                    <li><a href="../pets/list.php">Mascotas</a></li>
                    <li><a href="dashboard.php" style="color: var(--accent-color);">Admin</a></li>
                </ul>
            </nav>
            <div class="user-menu">
                <span style="color: var(--accent-color);">👑 <?php echo $_SESSION['user_name']; ?> (Admin)</span>
                <a href="../auth/logout.php" class="btn-primary">Cerrar Sesión</a>
            </div>
        </div>
    </header>

    <main class="main-container">
        <div class="admin-container">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h1 style="color: var(--primary-light); margin-bottom: 0.5rem;">👑 Panel de Administración</h1>
                <p style="color: var(--text-light);">Gestiona el sistema de adopción responsable</p>
            </div>

            <!-- Estadísticas -->
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-number"><?php echo $usersCount; ?></span>
                    <span class="stat-label">👥 Usuarios Registrados</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo $petsCount; ?></span>
                    <span class="stat-label">🐕 Mascotas Publicadas</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number"><?php echo $adoptionsCount; ?></span>
                    <span class="stat-label">🏡 Adopciones Realizadas</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">98%</span>
                    <span class="stat-label">✅ Éxito en Adopciones</span>
                </div>
            </div>

            <!-- Acciones Rápidas -->
            <h2 style="color: var(--accent-color); margin: 2rem 0 1rem 0;">⚡ Acciones Rápidas</h2>
            <div class="admin-actions">
                <a href="../pets/list.php" class="action-card">
                    <span class="action-icon">🐕</span>
                    <strong>Ver Mascotas</strong>
                    <p style="font-size: 0.9rem; margin-top: 0.5rem;">Gestionar todas las mascotas</p>
                </a>
                
                <a href="../pets/publish.php" class="action-card">
                    <span class="action-icon">📝</span>
                    <strong>Publicar Mascota</strong>
                    <p style="font-size: 0.9rem; margin-top: 0.5rem;">Agregar nueva mascota</p>
                </a>
                
                <a href="users.php" class="action-card">
                    <span class="action-icon">👥</span>
                    <strong>Gestionar Usuarios</strong>
                    <p style="font-size: 0.9rem; margin-top: 0.5rem;">Ver y administrar usuarios</p>
                </a>
                
                <a href="adoptions.php" class="action-card">
                    <span class="action-icon">🏡</span>
                    <strong>Adopciones</strong>
                    <p style="font-size: 0.9rem; margin-top: 0.5rem;">Gestionar procesos</p>
                </a>
            </div>

            <!-- Información del Sistema -->
            <div class="form-section" style="margin-top: 2rem;">
                <h2 style="color: var(--accent-color); margin-bottom: 1rem;">📊 Información del Sistema</h2>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <h4 style="color: var(--primary-light);">Versión</h4>
                        <p style="color: var(--text-light);">Adopción Responsable v1.0</p>
                    </div>
                    <div>
                        <h4 style="color: var(--primary-light);">Metodología</h4>
                        <p style="color: var(--text-light);">UWE Implementada</p>
                    </div>
                    <div>
                        <h4 style="color: var(--primary-light);">Base de Datos</h4>
                        <p style="color: var(--text-light);">MySQL - Conectada ✅</p>
                    </div>
                    <div>
                        <h4 style="color: var(--primary-light);">Ubicación</h4>
                        <p style="color: var(--text-light);">El Alto, Bolivia</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>