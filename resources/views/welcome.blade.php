<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Gerenciador de Documentos DOM - Sistema profissional de gestão documental">
    
    <title>{{ config('app.name', 'DOM Documents') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS específico da welcome -->
    @vite(['resources/css/welcome.css'])
</head>
<body class="welcome-section">
    <!-- Botões de Autenticação -->
    <div class="auth-buttons">
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-dashboard">
                    Acessar Sistema
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-login">
                    Login
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-register">
                        Registrar-se
                    </a>
                @endif
            @endauth
        @endif
    </div>

    <!-- Conteúdo Principal -->
    <div class="welcome-background"></div>
    
    <div class="welcome-content animate-slide-in">
        <h1 class="welcome-title">
            DOM Documents
        </h1>
        
        <p class="welcome-subtitle">
            Sistema profissional de gestão documental com versionamento, 
            organização por categorias e visualização direta no navegador.
        </p>

        <!-- Slider de Funcionalidades -->
        <div class="features-slider">
            <div class="slider-container" id="sliderContainer">
                <!-- Slide 1 -->
                <div class="feature-slide">
                    <div class="feature-slide-content">
                        <div class="feature-icon">📋</div>
                        <h3 class="feature-title">Gestão Completa</h3>
                        <p class="feature-description">
                            Cadastro, organização e versionamento de documentos com histórico 
                            detalhado de todas as alterações.
                        </p>
                    </div>
                </div>
                
                <!-- Slide 2 -->
                <div class="feature-slide">
                    <div class="feature-slide-content">
                        <div class="feature-icon">🔍</div>
                        <h3 class="feature-title">Busca Inteligente</h3>
                        <p class="feature-description">
                            Filtros avançados por data, categoria, tipo de arquivo e busca 
                            por texto para encontrar documentos rapidamente.
                        </p>
                    </div>
                </div>
                
                <!-- Slide 3 -->
                <div class="feature-slide">
                    <div class="feature-slide-content">
                        <div class="feature-icon">📄</div>
                        <h3 class="feature-title">Multi-Formato</h3>
                        <p class="feature-description">
                            Suporte para PDF, DOCX, PNG e JPG com visualização direta 
                            no navegador sem necessidade de download.
                        </p>
                    </div>
                </div>
                
                <!-- Slide 4 -->
                <div class="feature-slide">
                    <div class="feature-slide-content">
                        <div class="feature-icon">📊</div>
                        <h3 class="feature-title">Relatórios</h3>
                        <p class="feature-description">
                            Geração de relatórios por período com exportação em CSV 
                            e PDF para análise e auditoria.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Indicadores -->
            <div class="slider-indicators">
                <span class="slider-indicator active" data-slide="0"></span>
                <span class="slider-indicator" data-slide="1"></span>
                <span class="slider-indicator" data-slide="2"></span>
                <span class="slider-indicator" data-slide="3"></span>
            </div>
            
            <!-- Navegação -->
            <div class="slider-navigation">
                <button class="slider-btn" id="prevSlide">‹</button>
                <button class="slider-btn" id="nextSlide">›</button>
            </div>
        </div>
    </div>

    <!-- JavaScript específico da welcome -->
    @vite(['resources/js/welcome.js'])
</body>
</html>