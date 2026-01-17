@extends('layouts.dashboardCategorias')

@section('title', 'Editar Categoria')

@section('content')
<div class="container-fluid content-container">
    
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 fw-bold text-dark mb-0">Editar Categoria</h1>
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

                    <form action="{{ route('categorias.update', $categoria) }}" method="POST">
                        @csrf
                        @method('PUT')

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
                                    value="{{ old('nome', $categoria->nome) }}"
                                    placeholder="Ex: Recursos Humanos"
                                    maxlength="30"
                                    required
                                >
                            </div>
                        </div>

                        <div class="alert bg-purple-light text-dark border-0 d-flex align-items-center mb-4 rounded-3 p-3">
                            <i class="fas fa-info-circle text-purple me-3 fa-lg"></i>
                            <div class="small">
                                <strong>Atenção:</strong> Alterar o nome afetará 
                                <span class="fw-bold text-purple">{{ $categoria->documentos->count() }}</span> documento(s) vinculado(s).
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ route('categorias.index') }}" class="btn btn-light border px-4">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-purple px-4">
                                <i class="fas fa-sync-alt me-2"></i>Atualizar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --purple-primary: #9370DB;
        --purple-light: #F3F0FA;
    }
    .text-purple { color: var(--purple-primary) !important; }
    .bg-purple-light { background-color: var(--purple-light) !important; }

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