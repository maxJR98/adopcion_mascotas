<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/AdoptionModel.php';
require_once '../../models/TrackingModel.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$adoptionModel = new AdoptionModel($db);
$trackingModel = new TrackingModel($db);

$adopciones = $adoptionModel->getUserAdoptions($_SESSION['user_id']);
$seguimientos = [];
$adopcion_actual = null;

if(isset($_GET['adoption_id'])) {
    $seguimientos = $trackingModel->getTrackingByAdoption($_GET['adoption_id']);
    $adopcion_actual = $adoptionModel->getAdoptionById($_GET['adoption_id']);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento - Adopción Responsable</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .tracking-container { max-width: 1000px; margin: 0 auto; }
        .adoption-selector {
            background: rgba(45, 55, 72, 0.9); padding: 1.5rem;
            border-radius: 15px; border: 1px solid var(--primary-light); margin-bottom: 2rem;
        }
        .tracking-card {
            background: rgba(45, 55, 72, 0.8); border-radius: 15px;
            padding: 1.5rem; margin-bottom: 1.5rem; border: 1px solid var(--primary-light);
        }
        .tracking-header {
            display: flex; justify-content: space-between; /* Corregido */
            align-items: flex-start; margin-bottom: 1rem;
        }
        .tracking-content { display: flex; gap: 1.5rem; margin-top: 1rem; }
        .tracking-image {
            width: 250px; height: 200px; border-radius: 10px;
            object-fit: cover; border: 2px solid var(--accent-color);
        }
        .health-status {
            display: inline-block; padding: 0.5rem 1rem; border-radius: 20px;
            font-size: 0.9rem; margin-top: 0.5rem;
        }
        .health-excelente { background: rgba(72, 187, 120, 0.2); color: #68D391; border: 1px solid #68D391; }
        .health-bueno { background: rgba(66, 153, 225, 0.2); color: #63B3ED; border: 1px solid #63B3ED; }
        .health-regular { background: rgba(237, 137, 54, 0.2); color: #F6AD55; border: 1px solid #F6AD55; }
        .health-malo { background: rgba(245, 101, 101, 0.2); color: #FC8181; border: 1px solid #FC8181; }
        
        .empty-state { text-align: center; padding: 3rem; background: rgba(45, 55, 72, 0.8); border-radius: 15px; border: 1px solid var(--primary-light); }
    </style>
</head>
<body>
    <?php include '../templates/header.php'; ?>

    <main class="main-container">
        <div class="tracking-container">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h1 style="color: var(--primary-light); margin-bottom: 0.5rem;">📸 Seguimiento Post-Adopción</h1>
                <p style="color: var(--text-light);">Comparte el progreso de tu mascota adoptada</p>
            </div>

            <div class="adoption-selector">
                <h3 style="color: var(--accent-color); margin-bottom: 1rem;">Selecciona una mascota:</h3>
                <div class="form-group">
                    <select id="adoption_select" onchange="location = this.value;" style="width: 100%; padding: 10px; border-radius: 5px;">
                        <option value="">-- Seleccionar adopción --</option>
                        <?php foreach($adopciones as $adop): ?>
                            <option value="history.php?adoption_id=<?php echo $adop['id_adopcion']; ?>" 
                                    <?php echo (isset($_GET['adoption_id']) && $_GET['adoption_id'] == $adop['id_adopcion']) ? 'selected' : ''; ?>>
                                <?php echo $adop['nombre_mascota']; ?> (<?php echo date('d/m/Y', strtotime($adop['fecha_adopcion'])); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <?php if(isset($adopcion_actual)): ?>
                <div class="tracking-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                        <h2 style="color: var(--primary-light);">
                            Historial de <?php echo $adopcion_actual['nombre_mascota']; ?>
                        </h2>
                        <a href="upload.php?adoption_id=<?php echo $adopcion_actual['id_adopcion']; ?>" class="btn-primary">
                            + Nuevo Reporte
                        </a>
                    </div>
                    
                    <?php if(count($seguimientos) > 0): ?>
                        <?php foreach($seguimientos as $seguimiento): ?>
                            <div class="tracking-card" style="background: rgba(26, 32, 44, 0.6);">
                                <div class="tracking-header">
                                    <div>
                                        <h4 style="color: var(--accent-color); margin-bottom: 0.2rem;">
                                            📅 <?php echo date('d/m/Y H:i', strtotime($seguimiento['fecha_seguimiento'])); ?>
                                        </h4>
                                        <span style="color: var(--text-light); font-size: 0.9rem;">
                                            <?php echo ucfirst($seguimiento['tipo_seguimiento']); ?>
                                        </span>
                                    </div>
                                    <div class="health-status health-<?php echo $seguimiento['estado_salud']; ?>">
                                        Estado: <?php echo ucfirst($seguimiento['estado_salud']); ?>
                                    </div>
                                </div>

                                <div class="tracking-content">
                                    <?php if($seguimiento['foto_actualizada']): ?>
                                        <img src="../../uploads/tracking/<?php echo $seguimiento['foto_actualizada']; ?>" 
                                             alt="Foto de seguimiento" class="tracking-image">
                                    <?php endif; ?>
                                    
                                    <div style="flex: 1;">
                                        <p style="color: var(--text-light);">
                                            <strong>Observaciones:</strong><br>
                                            <?php echo nl2br($seguimiento['observaciones']); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <h3>📝 Aún no hay seguimientos</h3>
                            <p>¡Sube la primera foto de <?php echo $adopcion_actual['nombre_mascota']; ?>!</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>