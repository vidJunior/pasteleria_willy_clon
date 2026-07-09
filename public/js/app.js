/**
 * Lógica del Cliente - Pastelería Willy
 */
document.addEventListener('DOMContentLoaded', () => {
    // Menu Móvil Toggle
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            // Animación simple de desvanecimiento
            if (!mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('animate-fade-in');
            }
        });
    }

    // Auto-envío de filtros de catálogo al cambiar selecciones
    const filterForm = document.getElementById('filter-form');
    if (filterForm) {
        const autoSubmitElements = filterForm.querySelectorAll('.auto-submit');
        autoSubmitElements.forEach(element => {
            element.addEventListener('change', () => {
                filterForm.submit();
            });
        });
    }

    // Galería de imágenes interactiva en el detalle del producto
    const mainImage = document.getElementById('main-product-image');
    const thumbs = document.querySelectorAll('.gallery-thumb');
    if (mainImage && thumbs.length > 0) {
        thumbs.forEach(thumb => {
            thumb.addEventListener('click', () => {
                mainImage.src = thumb.dataset.src || thumb.src;
                // Resalta la miniatura activa
                thumbs.forEach(t => t.classList.remove('border-[#FFD600]', 'ring-2', 'ring-yellow-400'));
                thumb.classList.add('border-[#FFD600]', 'ring-2', 'ring-yellow-400');
            });
        });
    }

    // Alertas de confirmación visuales que se desvanecen solas después de 4 segundos
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(msg => {
        setTimeout(() => {
            msg.style.transition = 'opacity 0.5s ease';
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500);
        }, 4000);
    });
});
