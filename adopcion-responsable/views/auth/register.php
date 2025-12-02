<?php
require_once '../../controllers/AuthController.php';
$authController = new AuthController();
$error = $authController->register();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - Adopción Responsable</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-form">
            <div class="logo">
                <h1>🐾 Únete a Nosotros</h1>
                <p style="color: var(--text-light); margin-top: 0.5rem;">Crea tu cuenta y comienza a cambiar vidas</p>
            </div>
            
            <?php if($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="nombre">Nombre Completo:</label>
                    <input type="text" id="nombre" name="nombre" required placeholder="Tu nombre completo">
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required placeholder="tu@email.com">
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required placeholder="Mínimo 6 caracteres">
                </div>
                
                <div class="form-group">
                    <label for="telefono">Teléfono:</label>
                    <input type="tel" id="telefono" name="telefono" placeholder="+591 12345678">
                </div>
                
                <div class="form-group">
                    <label for="direccion">Dirección:</label>
                    <textarea id="direccion" name="direccion" rows="3" placeholder="Tu dirección en El Alto"></textarea>
                </div>
                
                <button type="submit" class="btn-primary">Crear Cuenta</button>
            </form>
            
            <div class="auth-links">
                <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
                <a href="../../index.php" class="btn-secondary">← Volver al Inicio</a>
            </div>
        </div>
    </div>
</body>
</html>