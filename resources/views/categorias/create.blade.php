@extends('layouts.dashboardCategorias')

@section('title', 'Nova Categoria')

@section('content')
<div class="container-fluid content-container">
    
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 fw-bold text-dark mb-0">Nova Categoria</h1>
                <a href="{{ route('categorias.index') }}" class="btn btn-light text-muted border hover-purple">
                    <i class="fas fa-arrow-left me-1"></i> Voltar
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger mb-4 rounded-3">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $erro)
                                    <li>{{ $erro }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('categorias.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="nome" class="form-label fw-bold text-secondary">Nome da Categoria <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-tag text-purple"></i>
                                </span>
                                <input
                                    type="text"
                                    name="nome"
                                    id="nome"
                                    class="form-control border-start-0 py-2 input-purple-focus"
                                    value="{{ old('nome') }}"
                                    placeholder="Ex: Recursos Humanos, Financeiro..."
                                    maxlength="30"
                                    required
                                    autofocus
                                >
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ route('categorias.index') }}" class="btn btn-light border px-4">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-purple px-4">
                                <i class="fas fa-save me-2"></i>Salvar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Redirecionar automaticamente após salvar
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function() {
                setTimeout(function() {
                    window.location.href = '{{ route('categorias.index') }}';
                }, 500);
            });
        });
    });
</script>

<style>
    /* Estilos Auxiliares para Create/Edit */
    :root {
        --purple-primary: #9370DB;
    }
    .text-purple { color: var(--purple-primary) !important; }
    
    .input-purple-focus:focus {
        border-color: var(--purple-primary);
        box-shadow: 0 0 0 0.25rem rgba(147, 112, 219, 0.25);
    }
    
    .hover-purple:hover {
        color: var(--purple-primary) !important;
        border-color: var(--purple-primary) !important;
    }
    
    .content-container {
        max-width: 1200px; 
        margin: 0 auto;
    }
</style>
@endsection