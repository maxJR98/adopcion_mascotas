// --- CARRUSEL AUTOMÁTICO ---
let slideIndex = 0;
const slides = document.querySelectorAll('.carousel-slide');

function mostrarSlides() {
    // Si no hay diapositivas (por ejemplo en otras páginas), no hacemos nada
    if (slides.length === 0) return;

    // 1. Quitar la clase 'active' de todas las diapositivas
    slides.forEach(slide => slide.classList.remove('active'));
    
    // 2. Aumentar el índice
    slideIndex++;
    
    // 3. Si llegamos al final, volver al principio
    if (slideIndex > slides.length) { 
        slideIndex = 1; 
    }
    
    // 4. Agregar la clase 'active' a la diapositiva actual
    slides[slideIndex - 1].classList.add('active');
    
    // 5. Repetir la función cada 4 segundos (4000 milisegundos)
    setTimeout(mostrarSlides, 4000); 
}

// Iniciar el carrusel cuando la página termine de cargar
document.addEventListener('DOMContentLoaded', mostrarSlides);