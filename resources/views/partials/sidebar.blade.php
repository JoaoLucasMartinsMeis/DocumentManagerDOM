<aside class="app-sidebar">
    <ul class="sidebar-nav">

        <li class="sidebar-item">
            <a href="{{ route('documentos.index') }}"
                class="sidebar-link {{ request()->routeIs('documentos.*') ? 'active' : '' }}">
                <i class="fas fa-file-alt sidebar-icon"></i>
                <span class="sidebar-text">Documentos</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('categorias.index') }}"
                class="sidebar-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}">
                <i class="fas fa-folder sidebar-icon"></i>
                <span class="sidebar-text">Categorias</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="{{ route('documentos.relatorios') }}"
                class="sidebar-link {{ request()->routeIs('documentos.relatorios') ? 'active' : '' }}">
                <i class="fas fa-chart-bar sidebar-icon"></i>
                <span class="sidebar-text">Relatórios</span>
            </a>
        </li>

        <!-- DIVIDER -->
        <li class="sidebar-divider"></li>

        <!-- USER OPTIONS -->
        <li class="sidebar-item">
            <a href="{{ route('profile.edit') }}"
                class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="fas fa-user sidebar-icon"></i>
                <span class="sidebar-text">Perfil</span>
            </a>
        </li>

        <li class="sidebar-item">
            <form method="POST" action="{{ route('logout') }}" class="mb-0">
                @csrf
                <button type="submit" class="sidebar-link" style="width: 100%; text-align: left; border: none; background: none; cursor: pointer;">
                    <i class="fas fa-sign-out-alt sidebar-icon"></i>
                    <span class="sidebar-text">Sair</span>
                </button>
            </form>
        </li>

    </ul>
</aside>