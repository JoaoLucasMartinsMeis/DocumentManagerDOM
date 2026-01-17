<header class="app-header">
    <!-- LOGO -->
    <div class="logo-section">
        <a href="{{ route('documentos.index') }}" class="logo">
            <i class="fas fa-folder-tree logo-icon"></i>
            <span>DOM Documents</span>
        </a>
    </div>

    <!-- BARRA DE PESQUISA SIMPLES PARA CATEGORIAS -->
    <div class="search-section" style="flex: 1; display: flex; justify-content: center; align-items: center; padding: 0 20px;">
        <div class="search-box" style="width: 100%; max-width: none;">
            <i class="fas fa-search search-icon" style="left: 20px;"></i>
            <form action="{{ route('categorias.index') }}" method="GET" id="form-pesquisa-categorias" style="flex: 1; width: 100%; margin: 0;">
                <input type="text" 
                       id="categorySearch"
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Pesquisar categorias..." 
                       autocomplete="off"
                       style="width: 100%; padding: 18px 22px 18px 52px; font-size: 1.1rem; border: 1px solid #e0e0e0; border-radius: 8px; transition: all 0.3s ease;">
            </form>
        </div>
    </div>

    <!-- BUTTON SECTION -->
    <div class="user-section">
        <a href="{{ route('categorias.create') }}" class="btn-upload">
            <i class="fas fa-plus"></i>
            <span>Nova Categoria</span>
        </a>
    </div>
</header>

