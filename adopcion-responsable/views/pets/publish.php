<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/PetModel.php';
require_once '../../controllers/PetController.php'; // <--- Incluir controlador

if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$petModel = new PetModel($db);
$petController = new PetController(); // <--- Instanciar controlador

$success = false;
$error = '';

if($_POST) {
    try {
        // Lógica de subida de foto
        $nombreFoto = null;
        if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $nombreFoto = $petController->uploadPetPhoto($_FILES['foto']);
            if($nombreFoto === false) {
                throw new Exception("Formato de imagen no válido. Usa JPG, PNG o WEBP.");
            }
        }

        $petData = [
            'nombre' => trim($_POST['nombre']),
            'tipo' => $_POST['tipo'],
            'sexo' => $_POST['sexo'],
            'edad' => $_POST['edad'],
            'esterilizado' => isset($_POST['esterilizado']) ? 1 : 0,
            'vacunado' => isset($_POST['vacunado']) ? 1 : 0,
            'descripcion' => trim($_POST['descripcion']),
            'user_id' => $_SESSION['user_id'],
            'foto_principal' => $nombreFoto // <--- Pasar el nombre de la foto al modelo
        ];

        if($petModel->createPet($petData)) {
            $success = true;
        } else {
            $error = "Error al publicar la mascota";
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
    <title>Publicar Mascota - Adopción Responsable</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .publish-container { max-width: 700px; margin: 0 auto; }
        .form-section {
            background: rgba(45, 55, 72, 0.9); padding: 2rem;
            border-radius: 15px; border: 1px solid var(--primary-light); margin-bottom: 2rem;
        }
        .checkbox-group { display: flex; gap: 2rem; margin: 1rem 0; }
        .checkbox-item { display: flex; align-items: center; gap: 0.5rem; }
        .success-message {
            background: rgba(72, 187, 120, 0.1); border: 1px solid #48BB78;
            color: #68D391; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem; text-align: center;
        }
        
        /* Estilos para la subida de fotos */
        .file-upload-wrapper {
            background: rgba(26, 32, 44, 0.6); padding: 2rem;
            border-radius: 10px; text-align: center;
            border: 2px dashed var(--primary-light); cursor: pointer;
            transition: all 0.3s ease;
        }
        .file-upload-wrapper:hover { border-color: var(--accent-color); background: rgba(26, 32, 44, 0.8); }
        #imagen-previa {
            max-width: 100%; max-height: 300px; margin-top: 1rem;
            border-radius: 10px; border: 2px solid var(--accent-color); display: none;
        }
    </style>
</head>
<body>
    <?php include '../templates/header.php'; ?>

    <main class="main-container">
        <div class="publish-container">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h1 style="color: var(--primary-light); margin-bottom: 0.5rem;">📝 Publicar Mascota</h1>
                <p style="color: var(--text-light);">Ayuda a una mascota a encontrar su hogar para siempre</p>
            </div>

            <?php if($success): ?>
                <div class="success-message">
                    <h3>✅ ¡Mascota publicada exitosamente!</h3>
                    <p>Tu mascota ahora está disponible para adopción.</p>
                    <div style="margin-top: 1rem;">
                        <a href="list.php" class="btn-primary">Ver Todas las Mascotas</a>
                        <a href="publish.php" class="btn-secondary">Publicar Otra Mascota</a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if(!$success): ?>
            <form method="POST" enctype="multipart/form-data">
                
                <div class="form-section">
                    <h2 style="color: var(--accent-color); margin-bottom: 1.5rem;">📋 Información Básica</h2>
                    
                    <div class="form-group">
                        <label for="nombre">Nombre de la Mascota:</label>
                        <input type="text" id="nombre" name="nombre" required placeholder="Ej: Max, Luna...">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="tipo">Tipo:</label>
                            <select id="tipo" name="tipo" required>
                                <option value="">Seleccionar...</option>
                                <option value="perro">🐕 Perro</option>
                                <option value="gato">🐈 Gato</option>
                                <option value="otro">🐇 Otro</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="sexo">Sexo:</label>
                            <select id="sexo" name="sexo" required>
                                <option value="">Seleccionar...</option>
                                <option value="macho">♂ Macho</option>
                                <option value="hembra">♀ Hembra</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="edad">Edad (años):</label>
                        <input type="number" id="edad" name="edad" min="0" max="30" required placeholder="Ej: 2">
                    </div>
                </div>

                <div class="form-section">
                    <h2 style="color: var(--accent-color); margin-bottom: 1.5rem;">🏥 Estado de Salud</h2>
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="esterilizado" name="esterilizado" value="1">
                            <label for="esterilizado" style="color: var(--text-lighter);">✅ Esterilizado/Castrado</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="vacunado" name="vacunado" value="1">
                            <label for="vacunado" style="color: var(--text-lighter);">💉 Vacunado al día</label>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2 style="color: var(--accent-color); margin-bottom: 1.5rem;">📝 Descripción</h2>
                    <div class="form-group">
                        <label for="descripcion">Cuéntanos sobre la mascota:</label>
                        <textarea id="descripcion" name="descripcion" rows="5" required placeholder="Describe su personalidad..."></textarea>
                    </div>
                </div>

                <div class="form-section">
                    <h2 style="color: var(--accent-color); margin-bottom: 1.5rem;">📸 Foto Principal</h2>
                    <div class="file-upload-wrapper">
                        <label for="foto" style="cursor: pointer; width: 100%; display: block;">
                            <div id="upload-text">
                                <p style="font-size: 2rem;">📤</p>
                                <span style="color: var(--text-light);">Haz clic para subir una foto linda</span>
                            </div>
                            <input type="file" id="foto" name="foto" accept="image/*" style="display: none;" onchange="vistaPrevia(event)">
                        </label>
                        <img id="imagen-previa" src="#" alt="Vista previa">
                    </div>
                </div>

                <div class="form-section" style="text-align: center;">
                    <h3 style="color: var(--primary-light); margin-bottom: 1rem;">¿Listo para publicar?</h3>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">
                        Al publicar, aceptas que esta mascota necesita un hogar responsable.
                    </p>
                    <button type="submit" class="btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">
                        🐾 Publicar Mascota
                    </button>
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

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    uploadText.style.display = 'none';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>