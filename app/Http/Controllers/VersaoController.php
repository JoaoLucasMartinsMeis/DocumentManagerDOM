<?php

namespace App\Http\Controllers;

use App\Models\Versao;
use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class VersaoController extends Controller
{
    /**
     * Excluir uma versão específica.
     * Lógica: v1, v2, v3 → excluir v2 → v1, v3
     */
    public function destroy(Versao $versao)
    {
        // Verificar se pertence ao usuário
        if ($versao->documento->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado');
        }
        
        // Não pode excluir se for a única versão
        if ($versao->documento->versoes()->count() <= 1) {
            return back()->with('error', 'Não é possível excluir a única versão.');
        }
        
        // Não pode excluir versão atual (por segurança)
        if ($versao->isAtual()) {
            return back()->with('error', 'Não é possível excluir a versão atual.');
        }
        
        // Deletar arquivo físico
        Storage::disk('public')->delete($versao->arquivo_path);
        
        // Deletar registro
        $versao->delete();
        
        return back()->with('success', 'Versão excluída com sucesso!');
    }

    /**
     * Restaurar versão antiga como NOVA versão.
     * Lógica: v1, v2, v3 → restaurar v1 → v1, v2, v3, v4 (cópia de v1)
     */
    public function restaurar(Versao $versao)
    {
        if ($versao->documento->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado');
        }
        
        $documento = $versao->documento;
        $proximaVersao = $documento->proximaVersao();
        
        // 1. Copiar arquivo físico (nova cópia)
        $novoNome = Str::uuid() . '.' . $versao->extensao;
        $novoCaminho = 'versoes/' . $novoNome;
        Storage::disk('public')->copy($versao->arquivo_path, $novoCaminho);
        
        // 2. Criar NOVA versão (cópia da antiga)
        Versao::create([
            'documento_id' => $documento->id,
            'user_id' => Auth::id(),
            'arquivo_path' => $novoCaminho,
            'numero_versao' => $proximaVersao,
            'mime_type' => $versao->mime_type,
            'tamanho' => $versao->tamanho,
            'observacoes' => "Restaurada da versão {$versao->numero_versao}",
        ]);
        
        // 3. Atualizar documento para apontar para NOVA versão
        $documento->update([
            'arquivo_path' => $novoCaminho,
            'mime_type' => $versao->mime_type,
            'tamanho' => $versao->tamanho,
        ]);
        
        return back()->with('success', "Versão restaurada como versão {$proximaVersao}!");
    }

    /**
     * Download de uma versão específica.
     */
    public function download(Versao $versao)
    {
        if ($versao->documento->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado');
        }
        
        $nomeArquivo = "{$versao->documento->nome_documento}_v{$versao->numero_versao}.{$versao->extensao}";
        
        return Storage::disk('public')->download($versao->arquivo_path, $nomeArquivo);
    }
}