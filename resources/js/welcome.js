// resources/js/welcome.js

// Slider de funcionalidades
class WelcomeSlider {
    constructor() {
        this.currentSlide = 0;
        this.totalSlides = 4;
        this.sliderContainer = document.getElementById('sliderContainer');
        this.indicators = document.querySelectorAll('.slider-indicator');
        this.prevBtn = document.getElementById('prevSlide');
        this.nextBtn = document.getElementById('nextSlide');
        this.slideInterval = null;
        
        this.init();
    }
    
    init() {
        // Event listeners
        this.prevBtn?.addEventListener('click', () => this.prev());
        this.nextBtn?.addEventListener('click', () => this.next());
        
        // Indicadores
        this.indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => this.goToSlide(index));
        });
        
        // Auto-play
        this.startAutoPlay();
        
        // Pausar ao interagir
        this.sliderContainer?.addEventListener('mouseenter', () => {
            this.stopAutoPlay();
        });
        
        this.sliderContainer?.addEventListener('mouseleave', () => {
            this.startAutoPlay();
        });
        
        // Inicializar
        this.update();
    }
    
    update() {
        if (!this.sliderContainer) return;
        
        // Mover slider
        this.sliderContainer.style.transform = `translateX(-${this.currentSlide * 100}%)`;
        
        // Atualizar indicadores
        this.indicators.forEach((indicator, index) => {
            if (index === this.currentSlide) {
                indicator.classList.add('active');
            } else {
                indicator.classList.remove('active');
            }
        });
    }
    
    next() {
        this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
        this.update();
    }
    
    prev() {
        this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
        this.update();
    }
    
    goToSlide(index) {
        this.currentSlide = index;
        this.update();
    }
    
    startAutoPlay() {
        this.stopAutoPlay(); // Limpar intervalo anterior
        this.slideInterval = setInterval(() => this.next(), 6000);
    }
    
    stopAutoPlay() {
        if (this.slideInterval) {
            clearInterval(this.slideInterval);
            this.slideInterval = null;
        }
    }
}

// Inicializar quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', () => {
    new WelcomeSlider();
});