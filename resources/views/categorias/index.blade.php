@extends('layouts.dashboard') <!-- MUDAR DE app PARA dashboard -->

@section('title', 'Categorias')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Categorias</h5>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="mb-4">
            <a href="{{ route('categorias.create') }}" class="btn btn-purple">
                <i class="fas fa-plus me-2"></i>Nova Categoria
            </a>
        </div>

        @if($categorias->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Documentos</th>
                            <th width="150">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categorias as $categoria)
                            <tr>
                                <td>
                                    <strong>{{ $categoria->nome }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $categoria->documentos->count() ?? 0 }} documento(s)
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('categorias.edit', $categoria) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('categorias.destroy', $categoria) }}"
                                              method="POST"
                                              onsubmit="return confirm('Tem certeza?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhuma categoria cadastrada</h5>
                <p class="text-muted">Crie sua primeira categoria para organizar documentos</p>
                <a href="{{ route('categorias.create') }}" class="btn btn-purple">
                    <i class="fas fa-plus me-2"></i>Criar Primeira Categoria
                </a>
            </div>
        @endif
    </div>
</div>
@endsection