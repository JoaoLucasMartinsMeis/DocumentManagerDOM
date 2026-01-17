<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $query = Categoria::where('user_id', Auth::id());

        $term = $request->input('search', $request->input('nome'));
        if (is_string($term) && trim($term) !== '') {
            $query->where('nome', 'like', '%' . trim($term) . '%');
        }

        $categorias = $query->orderBy('nome')->paginate(10);

        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:30|unique:categorias,nome,NULL,id,user_id,' . Auth::id(),
        ]);

        Categoria::create([
            'nome' => $request->nome,
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    public function edit(Categoria $categoria)
    {
        // Verifica se o usuário logado é o proprietário da categoria
        if ($categoria->user_id !== Auth::id()) {
            abort(403, 'Não autorizado');
        }

        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        // Verifica se o usuário logado é o proprietário da categoria
        if ($categoria->user_id !== Auth::id()) {
            abort(403, 'Não autorizado');
        }

        $request->validate([
            'nome' => 'required|string|max:30|unique:categorias,nome,' . $categoria->id . ',id,user_id,' . Auth::id(),
        ]);

        $categoria->update([
            'nome' => $request->nome,
        ]);

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    public function destroy(Categoria $categoria)
    {
        // Verifica se o usuário logado é o proprietário da categoria
        if ($categoria->user_id !== Auth::id()) {
            abort(403, 'Não autorizado');
        }

        if ($categoria->documentos()->exists()) {
            return redirect()
                ->back()
                ->with('error', 'Não é possível excluir a categoria, pois ela está em uso.');
        }

        $categoria->delete();

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoria removida com sucesso!');
    }
}
