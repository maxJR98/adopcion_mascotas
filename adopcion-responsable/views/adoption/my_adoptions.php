<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/AdoptionModel.php';
require_once '../../models/PetModel.php';
require_once '../../controllers/AdoptionController.php'; // Incluimos el controlador

if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$adoptionModel = new AdoptionModel($db);
$adoptionController = new AdoptionController(); // Instanciamos el controlador

// --- LÓGICA PARA CANCELAR ADOPCIÓN ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancelar_adopcion_id'])) {
    $cancelado = $adoptionController->cancelAdoption($_POST['cancelar_adopcion_id'], $_SESSION['user_id']);
    if($cancelado) {
        // Recargar la página para ver los cambios
        header("Location: my_adoptions.php?msg=cancelado");
        exit;
    }
}

// Obtener adopciones del usuario
$adopciones = $adoptionModel->getUserAdoptions($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Adopciones - Adopción Responsable</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .adoptions-container { max-width: 1000px; margin: 0 auto; }
        .adoption-card {
            background: rgba(45, 55, 72, 0.9); border-radius: 15px;
            padding: 1.5rem; margin-bottom: 1.5rem; border: 1px solid var(--primary-light);
            display: grid; grid-template-columns: 120px 1fr auto; gap: 1.5rem; align-items: center;
        }
        .pet-image { width: 120px; height: 120px; border-radius: 10px; object-fit: cover; border: 1px solid var(--accent-color); }
        .adoption-info h3 { color: var(--primary-light); margin-bottom: 0.5rem; font-size: 1.4rem; }
        .adoption-details { color: var(--text-light); margin-bottom: 0.5rem; line-height: 1.6; }
        
        .adoption-status {
            display: inline-block; padding: 0.5rem 1rem; border-radius: 20px;
            font-size: 0.9rem; font-weight: bold; text-align: center; width: 100%; margin-bottom: 0.5rem;
        }
        .status-activa { background: rgba(72, 187, 120, 0.2); color: #68D391; border: 1px solid #68D391; }
        .status-finalizada { background: rgba(66, 153, 225, 0.2); color: #63B3ED; border: 1px solid #63B3ED; }
        .status-cancelada { background: rgba(245, 101, 101, 0.2); color: #FC8181; border: 1px solid #FC8181; }
        
        .empty-state { text-align: center; padding: 3rem; background: rgba(45, 55, 72, 0.8); border-radius: 15px; border: 1px solid var(--primary-light); }
        
        .btn-danger {
            background-color: transparent; border: 1px solid #FC8181; color: #FC8181;
            padding: 8px 15px; border-radius: 5px; cursor: pointer; transition: all 0.3s;
            font-size: 0.9rem; margin-top: 5px; display: block; width: 100%;
        }
        .btn-danger:hover { background-color: #FC8181; color: white; }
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
                    <li><a href="my_adoptions.php" style="color: var(--accent-color);">Mis Adopciones</a></li>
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
        <div class="adoptions-container">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h1 style="color: var(--primary-light); margin-bottom: 0.5rem;">🏡 Mis Adopciones</h1>
                <p style="color: var(--text-light);">Revisa el estado de tus procesos de adopción</p>
            </div>

            <?php if(count($adopciones) > 0): ?>
                <?php foreach($adopciones as $adopcion): ?>
                    
                    <?php 
                        // --- LÓGICA DE FOTO ---
                        $carpetaProyecto = '/adopcion-responsable'; // <--- VERIFICA ESTO
                        $rutaImagen = $carpetaProyecto . '/assets/images/default-pet.jpg';
                        
                        if (!empty($adopcion['foto_principal']) && $adopcion['foto_principal'] != 'default-pet.jpg') {
                            $rutaImagen = $carpetaProyecto . "/uploads/pets/" . $adopcion['foto_principal'];
                        }
                    ?>

                    <div class="adoption-card">
                        <img src="<?php echo $rutaImagen; ?>" alt="<?php echo $adopcion['nombre_mascota']; ?>" class="pet-image">
                        
                        <div class="adoption-info">
                            <h3><?php echo $adopcion['nombre_mascota']; ?></h3>
                            <div class="adoption-details">
                                <p><strong>Tipo:</strong> <?php echo ucfirst($adopcion['tipo']); ?></p>
                                <p><strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($adopcion['fecha_adopcion'])); ?></p>
                                <p><strong>Motivo:</strong> <?php echo substr($adopcion['motivo_adopcion'], 0, 80) . '...'; ?></p>
                            </div>
                        </div>
                        
                        <div class="adoption-actions" style="min-width: 180px;">
                            <?php
                            $statusText = '';
                            switch($adopcion['estado']) {
                                case 'activa': $statusText = '🟢 En Proceso'; break;
                                case 'finalizada': $statusText = '🔵 Completada'; break;
                                case 'cancelada': $statusText = '🔴 Cancelada'; break;
                                default: $statusText = $adopcion['estado'];
                            }
                            ?>
                            <div class="adoption-status status-<?php echo $adopcion['estado']; ?>">
                                <?php echo $statusText; ?>
                            </div>
                            
                            <?php if($adopcion['estado'] == 'activa'): ?>
                                <a href="../tracking/upload.php?adoption_id=<?php echo $adopcion['id_adopcion']; ?>" class="btn-primary" style="margin-top: 0.5rem; display: block; text-align: center; font-size: 0.9rem;">
                                    📸 Subir Seguimiento
                                </a>

                                <form method="POST" onsubmit="return confirm('¿Estás seguro de cancelar esta adopción? La mascota volverá a estar disponible para otros.');">
                                    <input type="hidden" name="cancelar_adopcion_id" value="<?php echo $adopcion['id_adopcion']; ?>">
                                    <button type="submit" class="btn-danger">
                                        ❌ Cancelar Solicitud
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <h3 style="color: var(--accent-color); margin-bottom: 1rem;">😔 Aún no tienes adopciones</h3>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">
                        Cuando adoptes una mascota, aparecerán aquí tus procesos.
                    </p>
                    <a href="../pets/list.php" class="btn-primary">🐕 Ver Mascotas Disponibles</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>