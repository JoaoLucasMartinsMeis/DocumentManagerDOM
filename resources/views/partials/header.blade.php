<header class="app-header">
    <!-- LOGO -->
    <div class="logo-section">
        <a href="{{ route('documentos.index') }}" class="logo">
            <i class="fas fa-folder-tree logo-icon"></i>
            <span>DOM Documents</span>
        </a>
    </div>

    <!-- BARRA DE PESQUISA SIMPLES PARA DOCUMENTOS -->
    <div class="search-section" style="flex: 1; display: flex; justify-content: center; align-items: center; padding: 0 20px;">
        <div class="search-box" style="width: 100%; max-width: none;">
            <i class="fas fa-search search-icon" id="search-icon"></i>
            <input type="text"
                   id="documentSearch"
                   class="form-control"
                   placeholder="Pesquisar documentos por nome ou localização física..."
                   autocomplete="off"
                   style="width: 100%; padding: 16px 18px 16px 48px; font-size: 1.05rem;">
        </div>
    </div>

    <!-- UPLOAD BUTTON -->
    <div class="user-section" id="header-user-section">
        <a href="{{ route('documentos.create') }}" class="btn-upload" id="btn-novo-upload">
            <i class="fas fa-plus"></i>
            <span>Novo Upload</span>
        </a>
    </div>

    <script>
        // Esconder elementos em páginas específicas
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const btnNovoUpload = document.getElementById('btn-novo-upload');
            const searchSection = document.querySelector('.search-section');
            
            // Esconder "Novo Upload" em relatórios, perfil e categorias
            if (currentPath.includes('/relatorios') || currentPath.includes('/profile') || currentPath.includes('/categorias')) {
                if (btnNovoUpload) {
                    btnNovoUpload.style.display = 'none';
                }
            }
            
            // Esconder barra de pesquisa completamente em relatórios e perfil
            if (currentPath.includes('/relatorios') || currentPath.includes('/profile')) {
                if (searchSection) {
                    searchSection.style.display = 'none';
                }
            }
        });
    </script>
</header>

<style>
    /* Estilos específicos para o header de documentos */
    .barra-pesquisa-header {
        position: relative;
        flex: 1;
    }
    
    .barra-pesquisa-header .form-control {
        padding-left: 45px;
        border-radius: 8px;
        border: 2px solid var(--color-gray-300);
        transition: var(--transition);
        width: 100%;
    }
    
    .barra-pesquisa-header .form-control:focus {
        border-color: var(--color-primary);
        box-shadow: 0 0 0 3px rgba(147, 112, 219, 0.1);
    }
    
    .barra-pesquisa-header .icon-pesquisa {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--color-gray-500);
        z-index: 2;
    }
    
    .filtros-rapidos-header {
        margin-left: 10px;
    }
    
    .filtro-rapido-header {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 6px;
        border: 1px solid var(--color-gray-300);
        background: white;
        color: var(--color-gray-700);
        text-decoration: none;
        transition: var(--transition);
        font-size: 0.85rem;
        white-space: nowrap;
    }
    
    .filtro-rapido-header:hover {
        background: var(--color-gray-100);
        border-color: var(--color-primary);
        color: var(--color-primary);
    }
    
    .filtro-rapido-header.active {
        background: rgba(147, 112, 219, 0.1);
        border-color: var(--color-primary);
        color: var(--color-primary);
    }
    
    .filtro-dropdown-header {
        position: relative;
        display: inline-block;
    }
    
    .filtro-opcoes-header {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        background: white;
        min-width: 180px;
        box-shadow: var(--box-shadow-hover);
        border-radius: var(--border-radius);
        border: 1px solid var(--color-gray-200);
        z-index: 1000;
        margin-top: 5px;
    }
    
    .filtro-opcoes-header.show {
        display: block;
    }
    
    .filtro-item-header {
        display: block;
        padding: 8px 12px;
        color: var(--color-gray-700);
        text-decoration: none;
        border-bottom: 1px solid var(--color-gray-100);
        transition: var(--transition);
        font-size: 0.85rem;
    }
    
    .filtro-item-header:last-child {
        border-bottom: none;
    }
    
    .filtro-item-header:hover {
        background: var(--color-gray-100);
        color: var(--color-primary);
    }
    
    /* Ajustes no header para acomodar os novos elementos */
    .search-section {
        flex: 1;
        max-width: 100%;
    }
    
    .search-box {
        display: flex;
        align-items: center;
        width: 100%;
    }
    
    /* Responsividade */
    @media (max-width: 1200px) {
        .filtros-rapidos-header {
            display: none; /* Em telas menores, oculta os filtros rápidos */
        }
        
        .search-section {
            max-width: 100%;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Filtros dropdown no header
        const filtrosHeader = ['modificado-header', 'datado-header', 'tipo-header', 'categoria-header'];
        filtrosHeader.forEach(filtro => {
            const btn = document.getElementById(`btn-${filtro}`);
            const opcoes = document.getElementById(`opcoes-${filtro}`);
            
            if (btn && opcoes) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    opcoes.classList.toggle('show');
                    
                    // Fechar outros dropdowns
                    filtrosHeader.forEach(other => {
                        if (other !== filtro) {
                            const otherOpcoes = document.getElementById(`opcoes-${other}`);
                            if (otherOpcoes) otherOpcoes.classList.remove('show');
                        }
                    });
                });
                
                // Fechar ao clicar fora
                document.addEventListener('click', function (e) {
                    if (!btn.contains(e.target) && !opcoes.contains(e.target)) {
                        opcoes.classList.remove('show');
                    }
                });
            }
        });
        
        // Pesquisa automática no header (com debounce)
        let searchTimeoutHeader;
        const searchInputHeader = document.querySelector('#search-header input[name="search"]');
        const searchFormHeader = document.getElementById('form-pesquisa-header');
        
        if (searchInputHeader && searchFormHeader) {
            searchInputHeader.addEventListener('input', function (e) {
                clearTimeout(searchTimeoutHeader);
                searchTimeoutHeader = setTimeout(() => {
                    searchFormHeader.submit();
                }, 500);
            });
        }
    });
</script>