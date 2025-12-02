<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adopción Responsable - Inicio</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="nav-container">
            <div class="logo">
                <a href="index.php">🐾 Adopción Responsable</a>
            </div>
            <nav>
                <ul class="nav-menu">
                    <li><a href="views/pages/about.php">Nosotros</a></li>
                    <li><a href="#features">Proceso</a></li>
                    <li><a href="#stats">Estadísticas</a></li>
                    <li><a href="views/pages/contact.php">Contacto</a></li>
                </ul>
            </nav>
            <div class="user-menu">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <span style="color: var(--accent-color);">¡Hola, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
                    <a href="views/pets/list.php" class="btn-secondary">Ver Mascotas</a>
                    <a href="views/auth/logout.php" class="btn-primary">Cerrar Sesión</a>
                <?php else: ?>
                    <a href="views/auth/login.php" class="btn-secondary">Iniciar Sesión</a>
                    <a href="views/auth/register.php" class="btn-primary">Registrarse</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main>
        <div class="hero-carousel-container">
            
            <div class="carousel-slide fade active">
                <img src="https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1920&q=80" alt="Perro Adopción">
                <div class="overlay"></div>
            </div>
            
            <div class="carousel-slide fade">
                <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1920&q=80" alt="Perro Feliz">
                <div class="overlay"></div>
            </div>
            
            <div class="carousel-slide fade">
                <img src="https://images.unsplash.com/photo-1535930749574-1399327ce78f?auto=format&fit=crop&w=1920&q=80" alt="Mascota Tierna">
                <div class="overlay"></div>
            </div>

            <div class="hero-content-overlay">
                <h1>Encuentra a tu compañero perfecto</h1>
                <p>Adopta responsablemente y cambia una vida para siempre. Juntos construyamos un futuro mejor para las mascotas de El Alto.</p>
                
                <div class="hero-buttons">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="views/pets/list.php" class="btn-primary" style="padding: 15px 30px; font-size: 1.1rem;">🐕 Ver Mascotas</a>
                        <a href="views/pets/publish.php" class="btn-secondary" style="padding: 15px 30px; font-size: 1.1rem;">📝 Publicar Mascota</a>
                    <?php else: ?>
                        <a href="views/auth/register.php" class="btn-primary" style="padding: 15px 30px; font-size: 1.1rem;">🚀 Comenzar Ahora</a>
                        <a href="views/auth/login.php" class="btn-secondary" style="padding: 15px 30px; font-size: 1.1rem;">🔐 Ingresar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="main-container">
            <section id="features" class="features-section">
                <h2>💫 Nuestro Proceso de Adopción Responsable</h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <h3>📋 Formulario Responsable</h3>
                        <p>Completa nuestro formulario detallado con compromisos reales de cuidado y bienestar animal</p>
                    </div>
                    <div class="feature-card">
                        <h3>📝 Contrato Formal</h3>
                        <p>Firma un contrato legal que garantice los derechos y cuidados de tu nueva mascota</p>
                    </div>
                    <div class="feature-card">
                        <h3>📸 Seguimiento Activo</h3>
                        <p>Seguimiento semanal con fotos y visitas mensuales para asegurar el bienestar continuo</p>
                    </div>
                    <div class="feature-card">
                        <h3>🎓 Educación Continua</h3>
                        <p>Recursos, consejos y apoyo constante para el cuidado responsable de tu compañero</p>
                    </div>
                </div>
            </section>

            <section id="stats" class="stats-section">
                <h2 style="color: var(--primary-light); margin-bottom: 3rem;">📊 Nuestro Impacto</h2>
                <div class="stats-grid">
                    <div class="stat-item">
                        <span class="stat-number">127</span>
                        <span class="stat-label">Mascotas Adoptadas</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">89</span>
                        <span class="stat-label">Familias Felices</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">98%</span>
                        <span class="stat-label">Éxito en Adopciones</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">45</span>
                        <span class="stat-label">Voluntarios Activos</span>
                    </div>
                </div>
            </section>

            <section class="cta-section">
                <div class="cta-content">
                    <h2>¿Listo para cambiar una vida?</h2>
                    <p style="font-size: 1.2rem; margin-bottom: 2rem; color: var(--text-lighter);">
                        Únete a nuestra comunidad y sé parte del cambio. Cada adopción responsable hace la diferencia.
                    </p>
                    <?php if(!isset($_SESSION['user_id'])): ?>
                        <a href="views/auth/register.php" class="btn-primary" style="padding: 15px 40px; font-size: 1.2rem;">🎯 Comenzar Mi Aventura</a>
                    <?php else: ?>
                        <a href="views/pets/list.php" class="btn-primary" style="padding: 15px 40px; font-size: 1.2rem;">🐾 Ver Mascotas Disponibles</a>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p style="color: var(--primary-light); font-size: 1.1rem;">&copy; 2025 Adopción Responsable - El Alto, Bolivia</p>
            <p style="color: var(--text-light); margin-top: 0.5rem;">💝 Hecho con amor para las mascotas de nuestra Carrera Ingenieria de sistemas </p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>