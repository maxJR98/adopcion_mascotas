<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/PetModel.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$petModel = new PetModel($db);

$mascota = null;
if(isset($_GET['id'])) {
    $mascota = $petModel->getPetById($_GET['id']);
}

if(!$mascota) {
    header("Location: list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $mascota['nombre']; ?> - Adopción Responsable</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .pet-detail-container { max-width: 1000px; margin: 0 auto; }
        .pet-detail-card {
            display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;
            background: rgba(45, 55, 72, 0.9); border-radius: 15px;
            overflow: hidden; border: 1px solid var(--primary-light);
        }
        .pet-image-container { position: relative; background: #2d3748; display: flex; align-items: center; justify-content: center; }
        .pet-main-image { width: 100%; height: 100%; min-height: 400px; object-fit: cover; }
        .pet-info-container { padding: 2rem; }
        .pet-status {
            position: absolute; top: 1rem; right: 1rem;
            display: inline-block; padding: 0.5rem 1rem;
            background: var(--accent-color); color: white;
            border-radius: 20px; font-size: 0.9rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .pet-features { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin: 1.5rem 0; }
        .feature-item { display: flex; align-items: center; gap: 0.5rem; }
        .adoption-actions { margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--primary-light); }
        
        /* Ajuste para móviles */
        @media (max-width: 768px) {
            .pet-detail-card { grid-template-columns: 1fr; }
            .pet-main-image { height: 300px; }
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
                    <li><a href="list.php">Mascotas</a></li>
                    <li><a href="../adoption/my_adoptions.php">Mis Adopciones</a></li>
                    <li><a href="../tracking/history.php">Seguimiento</a></li>
                </ul>
            </nav>
            <div class="user-menu">
                <span style="color: var(--accent-color);">Hola, <?php echo $_SESSION['user_name']; ?></span>
                <a href="../auth/logout.php" class="btn-primary">Cerrar Sesión</a>
            </div>
        </div>
    </header>

    <main class="main-container">
        <div class="pet-detail-container">
            <a href="list.php" class="btn-secondary" style="margin-bottom: 2rem; display: inline-flex; align-items: center; gap: 0.5rem;">
                ← Volver a Mascotas
            </a>

            <div class="pet-detail-card">
                <?php 
                    // --- LÓGICA DE FOTO SEGURA (RUTA ABSOLUTA) ---
                    
                    // 1. Define el nombre exacto de tu carpeta en htdocs (según tu foto es con guion medio)
                    $carpetaProyecto = '/adopcion-responsable'; 
                    
                    // 2. Ruta por defecto
                    $rutaImagen = $carpetaProyecto . '/assets/images/default-pet.jpg';
                    
                    // 3. Si tiene foto real, cambiamos la ruta a uploads
                    if (!empty($mascota['foto_principal']) && $mascota['foto_principal'] != 'default-pet.jpg') {
                        $rutaImagen = $carpetaProyecto . "/uploads/pets/" . $mascota['foto_principal'];
                    }
                ?>
                
                <div class="pet-image-container">
                    <img src="<?php echo $rutaImagen; ?>" alt="<?php echo $mascota['nombre']; ?>" class="pet-main-image">
                    
                    <div class="pet-status">
                        🏠 <?php echo strtoupper($mascota['estado']); ?>
                    </div>
                </div>
                
                <div class="pet-info-container">
                    <h1 style="color: var(--primary-light); margin-bottom: 0.5rem;"><?php echo $mascota['nombre']; ?></h1>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem; line-height: 1.6;">
                        <?php echo nl2br($mascota['descripcion']); ?>
                    </p>
                    
                    <div class="pet-features">
                        <div class="feature-item">
                            <span style="color: var(--accent-color); font-size: 1.2rem;">🐕</span>
                            <div>
                                <small style="color: var(--text-light);">Tipo</small><br>
                                <strong><?php echo ucfirst($mascota['tipo']); ?></strong>
                            </div>
                        </div>
                        <div class="feature-item">
                            <span style="color: var(--accent-color); font-size: 1.2rem;">⚥</span>
                            <div>
                                <small style="color: var(--text-light);">Sexo</small><br>
                                <strong><?php echo $mascota['sexo']; ?></strong>
                            </div>
                        </div>
                        <div class="feature-item">
                            <span style="color: var(--accent-color); font-size: 1.2rem;">🎂</span>
                            <div>
                                <small style="color: var(--text-light);">Edad</small><br>
                                <strong><?php echo $mascota['edad']; ?> años</strong>
                            </div>
                        </div>
                        <div class="feature-item">
                            <span style="color: var(--accent-color); font-size: 1.2rem;">🏥</span>
                            <div>
                                <small style="color: var(--text-light);">Esterilizado</small><br>
                                <span style="color: <?php echo $mascota['esterilizado'] ? '#48BB78' : '#E53E3E'; ?>">
                                    <?php echo $mascota['esterilizado'] ? 'Sí ✅' : 'No ❌'; ?>
                                </span>
                            </div>
                        </div>
                        <div class="feature-item">
                            <span style="color: var(--accent-color); font-size: 1.2rem;">💉</span>
                            <div>
                                <small style="color: var(--text-light);">Vacunado</small><br>
                                <span style="color: <?php echo $mascota['vacunado'] ? '#48BB78' : '#E53E3E'; ?>">
                                    <?php echo $mascota['vacunado'] ? 'Sí ✅' : 'No ❌'; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="adoption-actions">
                        <?php if($mascota['estado'] == 'disponible'): ?>
                            <h3 style="color: var(--accent-color); margin-bottom: 1rem;">¿Te enamoraste de <?php echo $mascota['nombre']; ?>?</h3>
                            <p style="color: var(--text-light); margin-bottom: 1.5rem;">
                                Comienza el proceso de adopción responsable. Te guiaremos en cada paso.
                            </p>
                            <a href="../adoption/form.php?pet_id=<?php echo $mascota['id_mascota']; ?>" class="btn-primary" style="padding: 15px 30px; font-size: 1.1rem; display: block; text-align: center;">
                                🏡 Adoptar a <?php echo $mascota['nombre']; ?>
                            </a>
                        <?php else: ?>
                            <div style="background: rgba(229, 62, 62, 0.1); padding: 1.5rem; border-radius: 10px; border: 1px solid #E53E3E;">
                                <h3 style="color: #E53E3E; margin-bottom: 0.5rem;">😔 Esta mascota ya tiene familia</h3>
                                <p style="color: var(--text-light);"><?php echo $mascota['nombre']; ?> ya encontró un hogar amoroso. ¡Pero hay muchos otros angelitos esperando!</p>
                                <a href="list.php" class="btn-secondary" style="margin-top: 1rem; display: inline-block;">Ver Otras Mascotas</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>