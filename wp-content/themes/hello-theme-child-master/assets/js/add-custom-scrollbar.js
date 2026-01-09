document.addEventListener('DOMContentLoaded', function () {
    function addScrollbarToCarousels() {
        // Target only Elementor carousels
        const carousels = document.querySelectorAll('.elementor-carousel .swiper, .elementor-image-carousel .swiper');
        
        carousels.forEach((container, index) => {
            if (container.classList.contains('scrollbar-initialized')) return;
            
            // Add scrollbar container if missing
            if (!container.querySelector('.swiper-scrollbar')) {
                const scrollbar = document.createElement('div');
                scrollbar.className = 'swiper-scrollbar';
                container.appendChild(scrollbar);
            }
            
            const oldSwiper = container.swiper;
            if (oldSwiper) {
                // Store original parameters
                const originalParams = { ...oldSwiper.originalParams };
                
                // Destroy old instance
                oldSwiper.destroy(true, true);
                
                // Reinitialize with original settings + scrollbar
                const newSwiper = new Swiper(container, {
                    ...originalParams,
                    scrollbar: {
                        el: container.querySelector('.swiper-scrollbar'),
                        draggable: true,
                        hide: false,
                    },
                });
                
                console.log(`✅ Scrollbar added to Elementor carousel ${index + 1}`);
                container.classList.add('scrollbar-initialized');
            }
        });
    }
    
    // Execute the function
    addScrollbarToCarousels();
    setTimeout(addScrollbarToCarousels, 1000);
    
    // Hook into Elementor's initialization
    if (typeof elementorFrontend !== 'undefined') {
        elementorFrontend.hooks.addAction('frontend/element_ready/global', () => {
            setTimeout(addScrollbarToCarousels, 200);
        });
    }
});