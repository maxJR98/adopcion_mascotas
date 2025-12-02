<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/AdoptionModel.php';
require_once '../../models/TrackingModel.php';
require_once '../../controllers/TrackingController.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$adoptionModel = new AdoptionModel($db);
$trackingModel = new TrackingModel($db);
$trackingController = new TrackingController();

$adopcion = null;
if(isset($_GET['adoption_id'])) {
    $adopcion = $adoptionModel->getAdoptionById($_GET['adoption_id']);
    
    if($adopcion && $adopcion['id_adoptante'] != $_SESSION['user_id']) {
        header("Location: history.php");
        exit;
    }
}

if(!$adopcion) {
    header("Location: history.php");
    exit;
}

$success = false;
$error = '';

if($_POST) {
    try {
        $nombreFoto = null;
        if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $nombreFoto = $trackingController->uploadTrackingPhoto($_FILES['foto']);
            if($nombreFoto === false) {
                throw new Exception("El formato de la imagen no es válido (solo JPG, PNG, WEBP).");
            }
        }

        $trackingData = [
            'id_adopcion' => $_GET['adoption_id'],
            'observaciones' => trim($_POST['observaciones']),
            'estado_salud' => $_POST['estado_salud'],
            'tipo_seguimiento' => $_POST['tipo_seguimiento'],
            'foto_actualizada' => $nombreFoto
        ];

        if($trackingModel->createTracking($trackingData)) {
            $success = true;
        } else {
            $error = "Error al guardar el seguimiento";
        }
    } catch(Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Seguimiento - Adopción Responsable</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .upload-container { max-width: 700px; margin: 0 auto; }
        .pet-info-card {
            background: rgba(45, 55, 72, 0.9);
            padding: 1.5rem; border-radius: 15px;
            border: 1px solid var(--primary-light);
            margin-bottom: 2rem; display: flex; gap: 1.5rem; align-items: center;
        }
        .pet-image { width: 100px; height: 100px; border-radius: 10px; object-fit: cover; }
        .health-options { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin: 1rem 0; }
        .health-option {
            background: rgba(26, 32, 44, 0.6); padding: 1rem;
            border-radius: 10px; border: 1px solid var(--primary-light);
            cursor: pointer; transition: all 0.3s ease;
        }
        .health-option:hover { background: var(--primary-light); }
        .success-message {
            background: rgba(72, 187, 120, 0.1); border: 1px solid #48BB78;
            color: #68D391; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem; text-align: center;
        }
        .file-upload-wrapper {
            background: rgba(26, 32, 44, 0.6); padding: 2rem;
            border-radius: 10px; text-align: center;
            border: 2px dashed var(--primary-light); cursor: pointer;
            transition: all 0.3s ease;
        }
        .file-upload-wrapper:hover { background: rgba(26, 32, 44, 0.8); border-color: var(--accent-color); }
        
        /* Estilo para la imagen de vista previa */
        #imagen-previa {
            max-width: 100%;
            max-height: 300px;
            margin-top: 1rem;
            border-radius: 10px;
            border: 2px solid var(--accent-color);
            display: none; /* Oculta por defecto */
        }
    </style>
</head>
<body>
    <?php include '../templates/header.php'; ?>

    <main class="main-container">
        <div class="upload-container">
            <div class="pet-info-card">
                <img src="../../assets/images/default-pet.jpg" alt="Mascota" class="pet-image">
                <div>
                    <h2 style="color: var(--primary-light); margin-bottom: 0.5rem;">
                        Seguimiento de <?php echo $adopcion['nombre_mascota']; ?>
                    </h2>
                    <p style="color: var(--text-light);">
                        Adoptado el <?php echo date('d/m/Y', strtotime($adopcion['fecha_adopcion'])); ?>
                    </p>
                </div>
            </div>

            <?php if($success): ?>
                <div class="success-message">
                    <h3>✅ ¡Seguimiento guardado exitosamente!</h3>
                    <p>Tu actualización ha sido registrada.</p>
                    <div style="margin-top: 1rem;">
                        <a href="history.php?adoption_id=<?php echo $_GET['adoption_id']; ?>" class="btn-primary">Ver Historial</a>
                    </div>
                </div>
            <?php else: ?>

            <?php if($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" class="form-section" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label for="tipo_seguimiento">Tipo de Seguimiento:</label>
                    <select id="tipo_seguimiento" name="tipo_seguimiento" required>
                        <option value="semanal">📸 Seguimiento Semanal</option>
                        <option value="mensual">📋 Visita Mensual</option>
                        <option value="final">🎉 Seguimiento Final</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Estado de Salud:</label>
                    <div class="health-options">
                        <label class="health-option"> <input type="radio" name="estado_salud" value="excelente" required> 😊 Excelente </label>
                        <label class="health-option"> <input type="radio" name="estado_salud" value="bueno" required> 🙂 Bueno </label>
                        <label class="health-option"> <input type="radio" name="estado_salud" value="regular" required> 😐 Regular </label>
                        <label class="health-option"> <input type="radio" name="estado_salud" value="malo" required> 😔 Malo </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="observaciones">Observaciones:</label>
                    <textarea id="observaciones" name="observaciones" rows="4" placeholder="Cuéntanos cómo está..."></textarea>
                </div>

                <div class="form-section">
                    <h3 style="color: var(--accent-color); margin-bottom: 1rem;">📸 Foto de Seguimiento</h3>
                    <div class="file-upload-wrapper">
                        <label for="foto" style="cursor: pointer; width: 100%; display: block;">
                            <div id="upload-text">
                                <p style="font-size: 2rem;">📤</p>
                                <span style="color: var(--text-light);">Haz clic aquí para subir una foto</span>
                            </div>
                            <input type="file" id="foto" name="foto" accept="image/*" style="margin-top: 1rem; display: none;" onchange="vistaPrevia(event)">
                        </label>
                        <img id="imagen-previa" src="#" alt="Vista previa de imagen">
                    </div>
                </div>

                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn-primary">💾 Guardar Seguimiento</button>
                    <a href="history.php" class="btn-secondary">Cancelar</a>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </main>

    <script>
        function vistaPrevia(event) {
            const input = event.target;
            const preview = document.getElementById('imagen-previa');
            const uploadText = document.getElementById('upload-text');

            // Verificar si se seleccionó un archivo
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                // Cuando se termine de leer el archivo...
                reader.onload = function(e) {
                    // Poner el resultado como fuente de la imagen
                    preview.src = e.target.result;
                    // Mostrar la imagen
                    preview.style.display = 'block';
                    // Ocultar el texto de "Haz clic aquí..."
                    uploadText.style.display = 'none';
                }

                // Leer el archivo como una URL de datos
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>