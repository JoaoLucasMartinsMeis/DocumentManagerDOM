@extends('layouts.dashboard') <!-- MUDAR AQUI TAMBÉM -->

@section('title', 'Editar Categoria')

@section('content')
<div class="card mx-auto" style="max-width: 600px;">
    <div class="card-header">
        <h5 class="card-title mb-0">Editar Categoria</h5>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categorias.update', $categoria) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nome" class="form-label">Nome da Categoria *</label>
                <input
                    type="text"
                    name="nome"
                    id="nome"
                    class="form-control"
                    value="{{ old('nome', $categoria->nome) }}"
                    required
                >
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('categorias.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-purple">
                    <i class="fas fa-save me-2"></i>Atualizar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection