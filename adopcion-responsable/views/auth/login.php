<?php
require_once '../../controllers/AuthController.php';
$authController = new AuthController();
$error = $authController->login();

// Verificar si viene de registro exitoso
$registered = isset($_GET['registered']) ? $_GET['registered'] : false;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Adopción Responsable</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-form">
            <div class="logo">
                <h1>🐾 Adopción Responsable</h1>
                <p style="color: var(--text-light); margin-top: 0.5rem;">Ingresa a tu cuenta</p>
            </div>
            
            <?php if($registered): ?>
                <div class="success-message">
                    ✅ ¡Registro exitoso! Ahora puedes iniciar sesión.
                </div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required placeholder="tu@email.com">
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required placeholder="Tu contraseña">
                </div>
                
                <button type="submit" class="btn-primary">Iniciar Sesión</button>
            </form>
            
            <div class="auth-links">
                <p>¿No tienes cuenta? <a href="register.php">Regístrate aquí</a></p>
                <a href="../../index.php" class="btn-secondary">← Volver al Inicio</a>
            </div>
        </div>
    </div>
</body>
</html>