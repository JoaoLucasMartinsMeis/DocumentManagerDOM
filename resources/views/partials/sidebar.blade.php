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

    </ul>
</aside>