// ==========================================================
// 1. Lógica de Navegación del Dashboard (Mostrar/Ocultar Secciones)
// ==========================================================

document.addEventListener('DOMContentLoaded', () => {
    // 1.1 Obtener todos los enlaces de la barra lateral y las secciones del dashboard
    const navLinks = document.querySelectorAll('.sidebar a');
    const sections = document.querySelectorAll('.dashboard-section');

    /**
     * Función para ocultar todas las secciones excepto la activa.
     * @param {string} targetId - El ID de la sección que debe mostrarse (ej: 'perfil').
     */
    function showSection(targetId) {
        // Oculta todas las secciones
        sections.forEach(section => {
            section.style.display = 'none';
        });

        // Muestra la sección objetivo
        const targetSection = document.querySelector(targetId);
        if (targetSection) {
            targetSection.style.display = 'block';
        }

        // Actualiza el estado activo en la barra lateral
        navLinks.forEach(link => {
            link.classList.remove('active');
        });
        document.querySelector(`.sidebar a[href="${targetId}"]`).classList.add('active');
    }

    // 1.2 Añadir un 'event listener' a cada enlace de navegación
    navLinks.forEach(link => {
        link.addEventListener('click', function(event) {
            event.preventDefault(); // Previene el salto de página por defecto del enlace

            const targetId = this.getAttribute('href'); // Obtiene el #id (ej: #perfil)
            showSection(targetId);
        });
    });

    // 1.3 Mostrar la sección de Perfil por defecto al cargar la página
    // Esto asegura que la página no esté vacía al inicio
    showSection('#perfil'); 


    // ==========================================================
    // 2. Lógica de Funcionalidad: Marcar Tareas de Ejercicio como Completadas
    // (Ejemplo de interactividad)
    // ==========================================================
    
    const exerciseItems = document.querySelectorAll('.exercise-item');

    exerciseItems.forEach(item => {
        item.addEventListener('click', function() {
            // Alterna la clase 'completed' (se define en CSS)
            this.classList.toggle('completed');

            // Muestra un mensaje simple para simular el progreso
            const day = this.querySelector('span').textContent;
            if (this.classList.contains('completed')) {
                console.log(`✅ ¡Tarea del ${day} completada!`);
            } else {
                console.log(`❌ Tarea del ${day} desmarcada.`);
            }
        });
    });

});