<?php
session_start();
// Ajustamos rutas asumiendo que el archivo está en views/pages/
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros - Adopción Responsable</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .about-header {
            text-align: center;
            padding: 4rem 2rem;
            background: linear-gradient(rgba(26, 32, 44, 0.8), rgba(26, 32, 44, 0.9)), url('../../assets/images/banner1.jpg');
            background-size: cover;
            background-position: center;
            border-radius: 0 0 20px 20px;
            margin-bottom: 3rem;
        }
        .mission-vision {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }
        .text-card {
            background: rgba(45, 55, 72, 0.8);
            padding: 2rem;
            border-radius: 15px;
            border: 1px solid var(--primary-light);
        }
        .upea-badge {
            display: inline-block;
            background: #B91C1C; /* Rojo UPEA aproximado */
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .mission-vision { grid-template-columns: 1fr; }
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
                    <li><a href="about.php" style="color: var(--accent-color);">Nosotros</a></li>
                    <li><a href="contact.php">Contacto</a></li>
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

    <div class="about-header">
        <span class="upea-badge">Universidad Pública de El Alto</span>
        <h1 style="font-size: 3rem; margin-bottom: 1rem; color: white;">Nuestra Historia</h1>
        <p style="font-size: 1.2rem; color: var(--text-light); max-width: 700px; margin: 0 auto;">
            Tecnología y corazón unidos por el bienestar animal en la ciudad de El Alto.
        </p>
    </div>

    <main class="main-container">
        <section style="text-align: center; margin-bottom: 4rem;">
            <h2 style="color: var(--primary-light); margin-bottom: 1.5rem;">¿Quiénes Somos?</h2>
            <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text-light); max-width: 800px; margin: 0 auto;">
                Somos un grupo de estudiantes comprometidos de la carrera de <strong>Ingeniería de Sistemas</strong> de la Universidad Pública de El Alto (UPEA). 
                <br><br>
                Este proyecto nace como una respuesta tecnológica a una problemática social real: el abandono animal. Utilizando nuestros conocimientos en desarrollo web, buscamos crear un puente digital seguro y eficiente entre las mascotas que necesitan un hogar y las familias dispuestas a darles amor.
            </p>
        </section>

        <div class="mission-vision">
            <div class="text-card">
                <h3 style="color: var(--accent-color); margin-bottom: 1rem;">🎯 Nuestra Misión</h3>
                <p style="color: var(--text-light);">
                    Facilitar el proceso de adopción de mascotas en la ciudad de El Alto a través de una plataforma intuitiva, transparente y segura, promoviendo la tenencia responsable y reduciendo el índice de animales en situación de calle.
                </p>
            </div>
            <div class="text-card">
                <h3 style="color: var(--accent-color); margin-bottom: 1rem;">👁️ Nuestra Visión</h3>
                <p style="color: var(--text-light);">
                    Ser la plataforma referente de adopción animal en Bolivia, demostrando que la tecnología desarrollada en la UPEA puede transformar vidas y construir una sociedad más consciente y empática con los animales.
                </p>
            </div>
        </div>

        <section style="text-align: center;">
            <h2 style="color: var(--primary-light); margin-bottom: 2rem;">Nuestros Valores</h2>
            <div style="display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap;">
                <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 10px; width: 200px;">
                    <span style="font-size: 2rem;">❤️</span>
                    <h4 style="margin-top: 0.5rem;">Empatía</h4>
                </div>
                <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 10px; width: 200px;">
                    <span style="font-size: 2rem;">🛡️</span>
                    <h4 style="margin-top: 0.5rem;">Responsabilidad</h4>
                </div>
                <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 10px; width: 200px;">
                    <span style="font-size: 2rem;">💡</span>
                    <h4 style="margin-top: 0.5rem;">Innovación</h4>
                </div>
            </div>
        </section>
    </main>

    <footer style="text-align: center; padding: 2rem; margin-top: 3rem; border-top: 1px solid var(--primary-light);">
        <p>&copy; 2025 Adopción Responsable - UPEA Ingeniería de Sistemas</p>
    </footer>
</body>
</html>