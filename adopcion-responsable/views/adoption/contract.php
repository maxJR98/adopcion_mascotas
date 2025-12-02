<?php
session_start();
require_once '../../config/database.php';
require_once '../../models/AdoptionModel.php';

// Verificar login
if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Obtener ID de la adopción
$adoption_id = isset($_GET['id']) ? $_GET['id'] : null;

if(!$adoption_id) {
    echo "Error: Falta el ID de adopción.";
    exit;
}

$database = new Database();
$db = $database->getConnection();
$adoptionModel = new AdoptionModel($db);

// Obtener datos completos de la adopción (incluye datos de mascota y usuario)
$adopcion = $adoptionModel->getAdoptionById($adoption_id);

if(!$adopcion) {
    echo "Error: Adopción no encontrada.";
    exit;
}

// --- LÓGICA DE FOTO PARA EL CONTRATO ---
$carpetaProyecto = '/adopcion-responsable'; // <--- VERIFICA ESTO
$rutaImagen = $carpetaProyecto . '/assets/images/default-pet.jpg';

if (!empty($adopcion['foto_principal']) && $adopcion['foto_principal'] != 'default-pet.jpg') {
    $rutaImagen = $carpetaProyecto . "/uploads/pets/" . $adopcion['foto_principal'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contrato de Adopción - <?php echo $adopcion['nombre_mascota']; ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #2d3748; /* Fondo oscuro de la web */
            margin: 0;
            padding: 40px;
            color: #333;
        }
        .contract-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #6B46C1;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .pet-photo-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .pet-photo {
            width: 150px;
            height: 150px;
            border-radius: 10px;
            object-fit: cover;
            border: 3px solid #6B46C1;
        }
        h1 { color: #6B46C1; margin: 0; font-size: 24px; }
        h2 { color: #6B46C1; font-size: 18px; margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 5px;}
        .section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #6B46C1;
        }
        .row { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .label { font-weight: bold; color: #555; }
        
        .commitments p { margin: 5px 0; }
        
        .signatures {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
        }
        .sign-box {
            width: 45%;
            text-align: center;
            border-top: 1px solid #333;
            padding-top: 10px;
        }
        .btn-print {
            display: block;
            width: 200px;
            margin: 20px auto 0;
            padding: 10px;
            background: #6B46C1;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        @media print {
            body { background: white; padding: 0; }
            .contract-container { box-shadow: none; padding: 20px; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="contract-container">
        <div class="pet-photo-container">
            <img src="<?php echo $rutaImagen; ?>" alt="<?php echo $adopcion['nombre_mascota']; ?>" class="pet-photo">
        </div>

        <div class="header">
            <h1>CONTRATO DE ADOPCIÓN RESPONSABLE</h1>
            <p style="color: #666; margin-top: 5px;">Sistema de Adopción - El Alto, Bolivia</p>
            <p style="font-size: 14px;">Fecha: <?php echo date('d/m/Y'); ?></p>
        </div>

        <div class="section">
            <h2>🐕 DATOS DE LA MASCOTA</h2>
            <div class="row">
                <span><span class="label">Nombre:</span> <?php echo $adopcion['nombre_mascota']; ?></span>
                <span><span class="label">ID Adopción:</span> #<?php echo str_pad($adopcion['id_adopcion'], 6, "0", STR_PAD_LEFT); ?></span>
            </div>
            <div class="row">
                <span><span class="label">Especie:</span> <?php echo ucfirst($adopcion['tipo']); ?></span>
                <span><span class="label">Estado:</span> <?php echo ucfirst($adopcion['estado']); ?></span>
            </div>
            <div>
                <span class="label">Fecha de Solicitud:</span> <?php echo date('d/m/Y H:i', strtotime($adopcion['fecha_adopcion'])); ?>
            </div>
        </div>

        <div class="section">
            <h2>👤 DATOS DEL ADOPTANTE</h2>
            <div class="row">
                <span><span class="label">Nombre Completo:</span> <?php echo $adopcion['nombre_adoptante']; ?></span>
                <span><span class="label">Teléfono:</span> <?php echo $adopcion['telefono'] ? $adopcion['telefono'] : 'No registrado'; ?></span>
            </div>
            <div>
                <span class="label">Email:</span> <?php echo $adopcion['email']; ?>
            </div>
        </div>

        <div class="section">
            <h2>📝 COMPROMISOS ASUMIDOS</h2>
            <div class="commitments">
                <p><?php echo $adopcion['compromiso_esterilizacion'] ? '✅ Se compromete a esterilizar a la mascota.' : '❌ No se especificó compromiso de esterilización.'; ?></p>
                <p><?php echo $adopcion['compromiso_vacunacion'] ? '✅ Se compromete a mantener las vacunas al día.' : '❌ No se especificó compromiso de vacunación.'; ?></p>
                <p><?php echo $adopcion['compromiso_cuidado'] ? '✅ Se compromete a brindar alimentación y cuidados adecuados.' : '❌ No se especificó compromiso de cuidado.'; ?></p>
            </div>
            <div style="margin-top: 15px;">
                <span class="label">Motivo de Adopción:</span>
                <p style="background: #fff; padding: 10px; border: 1px dashed #ccc; margin-top: 5px;">
                    "<?php echo $adopcion['motivo_adopcion']; ?>"
                </p>
            </div>
        </div>

        <div class="signatures">
            <div class="sign-box">
                <p><strong>Firma del Adoptante</strong></p>
                <p><?php echo $adopcion['nombre_adoptante']; ?></p>
            </div>
            <div class="sign-box">
                <p><strong>Firma del Responsable</strong></p>
                <p>Adopción Responsable</p>
            </div>
        </div>
        
        <a href="javascript:window.print()" class="btn-print">🖨️ Imprimir Contrato</a>
        <br>
        <div style="text-align: center;">
            <a href="my_adoptions.php" style="color: #6B46C1; text-decoration: none;">← Volver a Mis Adopciones</a>
        </div>
    </div>

</body>
</html>