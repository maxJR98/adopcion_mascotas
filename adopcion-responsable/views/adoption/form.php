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
if(isset($_GET['pet_id'])) {
    $mascota = $petModel->getPetById($_GET['pet_id']);
}

if(!$mascota || $mascota['estado'] != 'disponible') {
    header("Location: ../pets/list.php");
    exit;
}

if($_POST) {
    // Procesar formulario de adopción
    require_once '../../controllers/AdoptionController.php';
    $adoptionController = new AdoptionController();
    $result = $adoptionController->createAdoption($_POST, $_SESSION['user_id']);
    
    if($result['success']) {
        // CORRECCIÓN AQUÍ: Usamos 'id' en lugar de 'adoption_id' para que coincida con contract.php
        header("Location: contract.php?id=" . $result['adoption_id']);
        exit;
    } else {
        $error = $result['message'];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Adopción - Adopción Responsable</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .adoption-form-container { max-width: 800px; margin: 0 auto; }
        .form-section {
            background: rgba(45, 55, 72, 0.9); padding: 2rem;
            border-radius: 15px; border: 1px solid var(--primary-light); margin-bottom: 2rem;
        }
        .pet-summary {
            display: flex; gap: 1.5rem; align-items: center;
            background: rgba(26, 32, 44, 0.8); padding: 1.5rem;
            border-radius: 10px; margin-bottom: 2rem;
        }
        .pet-summary img {
            width: 100px; height: 100px; border-radius: 10px; object-fit: cover;
            border: 2px solid var(--accent-color);
        }
        .commitment-item {
            display: flex; align-items: center; gap: 1rem; padding: 1rem;
            background: rgba(26, 32, 44, 0.6); border-radius: 8px;
            margin-bottom: 1rem; border: 1px solid var(--primary-light);
        }
        .commitment-item input[type="checkbox"] { width: 20px; height: 20px; }
        .error-message {
            background: rgba(229, 62, 62, 0.2); color: #FC8181; border: 1px solid #FC8181;
            padding: 1rem; border-radius: 5px; margin-bottom: 2rem; text-align: center;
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
                    <li><a href="my_adoptions.php">Mis Adopciones</a></li>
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
        <div class="adoption-form-container">
            <div class="pet-summary">
                <?php 
                    // --- LÓGICA DE FOTO ---
                    $carpetaProyecto = '/adopcion-responsable'; 
                    $rutaImagen = $carpetaProyecto . '/assets/images/default-pet.jpg';
                    
                    if (!empty($mascota['foto_principal']) && $mascota['foto_principal'] != 'default-pet.jpg') {
                        $rutaImagen = $carpetaProyecto . "/uploads/pets/" . $mascota['foto_principal'];
                    }
                ?>
                <img src="<?php echo $rutaImagen; ?>" alt="<?php echo $mascota['nombre']; ?>">
                
                <div>
                    <h2 style="color: var(--primary-light); margin-bottom: 0.5rem;">Adoptando a <?php echo $mascota['nombre']; ?></h2>
                    <p style="color: var(--text-light);"><?php echo ucfirst($mascota['tipo']); ?> • <?php echo $mascota['sexo']; ?> • <?php echo $mascota['edad']; ?> años</p>
                </div>
            </div>

            <?php if(isset($error)): ?>
                <div class="error-message">⚠️ <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="pet_id" value="<?php echo $mascota['id_mascota']; ?>">
                
                <div class="form-section">
                    <h2 style="color: var(--accent-color); margin-bottom: 1.5rem;">👤 Información Personal</h2>
                    
                    <div class="form-group">
                        <label for="motivo_adopcion">¿Por qué quieres adoptar a <?php echo $mascota['nombre']; ?>?</label>
                        <textarea id="motivo_adopcion" name="motivo_adopcion" rows="4" required placeholder="Cuéntanos tu motivación para adoptar..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="experiencia_mascotas">¿Has tenido mascotas antes?</label>
                        <textarea id="experiencia_mascotas" name="experiencia_mascotas" rows="3" placeholder="Describe tu experiencia previa con mascotas..."></textarea>
                    </div>
                </div>

                <div class="form-section">
                    <h2 style="color: var(--accent-color); margin-bottom: 1.5rem;">🤝 Compromisos de Adopción Responsable</h2>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">Para garantizar el bienestar de <?php echo $mascota['nombre']; ?>, debes comprometerte con lo siguiente:</p>
                    
                    <div class="commitment-item">
                        <input type="checkbox" id="compromiso_esterilizacion" name="compromiso_esterilizacion" value="1" required>
                        <label for="compromiso_esterilizacion" style="color: var(--text-lighter);">
                            <strong>Esterilización:</strong> Me comprometo a esterilizar a la mascota si no lo está.
                        </label>
                    </div>
                    
                    <div class="commitment-item">
                        <input type="checkbox" id="compromiso_vacunacion" name="compromiso_vacunacion" value="1" required>
                        <label for="compromiso_vacunacion" style="color: var(--text-lighter);">
                            <strong>Vacunación:</strong> Me comprometo a mantener al día todas las vacunas.
                        </label>
                    </div>
                    
                    <div class="commitment-item">
                        <input type="checkbox" id="compromiso_cuidado" name="compromiso_cuidado" value="1" required>
                        <label for="compromiso_cuidado" style="color: var(--text-lighter);">
                            <strong>Cuidado Integral:</strong> Proporcionaré alimentación adecuada, vivienda y amor.
                        </label>
                    </div>
                    
                    <div class="commitment-item">
                        <input type="checkbox" id="compromiso_seguimiento" name="compromiso_seguimiento" value="1" required>
                        <label for="compromiso_seguimiento" style="color: var(--text-lighter);">
                            <strong>Seguimiento:</strong> Acepto participar en el programa de seguimiento.
                        </label>
                    </div>
                </div>

                <div class="form-section" style="text-align: center;">
                    <h3 style="color: var(--primary-light); margin-bottom: 1rem;">¿Estás listo para cambiar una vida?</h3>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">
                        Al enviar este formulario, aceptas todos los compromisos.
                    </p>
                    <button type="submit" class="btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">
                        🏡 Confirmar Solicitud de Adopción
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>