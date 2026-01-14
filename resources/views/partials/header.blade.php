<header class="app-header">
    <!-- LOGO -->
    <div class="logo-section">
        <a href="{{ route('documentos.index') }}" class="logo">
            <i class="fas fa-folder-tree logo-icon"></i>
            <span>DOM Documents</span>
        </a>
    </div>
    
    <!-- BARRA DE PESQUISA -->
    <div class="search-section">
        <form action="{{ route('documentos.index') }}" method="GET" class="search-box">
            <i class="fas fa-search search-icon"></i>
            <input type="text" name="nome" placeholder="Pesquisar documentos..." value="{{ request('nome') }}">
        </form>
    </div>
    
    <!-- USER MENU -->
    <div class="user-section">
        <a href="{{ route('documentos.create') }}" class="btn-upload" id="btn-novo-upload">
            <i class="fas fa-plus"></i>
            <span>Novo Upload</span>
        </a>
        
        <div class="dropdown">
            <div class="user-avatar dropdown-toggle" data-bs-toggle="dropdown">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user me-2"></i>Meu Perfil</a></li>
                <li><a class="dropdown-item" href="{{ route('categorias.index') }}"><i class="fas fa-folder me-2"></i>Categorias</a></li>
                <li><a class="dropdown-item" href="{{ route('documentos.relatorios') }}"><i class="fas fa-chart-bar me-2"></i>Relatórios</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" class="mb-0">
                        @csrf
                        <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i>Sair</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>