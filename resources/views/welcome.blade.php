<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Gerenciador de Documentos DOM - Armazene e organize seus documentos com segurança e profissionalismo">

        <title>{{ config('app.name', 'Gerenciador de Documentos DOM') }}</title>

        <!-- Fonts mais profissionais: Inter é uma das fontes mais populares para interfaces modernas -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            :root {
                --color-white: #FFFFFF;
                --color-gray-light: #F5F5F5;
                --color-gray-medium: #808080;
                --color-gray-dark: #333333;
                --color-black: #000000;
                --color-purple-light: #9370DB;
                --color-purple-dark: #7B68EE;
            }

            .dark {
                --color-white: #121212;
                --color-gray-light: #1E1E1E;
                --color-gray-medium: #808080;
                --color-gray-dark: #E0E0E0;
                --color-black: #FFFFFF;
                --color-purple-light: #A891F0;
                --color-purple-dark: #9370DB;
            }

            body {
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                background-color: var(--color-white);
                color: var(--color-black);
                transition: background-color 0.3s, color 0.3s;
                margin: 0;
                padding: 0;
                overflow-x: hidden;
            }

            .hero-section {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem;
                position: relative;
                overflow: hidden;
            }

            .hero-background {
                position: absolute;
                top: 0;
                right: 0;
                width: 50%;
                height: 100%;
                background: linear-gradient(135deg, var(--color-purple-light) 0%, var(--color-purple-dark) 100%);
                opacity: 0.08;
                z-index: 0;
                border-radius: 0 0 0 100px;
            }

            .hero-content {
                position: relative;
                z-index: 1;
                text-align: center;
                max-width: 800px;
                margin: 0 auto;
                padding: 2rem;
            }

            .hero-title {
                font-size: 3rem;
                font-weight: 700;
                margin-bottom: 1.5rem;
                color: var(--color-black);
                line-height: 1.2;
                letter-spacing: -0.5px;
            }

            .hero-subtitle {
                font-size: 1.25rem;
                color: var(--color-gray-medium);
                margin-bottom: 3rem;
                line-height: 1.6;
                font-weight: 400;
            }

            .features-slider {
                background: var(--color-gray-light);
                border-radius: 20px;
                padding: 2rem;
                margin: 3rem auto;
                position: relative;
                overflow: hidden;
                min-height: 280px;
                max-width: 800px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            }

            .slider-container {
                display: flex;
                transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                width: 100%;
                position: relative;
            }

            .feature-slide {
                min-width: 100%;
                padding: 1.5rem;
                text-align: center;
                box-sizing: border-box;
                position: relative;
                overflow: hidden;
            }

            .feature-slide-content {
                position: relative;
                z-index: 2;
                padding: 0 1rem;
            }

            .feature-icon {
                font-size: 3rem;
                margin-bottom: 1.5rem;
                color: var(--color-purple-light);
                transition: transform 0.3s ease;
            }

            .feature-title {
                font-size: 1.5rem;
                font-weight: 600;
                margin-bottom: 1rem;
                color: var(--color-black);
                letter-spacing: -0.3px;
            }

            .feature-description {
                color: var(--color-gray-medium);
                font-size: 1.1rem;
                line-height: 1.6;
                max-width: 600px;
                margin: 0 auto;
                font-weight: 400;
            }

            .slider-indicators {
                display: flex;
                justify-content: center;
                gap: 0.75rem;
                margin-top: 2.5rem;
            }

            .slider-indicator {
                width: 12px;
                height: 12px;
                border-radius: 50%;
                background: var(--color-gray-medium);
                cursor: pointer;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                opacity: 0.6;
            }

            .slider-indicator.active {
                background: var(--color-purple-light);
                opacity: 1;
                transform: scale(1.2);
                box-shadow: 0 0 10px rgba(147, 112, 219, 0.3);
            }

            .slider-navigation {
                display: flex;
                justify-content: center;
                gap: 1.5rem;
                margin-top: 2rem;
            }

            .slider-btn {
                background: var(--color-gray-light);
                border: 2px solid var(--color-purple-light);
                color: var(--color-purple-light);
                width: 40px;
                height: 40px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: all 0.3s;
                font-size: 1.2rem;
            }

            .slider-btn:hover {
                background: var(--color-purple-light);
                color: var(--color-white);
                transform: translateY(-2px);
            }

            .auth-buttons {
                position: absolute;
                top: 2rem;
                right: 2rem;
                display: flex;
                gap: 1rem;
                z-index: 10;
            }

            .btn {
                padding: 0.75rem 2rem;
                border-radius: 10px;
                font-weight: 600;
                text-decoration: none;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                border: 2px solid transparent;
                font-size: 0.95rem;
                letter-spacing: 0.3px;
            }

            .btn-login {
                background: transparent;
                color: var(--color-purple-light);
                border-color: var(--color-purple-light);
            }

            .btn-login:hover {
                background: var(--color-purple-light);
                color: var(--color-white);
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(147, 112, 219, 0.2);
            }

            .btn-register {
                background: var(--color-purple-light);
                color: var(--color-white);
            }

            .btn-register:hover {
                background: var(--color-purple-dark);
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(147, 112, 219, 0.3);
            }

            .theme-toggle {
                position: absolute;
                top: 2rem;
                left: 2rem;
                background: var(--color-gray-light);
                border: none;
                border-radius: 50%;
                width: 48px;
                height: 48px;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                color: var(--color-black);
                font-size: 1.3rem;
                z-index: 10;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .theme-toggle:hover {
                background: var(--color-purple-light);
                color: var(--color-white);
                transform: rotate(15deg);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            @media (max-width: 768px) {
                .hero-title {
                    font-size: 2.2rem;
                }
                
                .hero-subtitle {
                    font-size: 1.1rem;
                    padding: 0 1rem;
                }
                
                .features-slider {
                    padding: 1.5rem;
                    margin: 2rem 1rem;
                    min-height: 320px;
                }
                
                .feature-slide {
                    padding: 1rem;
                }
                
                .feature-title {
                    font-size: 1.3rem;
                }
                
                .feature-description {
                    font-size: 1rem;
                    padding: 0 0.5rem;
                }
                
                .auth-buttons {
                    position: relative;
                    top: auto;
                    right: auto;
                    justify-content: center;
                    margin-top: 2rem;
                    padding: 0 1rem;
                }
                
                .theme-toggle {
                    top: 1rem;
                    left: 1rem;
                    width: 44px;
                    height: 44px;
                }
                
                .hero-background {
                    width: 100%;
                    border-radius: 0;
                    opacity: 0.05;
                }
            }

            @keyframes slideIn {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animate-slide-in {
                animation: slideIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                }
                to {
                    opacity: 1;
                }
            }

            .fade-in {
                animation: fadeIn 0.5s ease-out forwards;
            }

            /* Garantir que o texto não transborde */
            .feature-slide {
                word-wrap: break-word;
                overflow-wrap: break-word;
                hyphens: auto;
            }

            .feature-description {
                overflow: hidden;
                text-overflow: ellipsis;
                display: -webkit-box;
                -webkit-line-clamp: 4;
                -webkit-box-orient: vertical;
            }

            /* Estilo para o estado logado */
            .btn-dashboard {
                background: var(--color-purple-light);
                color: var(--color-white);
                border: none;
            }

            .btn-dashboard:hover {
                background: var(--color-purple-dark);
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(147, 112, 219, 0.3);
            }
        </style>
    </head>
    <body class="bg-[var(--color-white)] text-[var(--color-black)] transition-colors duration-300">
        <!-- Botão de Alternar Tema -->
        <button id="themeToggle" class="theme-toggle" aria-label="Alternar tema">
            <span id="themeIcon">🌙</span>
        </button>

        <!-- Botões de Autenticação -->
        <div class="auth-buttons">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-dashboard">
                        Entrar
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-login">
                        Login
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-register">
                            Registrar-se
                        </a>
                    @endif
                @endauth
            @endif
        </div>

        <!-- Seção Hero -->
        <div class="hero-section">
            <div class="hero-background"></div>
            
            <div class="hero-content animate-slide-in">
                <h1 class="hero-title">
                    Bem-vindo ao Gerenciador de Documentos DOM
                </h1>
                
                <p class="hero-subtitle">
                    Armazene, organize e gerencie seus documentos com a segurança 
                    e profissionalismo que apenas a DOM oferece.
                </p>

                <!-- Slider de Funcionalidades -->
                <div class="features-slider">
                    <div class="slider-container" id="sliderContainer">
                        <!-- Slide 1: Histórico de Versões -->
                        <div class="feature-slide">
                            <div class="feature-slide-content">
                                <div class="feature-icon">🕒</div>
                                <h3 class="feature-title">Histórico de Versões Completo</h3>
                                <p class="feature-description">
                                    Acompanhe todas as alterações com um histórico detalhado de versões. 
                                    Acesse, compare e restaure versões anteriores de qualquer documento.
                                </p>
                            </div>
                        </div>
                        
                        <!-- Slide 2: Busca Inteligente -->
                        <div class="feature-slide">
                            <div class="feature-slide-content">
                                <div class="feature-icon">🔍</div>
                                <h3 class="feature-title">Busca Inteligente e Filtros Avançados</h3>
                                <p class="feature-description">
                                    Localize documentos rapidamente com nossa busca por data, nome, 
                                    tipo e conteúdo. Filtros combinados para resultados precisos.
                                </p>
                            </div>
                        </div>
                        
                        <!-- Slide 3: Suporte Multi-Formato -->
                        <div class="feature-slide">
                            <div class="feature-slide-content">
                                <div class="feature-icon">📄</div>
                                <h3 class="feature-title">Suporte Multi-Formato</h3>
                                <p class="feature-description">
                                    Compatível com PDF, DOCX, PNG e JPG. Visualização direta no navegador 
                                    sem necessidade de downloads. Conversão automática quando necessário.
                                </p>
                            </div>
                        </div>
                        
                        <!-- Slide 4: Segurança e Organização -->
                        <div class="feature-slide">
                            <div class="feature-slide-content">
                                <div class="feature-icon">🔒</div>
                                <h3 class="feature-title">Segurança e Organização</h3>
                                <p class="feature-description">
                                    Proteção com criptografia avançada. Organize documentos em categorias 
                                    personalizáveis. Controle de acesso granular para máxima segurança.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Indicadores do Slider -->
                    <div class="slider-indicators" id="sliderIndicators">
                        <span class="slider-indicator active" data-slide="0"></span>
                        <span class="slider-indicator" data-slide="1"></span>
                        <span class="slider-indicator" data-slide="2"></span>
                        <span class="slider-indicator" data-slide="3"></span>
                    </div>
                    
                    <!-- Navegação do Slider -->
                    <div class="slider-navigation">
                        <button class="slider-btn" id="prevSlide">‹</button>
                        <button class="slider-btn" id="nextSlide">›</button>
                    </div>
                </div>
                
                <!-- Removida a seção "Comece Agora Gratuitamente" conforme solicitado -->
            </div>
        </div>

        <script>
            // Controle do Slider
            let currentSlide = 0;
            const totalSlides = 4;
            const sliderContainer = document.getElementById('sliderContainer');
            const indicators = document.querySelectorAll('.slider-indicator');
            const prevBtn = document.getElementById('prevSlide');
            const nextBtn = document.getElementById('nextSlide');
            
            // Função para garantir que o conteúdo do slide não transborde
            function adjustSlideContent() {
                const slides = document.querySelectorAll('.feature-slide');
                slides.forEach(slide => {
                    const content = slide.querySelector('.feature-slide-content');
                    const description = slide.querySelector('.feature-description');
                    
                    // Reset para calcular novamente
                    description.style.webkitLineClamp = '';
                    description.style.height = 'auto';
                    
                    // Se o conteúdo estiver transbordando, aplicar ellipsis
                    if (description.scrollHeight > description.clientHeight) {
                        description.style.webkitLineClamp = '4';
                        description.style.display = '-webkit-box';
                        description.style.webkitBoxOrient = 'vertical';
                        description.style.overflow = 'hidden';
                    }
                });
            }
            
            function updateSlider() {
                // Suavizar a transição
                sliderContainer.style.transition = 'transform 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
                sliderContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
                
                // Atualizar indicadores
                indicators.forEach((indicator, index) => {
                    if (index === currentSlide) {
                        indicator.classList.add('active');
                        indicator.style.opacity = '1';
                    } else {
                        indicator.classList.remove('active');
                        indicator.style.opacity = '0.6';
                    }
                });
                
                // Ajustar conteúdo após a transição
                setTimeout(adjustSlideContent, 500);
            }
            
            function nextSlide() {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateSlider();
            }
            
            function prevSlide() {
                currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
                updateSlider();
            }
            
            // Event Listeners
            prevBtn.addEventListener('click', prevSlide);
            nextBtn.addEventListener('click', nextSlide);
            
            // Click indicators to navigate
            indicators.forEach(indicator => {
                indicator.addEventListener('click', () => {
                    currentSlide = parseInt(indicator.getAttribute('data-slide'));
                    updateSlider();
                });
            });
            
            // Auto-rotate slides every 6 seconds
            let slideInterval = setInterval(nextSlide, 6000);
            
            // Pausar auto-rotate quando interagir
            sliderContainer.addEventListener('mouseenter', () => {
                clearInterval(slideInterval);
            });
            
            sliderContainer.addEventListener('mouseleave', () => {
                slideInterval = setInterval(nextSlide, 6000);
            });
            
            // Theme Toggle
            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            
            // Check for saved theme or prefer-color-scheme
            const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
            const currentTheme = localStorage.getItem('theme');
            
            if (currentTheme === 'dark' || (!currentTheme && prefersDarkScheme.matches)) {
                document.documentElement.classList.add('dark');
                themeIcon.textContent = '☀️';
            } else {
                document.documentElement.classList.remove('dark');
                themeIcon.textContent = '🌙';
            }
            
            themeToggle.addEventListener('click', () => {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                    themeIcon.textContent = '🌙';
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                    themeIcon.textContent = '☀️';
                }
                
                // Ajustar conteúdo após troca de tema
                setTimeout(adjustSlideContent, 100);
            });
            
            // Detect system theme changes
            prefersDarkScheme.addEventListener('change', (e) => {
                if (!localStorage.getItem('theme')) {
                    if (e.matches) {
                        document.documentElement.classList.add('dark');
                        themeIcon.textContent = '☀️';
                    } else {
                        document.documentElement.classList.remove('dark');
                        themeIcon.textContent = '🌙';
                    }
                }
            });
            
            // Ajustar conteúdo no carregamento e redimensionamento
            window.addEventListener('load', adjustSlideContent);
            window.addEventListener('resize', adjustSlideContent);
            
            // Inicializar slider
            updateSlider();
        </script>
    </body>
</html>