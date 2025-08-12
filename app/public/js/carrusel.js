document.addEventListener('DOMContentLoaded', () => {
    const carrusel = document.getElementById('carrusel');
    const scrollLeftBtn = document.getElementById('scrollLeftBtn');
    const scrollRightBtn = document.getElementById('scrollRightBtn');
    let isScrolling = false;

    // Custom smooth scroll function with natural stopping (como en el código React)
    const smoothScrollTo = (element, distance, duration = 1200) => {
        const startScrollLeft = element.scrollLeft;
        const startTime = performance.now();

        isScrolling = true;

        const animateScroll = (currentTime) => {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // Smooth easing function - ease out cubic (igual que en React)
            const easeOutCubic = (t) => {
                return 1 - Math.pow(1 - t, 3);
            };

            const easedProgress = easeOutCubic(progress);
            const currentScrollLeft = startScrollLeft + (distance * easedProgress);
            
            element.scrollLeft = currentScrollLeft;

            if (progress < 1) {
                requestAnimationFrame(animateScroll);
            } else {
                isScrolling = false;
                updateButtons();
            }
        };

        requestAnimationFrame(animateScroll);
    };

    const updateButtons = () => {
        const scrollLeft = carrusel.scrollLeft;
        const scrollWidth = carrusel.scrollWidth;
        const clientWidth = carrusel.clientWidth;
        
        const canScrollLeft = scrollLeft > 5;
        const canScrollRight = scrollLeft < scrollWidth - clientWidth - 5;
        
        // Actualizar botón izquierdo
        scrollLeftBtn.style.opacity = canScrollLeft && !isScrolling ? '1' : '0.4';
        scrollLeftBtn.style.cursor = canScrollLeft && !isScrolling ? 'pointer' : 'not-allowed';
        
        // Actualizar botón derecho
        scrollRightBtn.style.opacity = canScrollRight && !isScrolling ? '1' : '0.4';
        scrollRightBtn.style.cursor = canScrollRight && !isScrolling ? 'pointer' : 'not-allowed';
    };

    // Event listeners para los botones (distancia fija como en React)
    scrollLeftBtn.addEventListener('click', () => {
        if (carrusel.scrollLeft > 5 && !isScrolling) {
            // Fixed scroll distance - 400px to the left
            const scrollDistance = -400;
            smoothScrollTo(carrusel, scrollDistance, 1000);
        }
    });

    scrollRightBtn.addEventListener('click', () => {
        const canScrollRight = carrusel.scrollLeft < (carrusel.scrollWidth - carrusel.clientWidth - 5);
        if (canScrollRight && !isScrolling) {
            // Fixed scroll distance - 400px to the right
            const scrollDistance = 400;
            smoothScrollTo(carrusel, scrollDistance, 1000);
        }
    });

    // Actualizar botones al hacer scroll manual
    carrusel.addEventListener('scroll', () => {
        if (!isScrolling) {
            updateButtons();
        }
    }, { passive: true });

    // Scroll con arrastre del mouse con inercia suave
    let isDown = false;
    let startX;
    let scrollLeftStart;
    let lastMoveTime = 0;
    let velocity = 0;
    let dragMomentum = 0;
    let isDragDecelerating = false;
    
    const applyDragMomentum = () => {
        if (Math.abs(dragMomentum) < 0.1) {
            dragMomentum = 0;
            isDragDecelerating = false;
            return;
        }
        
        carrusel.scrollLeft += dragMomentum;
        dragMomentum *= 0.95; // Deceleración más suave como en el ejemplo
        
        if (isDragDecelerating) {
            requestAnimationFrame(applyDragMomentum);
        }
        
        updateButtons();
    };
    
    carrusel.addEventListener('mousedown', (e) => {
        isDown = true;
        carrusel.style.cursor = 'grabbing';
        startX = e.pageX - carrusel.offsetLeft;
        scrollLeftStart = carrusel.scrollLeft;
        lastMoveTime = Date.now();
        velocity = 0;
        
        dragMomentum = 0;
        isDragDecelerating = false;
    });
    
    carrusel.addEventListener('mouseleave', () => {
        if (isDown) {
            dragMomentum = velocity * 6;
            if (Math.abs(dragMomentum) > 0.5) {
                isDragDecelerating = true;
                applyDragMomentum();
            }
        }
        isDown = false;
        carrusel.style.cursor = 'grab';
    });
    
    carrusel.addEventListener('mouseup', () => {
        if (isDown) {
            dragMomentum = velocity * 6;
            if (Math.abs(dragMomentum) > 0.5) {
                isDragDecelerating = true;
                applyDragMomentum();
            }
        }
        isDown = false;
        carrusel.style.cursor = 'grab';
    });
    
    carrusel.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        
        const x = e.pageX - carrusel.offsetLeft;
        const walk = (x - startX) * 1.2;
        const newScrollLeft = scrollLeftStart - walk;
        
        const currentTime = Date.now();
        const deltaTime = currentTime - lastMoveTime;
        const deltaScroll = newScrollLeft - carrusel.scrollLeft;
        
        if (deltaTime > 0) {
            velocity = deltaScroll / deltaTime;
        }
        
        carrusel.scrollLeft = newScrollLeft;
        lastMoveTime = currentTime;
        
        updateButtons();
    });
    
    // Configuración inicial
    carrusel.style.cursor = 'grab';
    updateButtons(); // Initial check
});