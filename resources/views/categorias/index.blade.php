@extends('layouts.dashboardCategorias')

@section('title', 'Categorias')

@section('content')
<div class="container-fluid content-container" style="padding-left: 280px; box-sizing: border-box; padding-top: 100px;">
    
    <div style="text-align: center; margin-bottom: 20px;">
        <h1 class="fw-bold text-dark" style="font-size: 3rem; margin-bottom: 10px;">Categorias</h1>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        
        @if($categorias->count() > 0)
            <div class="table-container">
                <!-- Cabeçalho da Tabela -->
                <div class="table-header">
                    <div>Nome da Categoria</div>
                    <div>Documentos</div>
                    <div class="text-end">Ações</div>
                </div>

                <!-- Categorias -->
                @foreach($categorias as $categoria)
                    <div class="table-row categoria-row">
                        <!-- Nome -->
                        <div>
                            <div class="d-flex align-items-center">
                                <div class="icon-shape bg-purple-light text-purple rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-folder"></i>
                                </div>
                                <span class="fw-bold text-dark nome-categoria">{{ $categoria->nome }}</span>
                            </div>
                        </div>

                        <!-- Documentos -->
                        <div>
                            @php $docCount = $categoria->documentos->count() ?? 0; @endphp
                            <span class="badge {{ $docCount > 0 ? 'bg-purple text-white' : 'bg-light text-muted border' }} rounded-pill px-3 py-2">
                                {{ $docCount }} documento(s)
                            </span>
                        </div>

                        <!-- Ações -->
                        <div class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('categorias.edit', $categoria) }}" 
                                   class="btn btn-sm btn-outline-purple" 
                                   data-bs-toggle="tooltip" 
                                   title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('categorias.destroy', $categoria) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Tem certeza? Esta ação não pode ser desfeita.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-outline-danger" 
                                            data-bs-toggle="tooltip" 
                                            title="Excluir">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="d-flex justify-content-center py-4 border-top">
                {{ $categorias->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>

        @else
            <div class="text-center py-5">
                <div class="bg-purple-light rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="fas fa-folder-open fa-2x text-purple"></i>
                </div>
                <h5 class="text-muted">Nenhuma categoria encontrada</h5>
                <p class="text-muted small mb-4">Cadastre novas categorias para começar.</p>
                <a href="{{ route('categorias.create') }}" class="btn btn-purple">
                    <i class="fas fa-plus me-2"></i>Criar Primeira Categoria
                </a>
            </div>
        @endif
    </div>
    
    <div id="noResults" class="alert alert-info d-none mt-3">
        <i class="fas fa-search me-2"></i>Nenhuma categoria encontrada com o termo pesquisado.
    </div>
</div>

<style>
    /* CSS Específico para forçar o Roxo neste arquivo */
    :root {
        --purple-primary: #9370DB;
        --purple-dark: #7B68EE;
        --purple-light: #F3F0FA; /* Fundo bem clarinho roxo */
    }

    .text-purple { color: var(--purple-primary) !important; }
    .bg-purple { background-color: var(--purple-primary) !important; }
    .bg-purple-light { background-color: var(--purple-light) !important; }

    /* Botão Outline Roxo */
    .btn-outline-purple {
        color: var(--purple-primary);
        border-color: var(--purple-primary);
    }
    .btn-outline-purple:hover {
        background-color: var(--purple-primary);
        color: white;
    }

    /* Customização da Paginação do Laravel para ser Roxa */
    .page-item.active .page-link {
        background-color: var(--purple-primary) !important;
        border-color: var(--purple-primary) !important;
    }
    .page-link {
        color: var(--purple-primary) !important;
    }
    .page-link:hover {
        background-color: var(--purple-light) !important;
    }

    /* Ajuste de responsividade do container */
    .content-container {
        max-width: 1200px; 
        margin: 0 auto;
    }

    /* Centralizar a tabela */
    .table-container {
        width: 100%;
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid var(--color-gray-200);
        background: white;
        margin: 0 auto; /* Centralizar */
    }

    /* Cabeçalho da tabela */
    .table-header {
        background: linear-gradient(135deg, var(--color-gray-100), var(--color-gray-200));
        padding: 15px 20px;
        border-bottom: 2px solid var(--color-gray-300);
        display: grid;
        grid-template-columns: 2fr 1fr 120px;
        gap: 15px;
        align-items: center;
        font-weight: 600;
        color: var(--color-gray-800);
    }

    /* Linhas da tabela */
    .table-row {
        display: grid;
        grid-template-columns: 2fr 1fr 120px;
        gap: 15px;
        padding: 15px 20px;
        align-items: center;
        border-bottom: 1px solid var(--color-gray-200);
    }

    .table-row:last-child {
        border-bottom: none;
    }

    .categoria-row {
        transition: var(--transition);
        cursor: pointer;
        border-bottom: 1px solid var(--color-gray-200);
    }

    .categoria-row:hover {
        background-color: rgba(147, 112, 219, 0.05);
    }
</style>

<script>
// Script de Pesquisa Reativa (Instant Search)
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('categorySearch');
    const tableRows = document.querySelectorAll('.categoria-row');
    const noResults = document.getElementById('noResults');

    if(searchInput) {
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
            }
        });
        
        searchInput.addEventListener('keyup', function(e) {
            const term = e.target.value.toLowerCase().trim();
            let visibleCount = 0;

            tableRows.forEach(row => {
                // Pega o texto da coluna Nome
                const name = row.querySelector('.nome-categoria').textContent.toLowerCase();
                
                if(name.includes(term)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Mostra mensagem de "sem resultados" se necessário
            if(visibleCount === 0 && tableRows.length > 0) {
                noResults.classList.remove('d-none');
            } else {
                noResults.classList.add('d-none');
            }
        });
    }
});
</script>
@endsection