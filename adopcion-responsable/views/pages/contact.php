<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Adopción Responsable</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 2rem;
            margin-top: 2rem;
        }
        .info-card {
            background: rgba(45, 55, 72, 0.9);
            padding: 2rem;
            border-radius: 15px;
            border: 1px solid var(--primary-light);
        }
        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .info-icon {
            background: var(--primary-color);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 1.2rem;
        }
        .map-container {
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid var(--primary-light);
            height: 100%;
            min-height: 400px;
        }
        iframe { width: 100%; height: 100%; border: 0; }
        
        @media (max-width: 768px) {
            .contact-grid { grid-template-columns: 1fr; }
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
                    <li><a href="about.php">Nosotros</a></li>
                    <li><a href="contact.php" style="color: var(--accent-color);">Contacto</a></li>
                    <li><a href="../pets/list.php">Mascotas</a></li>
                </ul>
            </nav>
            <div class="user-menu">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <span style="color: var(--accent-color);">Hola, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <a href="../auth/logout.php" class="btn-primary">Salir</a>
                <?php else: ?>
                    <a href="../auth/login.php" class="btn-secondary">Ingresar</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="main-container">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h1 style="color: var(--primary-light);">Contáctanos</h1>
            <p style="color: var(--text-light);">Estamos aquí para ayudarte en el proceso de adopción o recibir tus sugerencias.</p>
        </div>

        <div class="contact-grid">
            <div class="info-card">
                <h3 style="color: var(--accent-color); margin-bottom: 2rem;">Información de Contacto</h3>
                
                <div class="info-item">
                    <div class="info-icon">📍</div>
                    <div>
                        <h4 style="margin-bottom: 0.5rem;">Ubicación</h4>
                        <p style="color: var(--text-light); font-size: 0.95rem;">
                            Universidad Pública de El Alto (UPEA)<br>
                            Av. Sucre A s/n, Villa Esperanza<br>
                            El Alto, Bolivia
                        </p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">📧</div>
                    <div>
                        <h4 style="margin-bottom: 0.5rem;">Correo Electrónico</h4>
                        <p style="color: var(--text-light);">
                            <a href="mailto:estefaniamarazav@gmail.com" style="color: var(--accent-color); text-decoration: none;">
                                estefaniamarazav@gmail.com
                            </a>
                        </p>
                        <p style="color: var(--text-light); font-size: 0.9rem; margin-top: 5px;">Soporte Técnico y Consultas</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">🕒</div>
                    <div>
                        <h4 style="margin-bottom: 0.5rem;">Horario de Atención</h4>
                        <p style="color: var(--text-light);">Lunes a Viernes<br>09:00 AM - 17:00 PM</p>
                    </div>
                </div>

                <div style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1);">
                    <p style="font-size: 0.9rem; color: var(--text-lighter); text-align: center;">
                        "Hasta que no hayas amado a un animal, una parte de tu alma permanecerá dormida."
                    </p>
                </div>
            </div>

            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3826.664235332676!2d-68.1947660253457!3d-16.492722039247656!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x915edf0a04f5a40b%3A0x6275d2787c262d0a!2sUniversidad%20Publica%20de%20El%20Alto!5e0!3m2!1ses!2sbo!4v1701485000000!5m2!1ses!2sbo" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </main>

    <footer style="text-align: center; padding: 2rem; margin-top: 3rem; border-top: 1px solid var(--primary-light);">
        <p>&copy; 2025 Adopción Responsable - UPEA</p>
    </footer>
</body>
</html>